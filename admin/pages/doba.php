<?php
defined('ASSET_VER') || exit;
$s = booking_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $week = [];
    foreach (DAY_NAMES as $n => $name) {
        $from = post("od$n", 5);
        $to   = post("do$n", 5);
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $from)) $from = '09:00';
        if (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $to)) $to = '17:00';
        $open = !empty($_POST["open$n"]);
        if ($open && $from >= $to) throw new RuntimeException("$name: čas „do“ musí být později než „od“.");
        $week[$n] = ['open' => $open, 'from' => $from, 'to' => $to];
    }
    $closed = [];
    foreach (preg_split('/[\n,;]+/', post('closed')) as $line) {
        $line = trim($line);
        if ($line === '') continue;
        $parts = preg_split('/\s*[-–]\s*/u', $line);
        $dates = array_map(static function (string $x) {
            $d = DateTimeImmutable::createFromFormat('!j.n.Y', str_replace(' ', '', $x));
            return $d ?: null;
        }, $parts);
        if (in_array(null, $dates, true) || count($dates) > 2) throw new RuntimeException('Datum „' . $line . '“ nemá správný tvar. Pište například 24.12.2026 nebo 1.7.2027 - 14.7.2027.');
        for ($d = $dates[0], $end = $dates[1] ?? $dates[0], $i = 0; $d <= $end && $i < 400; $d = $d->modify('+1 day'), $i++) {
            $closed[] = $d->format('Y-m-d');
        }
    }
    $closed = array_values(array_unique(array_filter($closed, static fn ($d) => $d >= date('Y-m-d'))));
    sort($closed);
    content_save('booking', [
        'online'       => !empty($_POST['online']),
        'auto_confirm' => !empty($_POST['auto_confirm']),
        'step'         => min(240, max(5, (int) post('step', 3))),
        'lead_hours'   => min(720, max(0, (int) post('lead', 3))),
        'horizon_days' => min(365, max(1, (int) post('horizon', 3))),
        'week'         => $week,
        'closed'       => $closed,
    ]);
    go('p=doba', 'Uloženo. Web nabízí termíny podle nového nastavení.');
}

// po sobě jdoucí volné dny zobrazit jako rozsah
$ranges = [];
foreach ($s['closed'] as $d) {
    $last = count($ranges) - 1;
    if ($last >= 0 && date('Y-m-d', strtotime($ranges[$last][1] . ' +1 day')) === $d) $ranges[$last][1] = $d;
    else $ranges[] = [$d, $d];
}
$fmt = static fn (string $d): string => date('j.n.Y', strtotime($d));
$closedText = implode("\n", array_map(static fn ($r) => $r[0] === $r[1] ? $fmt($r[0]) : $fmt($r[0]) . ' - ' . $fmt($r[1]), $ranges));
?>
<form method="post">
    <?= csrf() ?>
    <div class="card">
        <h2>Kdy pracujete</h2>
        <p class="muted">Podle toho web nabízí klientkám volné časy. Termín se nabídne jen tehdy, když se celý vejde mezi „od“ a „do“.</p>
        <?php foreach (DAY_NAMES as $n => $name): $w = $s['week'][$n]; ?>
            <div class="week">
                <label class="ck"><input type="checkbox" name="open<?= $n ?>" value="1"<?= $w['open'] ? ' checked' : '' ?>><span><?= e($name) ?></span></label>
                <input type="time" name="od<?= $n ?>" value="<?= e($w['from']) ?>" aria-label="<?= e($name) ?> od">
                <input type="time" name="do<?= $n ?>" value="<?= e($w['to']) ?>" aria-label="<?= e($name) ?> do">
            </div>
        <?php endforeach; ?>
    </div>
    <div class="card">
        <h2>Dovolená a volné dny</h2>
        <div class="f"><label>Jeden den nebo rozsah na řádek</label>
            <textarea name="closed" placeholder="24.12.2026&#10;1.7.2027 - 14.7.2027"><?= e($closedText) ?></textarea>
            <small>V tyto dny web nenabídne žádný termín. Jen pár hodin zablokujete v Rezervacích přes „Objednat klientku“ → „zablokovat čas“.</small></div>
    </div>
    <div class="card">
        <h2>Online rezervace</h2>
        <label class="ck"><input type="checkbox" name="online" value="1"<?= $s['online'] ? ' checked' : '' ?>><span>Klientky se mohou objednávat na webu</span></label>
        <label class="ck"><input type="checkbox" name="auto_confirm" value="1"<?= $s['auto_confirm'] ? ' checked' : '' ?>><span>Termín je rovnou potvrzený (když vypnete, každou rezervaci nejdřív potvrdíte vy)</span></label>
        <div class="grid2">
            <div class="f"><label>Nabízet časy po (minutách)</label><input type="number" name="step" min="5" max="240" value="<?= (int) $s['step'] ?>"></div>
            <div class="f"><label>Nejdříve za kolik hodin se lze objednat</label><input type="number" name="lead" min="0" max="720" value="<?= (int) $s['lead_hours'] ?>"></div>
            <div class="f"><label>Kolik dní dopředu se lze objednat</label><input type="number" name="horizon" min="1" max="365" value="<?= (int) $s['horizon_days'] ?>"></div>
        </div>
    </div>
    <div class="save"><button class="b b--main">Uložit</button></div>
</form>
