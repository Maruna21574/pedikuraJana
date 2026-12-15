<?php
defined('ASSET_VER') || exit;
$id = (int) ($_GET['id'] ?? 0);
$b  = $id ? booking_get($id) : null;
if ($id && !$b) go('p=rezervace', 'Rezervace nebyla nalezena.', false);
$items = bookable_items();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akce = post('akce', 20);

    if ($akce === 'stav' && $b) {
        $new = post('stav', 20);
        if (!isset(STATUS_LABELS[$new]) || $new === 'blokace') go('p=rezervace');
        db()->prepare('UPDATE bookings SET status = ? WHERE id = ?')->execute([$new, $id]);
        $fresh  = booking_get($id);
        $future = strtotime($b['day'] . ' ' . min_to_hm((int) $b['start_min'])) > time();
        if ($future && $new === 'potvrzeno' && $b['status'] !== 'potvrzeno') booking_notify($fresh, 'confirmed');
        if ($future && $new === 'zruseno' && $b['status'] !== 'zruseno') booking_notify($fresh, 'cancelled');
        go('p=rezervace', 'Uloženo: ' . STATUS_LABELS[$new] . '.');
    }

    if ($akce === 'smazat' && $b) {
        db()->prepare('DELETE FROM bookings WHERE id = ?')->execute([$id]);
        go('p=rezervace', 'Záznam byl smazán.');
    }

    if ($akce === 'ulozit') {
        $block = post('druh', 10) === 'blokace';
        $day   = post('den', 10);
        $time  = post('cas', 5);
        $dt    = DateTimeImmutable::createFromFormat('!Y-m-d H:i', "$day $time");
        $dur   = (int) post('duration', 5);
        $names = [];
        foreach ((array) ($_POST['sluzby'] ?? []) as $sid) if (is_string($sid) && isset($items[$sid])) $names[] = $items[$sid]['name'];
        $other = post('jina', 200);
        if ($other !== '') $names[] = $other;

        $f = [
            'day' => $day, 'start_min' => $dt ? hm_to_min($time) : 0, 'duration' => $dur,
            'name' => $block ? (post('jmeno', 120) ?: 'Blokace') : post('jmeno', 120),
            'phone' => post('telefon', 40), 'email' => post('email', 160), 'note' => post('poznamka', 1000), 'admin_note' => post('admin_note', 1000),
            'services' => json_encode($names, JSON_UNESCAPED_UNICODE),
            'price' => max(0, (int) post('price', 7)),
        ];
        $err = '';
        if (!$dt) $err = 'Vyplňte den a čas.';
        elseif ($dur < 5 || $dur > 1440) $err = 'Vyplňte délku v minutách.';
        elseif (!$block && mb_strlen($f['name']) < 2) $err = 'Vyplňte jméno klientky.';
        elseif ($f['email'] !== '' && !filter_var($f['email'], FILTER_VALIDATE_EMAIL)) $err = 'E-mail nemá správný tvar.';
        elseif (empty($_POST['prekryv'])) {
            foreach (busy_ranges($day, $id) as [$x, $y]) {
                if ($f['start_min'] < $y && $f['start_min'] + $dur > $x) {
                    $err = 'V tomto čase už něco máte (' . min_to_hm($x) . '–' . min_to_hm($y) . '). Zvolte jiný čas, nebo zaškrtněte „Uložit i přes překryv“.';
                    break;
                }
            }
        }
        if ($err !== '') {
            $_SESSION['bk_form'] = $f + ['_names' => $names, '_block' => $block];
            go('p=rezervace&' . ($id ? 'id=' . $id : 'nova=1'), $err, false);
        }

        $notify = !empty($_POST['poslat']);
        if ($b) {
            db()->prepare('UPDATE bookings SET day=:day, start_min=:start_min, duration=:duration, name=:name, phone=:phone, email=:email, note=:note, admin_note=:admin_note, services=:services, price=:price WHERE id=:id')
                ->execute($f + ['id' => $id]);
            if ($notify && !$block) booking_notify(booking_get($id), 'moved');
            go('p=rezervace', 'Rezervace byla uložena.');
        }
        $newId = booking_insert($f + ['status' => $block ? 'blokace' : 'potvrzeno', 'source' => 'admin']);
        if ($notify && !$block) booking_notify(booking_get($newId), 'confirmed');
        go('p=rezervace', $block ? 'Čas je zablokovaný, na webu se nenabídne.' : 'Klientka je objednaná.');
    }
}

