<?php
/**
 * Rezervační systém: otevírací doba, volné termíny, vytvoření a změny rezervací.
 */
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/mail.php';
require_once __DIR__ . '/sms.php';

const STATUS_LABELS = [
    'ceka'      => 'Čeká na potvrzení',
    'potvrzeno' => 'Potvrzeno',
    'hotovo'    => 'Proběhlo',
    'neprisla'  => 'Nepřišla',
    'zruseno'   => 'Zrušeno',
    'blokace'   => 'Blokace času',
];
const DAY_NAMES = [1 => 'Pondělí', 2 => 'Úterý', 3 => 'Středa', 4 => 'Čtvrtek', 5 => 'Pátek', 6 => 'Sobota', 7 => 'Neděle'];

function booking_settings(): array
{
    $week = [];
    foreach (DAY_NAMES as $n => $_) $week[$n] = ['open' => $n <= 5, 'from' => '09:00', 'to' => '17:00'];
    return array_replace([
        'online'       => true,   // výběr termínu na webu
        'auto_confirm' => true,   // termín je po odeslání rovnou potvrzený
        'step'         => 30,     // po kolika minutách se nabízejí začátky
        'lead_hours'   => 12,     // nejdříve za kolik hodin se lze objednat
        'horizon_days' => 60,     // jak daleko dopředu
        'week'         => $week,
        'closed'       => [],     // dovolená a volné dny: YYYY-MM-DD
    ], (array) content('booking', []));
}

function hm_to_min(string $hm): int
{
    [$h, $m] = array_map('intval', explode(':', $hm . ':0'));
    return $h * 60 + $m;
}

function min_to_hm(int $min): string
{
    return sprintf('%02d:%02d', intdiv($min, 60), $min % 60);
}

function booking_date_label(string $day): string
{
    $t = strtotime($day);
    return DAY_NAMES[(int) date('N', $t)] . ' ' . date('j. n. Y', $t);
}

/** Položky ceníku, které lze naklikat v rezervaci: id => položka. */
function bookable_items(): array
{
    global $price_items;
    $out = [];
    foreach ($price_items as $it) if (!empty($it['book'])) $out[$it['id']] = $it;
    return $out;
}

/** Souhrn vybraných služeb. */
function booking_summary(array $ids): array
{
    $items = bookable_items();
    $sum = ['names' => [], 'minutes' => 0, 'price' => 0, 'from' => false];
    foreach (array_unique($ids) as $id) {
        if (!is_string($id) || !isset($items[$id])) continue;
        $it = $items[$id];
        $sum['names'][]  = $it['name'];
        $sum['minutes'] += max(5, (int) $it['minutes']);
        $sum['price']   += (int) $it['price'];
        if (!empty($it['from']) || (int) $it['price'] <= 0) $sum['from'] = true;
    }
    return $sum;
}

function booking_price_label(int $price, bool $from): string
{
    if ($price <= 0) return 'dle domluvy';
    return ($from ? 'od ' : '') . number_format($price, 0, ',', ' ') . ' Kč';
}

/** Obsazené úseky dne: [[od, do], ...] v minutách. */
function busy_ranges(string $day, int $exceptId = 0): array
{
    $q = db()->prepare("SELECT start_min, duration FROM bookings WHERE day = ? AND id != ? AND status IN ('ceka','potvrzeno','hotovo','blokace')");
    $q->execute([$day, $exceptId]);
    return array_map(static fn ($r) => [(int) $r['start_min'], $r['start_min'] + $r['duration']], $q->fetchAll());
}

/** Volné začátky termínu pro daný den a délku: ['09:00', '09:30', ...]. */
function free_slots(string $day, int $minutes): array
{
    $cfg = booking_settings();
    $d = DateTimeImmutable::createFromFormat('!Y-m-d', $day);
    if (!$d || $d->format('Y-m-d') !== $day || $minutes <= 0 || !$cfg['online']) return [];
    $today = new DateTimeImmutable('today');
    if ($d < $today || $d > $today->modify('+' . (int) $cfg['horizon_days'] . ' days')) return [];
    if (in_array($day, $cfg['closed'], true)) return [];
    $w = $cfg['week'][(int) $d->format('N')] ?? null;
    if (!$w || empty($w['open'])) return [];

    $earliest = (new DateTimeImmutable())->modify('+' . (int) $cfg['lead_hours'] . ' hours');
    $busy = busy_ranges($day);
    $out = [];
    $step = max(5, (int) $cfg['step']);
    for ($t = hm_to_min($w['from']), $end = hm_to_min($w['to']); $t + $minutes <= $end; $t += $step) {
        if ($d->setTime(intdiv($t, 60), $t % 60) < $earliest) continue;
        foreach ($busy as [$a, $b]) if ($t < $b && $t + $minutes > $a) continue 2;
        $out[] = min_to_hm($t);
    }
    return $out;
}

function booking_get(int $id): ?array
{
    $q = db()->prepare('SELECT * FROM bookings WHERE id = ?');
    $q->execute([$id]);
    return $q->fetch() ?: null;
}

function booking_by_token(string $token): ?array
{
    $q = db()->prepare('SELECT * FROM bookings WHERE token = ?');
    $q->execute([$token]);
    return $q->fetch() ?: null;
}

function booking_insert(array $f): int
{
    $f = array_replace([
        'token' => bin2hex(random_bytes(20)), 'status' => 'potvrzeno', 'source' => 'web', 'services' => '[]',
        'price' => 0, 'price_from' => 0, 'name' => '', 'phone' => '', 'email' => '', 'note' => '', 'admin_note' => '',
        'created_at' => date('Y-m-d H:i:s'),
    ], $f);
    $cols = array_keys($f);
    db()->prepare('INSERT INTO bookings (' . implode(',', $cols) . ') VALUES (:' . implode(',:', $cols) . ')')->execute($f);
    return (int) db()->lastInsertId();
}

/**
 * Online rezervace: ověření volného času a uložení v jedné transakci, aby dva lidé nedostali stejný termín.
 * Vrátí id, nebo null, když termín mezitím někdo obsadil.
 */
function booking_create_online(array $f, string $day, string $time, int $minutes): ?int
{
    $pdo = db();
    $pdo->exec('BEGIN IMMEDIATE');
    try {
        if (!in_array($time, free_slots($day, $minutes), true)) {
            $pdo->exec('ROLLBACK');
            return null;
        }
        $id = booking_insert($f + ['day' => $day, 'start_min' => hm_to_min($time), 'duration' => $minutes]);
        $pdo->exec('COMMIT');
        return $id;
    } catch (Throwable $ex) {
        $pdo->exec('ROLLBACK');
        throw $ex;
    }
}

function booking_rows(array $b, bool $forAdmin = false): array
{
    $rows = [
        'Termín'    => booking_date_label($b['day']) . ' v ' . min_to_hm((int) $b['start_min']),
        'Služby'    => implode("\n", json_decode($b['services'], true) ?: []),
        'Délka'     => 'přibližně ' . $b['duration'] . ' min',
        'Cena'      => booking_price_label((int) $b['price'], (bool) $b['price_from']),
    ];
    if ($forAdmin) {
        $rows += ['Jméno' => $b['name'], 'Telefon' => $b['phone'], 'E-mail' => $b['email'], 'Poznámka' => $b['note']];
    } else {
        $rows['Kde'] = ADDRESS_1 . ', ' . ADDRESS_2;
    }
    return $rows;
}

/** Rozešle e-maily (a případně SMS) k rezervaci. $event: new, confirmed, moved, cancelled, client_cancelled */
function booking_notify(array $b, string $event, bool $toClient = true): void
{
    $vars = [
        'jmeno' => $b['name'],
        'datum' => date('j. n. Y', strtotime($b['day'])),
        'cas'   => min_to_hm((int) $b['start_min']),
    ];
    $manage = site_url() . '/moje-rezervace?t=' . $b['token'];
    $admin  = mail_settings()['notify_to'];
    $panel  = ['Otevřít v adminu', site_url() . '/admin/?p=rezervace&id=' . $b['id']];

    switch ($event) {
        case 'new':
            $id = $b['status'] === 'ceka' ? 'booking_client_pending' : 'booking_client_confirmed';
            if ($toClient) send_template($id, $b['email'], $vars, booking_rows($b), ['Zobrazit nebo zrušit termín', $manage]);
            send_template('booking_admin_new', $admin, $vars, booking_rows($b, true), $panel, $b['email']);
            if ($b['status'] === 'potvrzeno') sms_booking('confirmed', $b);
            break;
        case 'confirmed':
            if (!$toClient) break;
            send_template('booking_client_confirmed', $b['email'], $vars, booking_rows($b), ['Zobrazit nebo zrušit termín', $manage]);
            sms_booking('confirmed', $b);
            break;
        case 'moved':
            if (!$toClient) break;
            send_template('booking_client_moved', $b['email'], $vars, booking_rows($b), ['Zobrazit nebo zrušit termín', $manage]);
            sms_booking('moved', $b);
            break;
        case 'cancelled':
            if (!$toClient) break;
            send_template('booking_client_cancelled', $b['email'], $vars, booking_rows($b), ['Vybrat nový termín', site_url() . '/rezervace']);
            sms_booking('cancelled', $b);
            break;
        case 'client_cancelled':
            send_template('booking_client_cancelled', $b['email'], $vars, booking_rows($b), ['Vybrat nový termín', site_url() . '/rezervace']);
            send_template('booking_admin_cancelled', $admin, $vars, booking_rows($b, true), $panel);
            break;
    }
}