/* ---------- formulář: nová / úprava ---------- */
if ($b || isset($_GET['nova'])) {
    $kept  = $_SESSION['bk_form'] ?? null;
    unset($_SESSION['bk_form']);
    $v = $kept ?? $b ?? ['day' => date('Y-m-d'), 'start_min' => null, 'duration' => 60, 'name' => '', 'phone' => '', 'email' => '', 'note' => '', 'admin_note' => '', 'services' => '[]', 'price' => 0];
    $names = $kept['_names'] ?? (json_decode($v['services'], true) ?: []);
    $known = array_column($items, 'name');
    $other = implode(', ', array_diff($names, $known));
    $block = $kept['_block'] ?? ($b && $b['status'] === 'blokace');
    ?>
    <form method="post" data-booking-form>
        <?= csrf() ?><input type="hidden" name="akce" value="ulozit">
        <div class="card">
            <h2><i class="num">1</i>Klientka</h2>
            <?php if (!$b): ?>
                <label class="ck"><input type="checkbox" name="druh" value="blokace"<?= $block ? ' checked' : '' ?>><span>Není to klientka, jen si chci zablokovat čas (lékař, oběd, osobní věci)</span></label>
            <?php elseif ($block): ?><input type="hidden" name="druh" value="blokace"><?php endif; ?>
            <div class="f"><label>Jméno klientky</label><input name="jmeno" value="<?= e($v['name']) ?>"></div>
            <div class="grid2">
                <div class="f"><label>Telefon</label><input type="tel" name="telefon" value="<?= e($v['phone']) ?>"></div>
                <div class="f"><label>E-mail</label><input type="email" name="email" value="<?= e($v['email']) ?>"></div>
            </div>
        </div>
        <div class="card">
            <h2><i class="num">2</i>Služby</h2>
            <div class="f"><label>Můžete naklikat víc, délka a cena se spočítají samy</label>
                <div class="ckgrid">
                <?php foreach ($items as $sid => $it): ?>
                    <label class="ck"><input type="checkbox" name="sluzby[]" value="<?= e($sid) ?>" data-min="<?= (int) $it['minutes'] ?>" data-price="<?= (int) $it['price'] ?>"<?= in_array($it['name'], $names, true) ? ' checked' : '' ?>><span><?= e($it['name']) ?></span><small><?= (int) $it['minutes'] ?> min · <?= e(price_label($it)) ?></small></label>
                <?php endforeach; ?>
                </div>
            </div>
            <div class="f"><label>Něco jiného</label><input name="jina" value="<?= e($other) ?>"></div>
        </div>
        <div class="card">
            <h2><i class="num">3</i>Termín</h2>
            <div class="grid2">
                <div class="f"><label>Den</label><input type="date" name="den" value="<?= e($v['day']) ?>" required></div>
                <div class="f"><label>Čas</label><input type="time" name="cas" value="<?= $v['start_min'] !== null ? min_to_hm((int) $v['start_min']) : '' ?>" required></div>
                <div class="f"><label>Délka (minuty)</label><input type="number" name="duration" min="5" max="1440" value="<?= (int) $v['duration'] ?>" required></div>
                <div class="f"><label>Cena (Kč)</label><input type="number" name="price" min="0" value="<?= (int) $v['price'] ?>"></div>
            </div>
        </div>
        <div class="card">
            <h2><i class="num">4</i>Poznámky a uložení</h2>
            <div class="f"><label>Poznámka od klientky</label><textarea name="poznamka"><?= e($v['note']) ?></textarea></div>
            <div class="f"><label>Moje poznámka (klientka ji nevidí)</label><textarea name="admin_note"><?= e($v['admin_note']) ?></textarea></div>
            <label class="ck"><input type="checkbox" name="poslat" value="1"<?= $b ? '' : ' checked' ?>><span><?= $b ? 'Poslat klientce e-mail o změně termínu' : 'Poslat klientce e-mail s potvrzením (pokud je vyplněný e-mail)' ?></span></label>
            <label class="ck"><input type="checkbox" name="prekryv" value="1"><span>Uložit i přes překryv s jiným termínem</span></label>
        </div>
        <div class="save"><button class="b b--main">Uložit</button><a class="b" href="?p=rezervace">Zpět</a></div>
    </form>
    <?php if ($b): ?>
        <form method="post"><?= csrf() ?><input type="hidden" name="akce" value="smazat"><button class="b b--bad b--sm" data-confirm="Opravdu tento záznam úplně smazat? Klientce se nic nepošle.">Smazat záznam</button></form>
    <?php endif;
    return;
}

/* ---------- seznam ---------- */
$f = (string) ($_GET['f'] ?? 'budouci');
$filters = ['budouci' => 'Nadcházející', 'ceka' => 'Čekají na potvrzení', 'minule' => 'Proběhlé a starší', 'zrusene' => 'Zrušené'];
if (!isset($filters[$f])) $f = 'budouci';
[$where, $args, $order] = match ($f) {
    'ceka'    => ["status = 'ceka'", [], 'ASC'],
    'minule'  => ["status != 'zruseno' AND day < ?", [date('Y-m-d')], 'DESC'],
    'zrusene' => ["status = 'zruseno'", [], 'DESC'],
    default   => ["status != 'zruseno' AND day >= ?", [date('Y-m-d')], 'ASC'],
};
$hledat = is_string($_GET['q'] ?? null) ? mb_substr(trim($_GET['q']), 0, 100) : '';
if ($hledat !== '') {
    // hledá se v PHP, protože LIKE v SQLite nerozlišuje malá a velká písmena jen bez diakritiky
    $f = '';
    $plain  = static fn (string $v): string => strtr(mb_strtolower($v), array_combine(mb_str_split('áäčďéěíĺľňóôöřŕšťúůüýž'), mb_str_split('aacdeeillnooorrstuuuyz')));
    $needle = $plain($hledat);
    $digits = preg_match('/^[+\d\s]+$/', $hledat) ? preg_replace('/\D/', '', $hledat) : '';
    $list = array_slice(array_values(array_filter(
        db()->query("SELECT * FROM bookings ORDER BY day DESC, start_min DESC")->fetchAll(),
        static fn ($r) => str_contains($plain($r['name'] . ' ' . $r['email']), $needle)
            || ($digits !== '' && str_contains(preg_replace('/\D/', '', $r['phone']), $digits))
    )), 0, 300);
} else {
    $q = db()->prepare("SELECT * FROM bookings WHERE $where ORDER BY day $order, start_min $order LIMIT 300");
    $q->execute($args);
    $list = $q->fetchAll();
}
$btn = static function (array $r, string $stav, string $label, string $cls = '', string $confirm = ''): string {
    return '<form method="post" action="?p=rezervace&amp;id=' . (int) $r['id'] . '">' . csrf() . '<input type="hidden" name="akce" value="stav"><input type="hidden" name="stav" value="' . $stav . '"><button class="b b--sm ' . $cls . '"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . e($label) . '</button></form>';
};
?>
<div class="tabs">
    <?php foreach ($filters as $k => $label): ?><a href="?p=rezervace&amp;f=<?= $k ?>"<?= $k === $f ? ' class="on"' : '' ?>><?= e($label) ?></a><?php endforeach; ?>
</div>
<form class="search" method="get" role="search">
    <input type="hidden" name="p" value="rezervace">
    <input type="search" name="q" value="<?= e($hledat) ?>" placeholder="Najít klientku: jméno, telefon nebo e-mail" aria-label="Najít klientku">
    <button class="b">Hledat</button>
</form>
<?php if (!$list): ?><div class="card"><p class="muted"><?= $hledat !== '' ? 'Nikoho takového jsem v rezervacích nenašla.' : 'Tady zatím nic není.' ?></p></div><?php endif; ?>
<?php $last = ''; foreach ($list as $r): $names = json_decode($r['services'], true) ?: []; ?>
    <?php if ($r['day'] !== $last): $last = $r['day']; ?><h3 class="dayhead"><?= e(booking_date_label($last)) ?></h3><?php endif; ?>
    <div class="bk bk--<?= e($r['status']) ?>">
        <div class="bk__time"><b><?= min_to_hm((int) $r['start_min']) ?></b><small>do <?= min_to_hm((int) $r['start_min'] + (int) $r['duration']) ?></small></div>
        <div class="bk__body">
            <strong><?= e($r['name']) ?></strong><span class="pill"><?= e(STATUS_LABELS[$r['status']]) ?></span><?php if ($r['source'] === 'web'): ?><span class="pill">z webu</span><?php endif; ?>
            <?php if ($names): ?><p><?= e(implode(', ', $names)) ?><?= $r['price'] ? ' · ' . e(booking_price_label((int) $r['price'], (bool) $r['price_from'])) : '' ?></p><?php endif; ?>
            <?php if ($r['phone'] !== '' || $r['email'] !== ''): ?><p><?= e(implode(' · ', array_filter([$r['phone'], $r['email']]))) ?></p><?php endif; ?>
            <?php if ($r['note'] !== ''): ?><p class="muted">„<?= e($r['note']) ?>“</p><?php endif; ?>
            <?php if ($r['admin_note'] !== ''): ?><p class="muted">Moje poznámka: <?= e($r['admin_note']) ?></p><?php endif; ?>
            <div class="acts">
                <?php
                if ($r['status'] === 'ceka') echo $btn($r, 'potvrzeno', 'Potvrdit', 'b--ok');
                if ($r['status'] === 'potvrzeno') { echo $btn($r, 'hotovo', 'Proběhlo'); echo $btn($r, 'neprisla', 'Nepřišla'); }
                if (in_array($r['status'], ['ceka', 'potvrzeno'], true)) echo $btn($r, 'zruseno', 'Zrušit', 'b--bad', 'Zrušit tento termín? Pokud má klientka e-mail a termín teprve bude, přijde jí zpráva.');
                ?>
                <a class="b b--sm" href="?p=rezervace&amp;id=<?= (int) $r['id'] ?>"><?= $r['status'] === 'blokace' ? 'Upravit' : 'Upravit / přesunout' ?></a>
                <?php if ($r['phone'] !== ''): ?><a class="b b--sm" href="tel:<?= e(preg_replace('/[^+0-9]/', '', $r['phone'])) ?>">Zavolat</a><?php endif; ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>
