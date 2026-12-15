<?php
/** Administrace webu JANA – Přístrojová pedikúra. */
require __DIR__ . '/lib.php';

$p = preg_replace('/[^a-z]/', '', (string) ($_GET['p'] ?? 'prehled'));

if ($p === 'odhlasit' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $_SESSION = [];
    session_regenerate_id(true);
    go('');
}

if (!admin_logged()) {
    $error = '';
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['heslo'])) {
        $bucket = client_bucket('login');
        $acc = admin_account();
        if (hits_count($bucket, 900) >= 8) {
            $error = 'Příliš mnoho pokusů. Zkuste to znovu za 15 minut.';
        } elseif (!empty($acc['hash']) && hash_equals((string) $acc['user'], post('jmeno', 100)) && password_verify((string) $_POST['heslo'], $acc['hash'])) {
            admin_sign_in();
            $back = $_SERVER['QUERY_STRING'] ?? '';
            go(preg_match('/^[a-z0-9=&-]*$/', $back) ? $back : '');
        } else {
            hits_add($bucket);
            $error = 'Nesprávné jméno nebo heslo.';
        }
    }
    if (!admin_account()) $error = 'Přístup ještě není nastavený: na serveru chybí soubor data/admin.json (viz README).';
    ?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Přihlášení | Pedikúra JANA</title>
    <link rel="icon" href="<?= e(asset('img/favicon.png')) ?>" type="image/png">
    <link rel="stylesheet" href="<?= e(url('admin/admin.css?v=' . ASSET_VER)) ?>">
</head>
<body class="login">
    <form method="post" class="login__box">
        <img src="<?= e(img('logo/logo.jpg')) ?>" alt="JANA – Přístrojová pedikúra" width="120" height="120">
        <h1>Administrace</h1>
        <?php if ($error): ?><p class="flash flash--bad"><?= e($error) ?></p><?php endif; ?>
        <div class="f"><label for="jmeno">Jméno</label><input id="jmeno" name="jmeno" autocomplete="username" autocapitalize="none" required></div>
        <div class="f"><label for="heslo">Heslo</label><input id="heslo" type="password" name="heslo" autocomplete="current-password" required></div>
        <button class="b b--main">Přihlásit se</button>
    </form>
</body>
</html>
    <?php
    exit;
}

$nav = [
    'Každý den' => [
        'prehled'   => 'Přehled',
        'rezervace' => 'Rezervace',
        'doba'      => 'Otevírací doba',
        'poukazy'   => 'Dárkové poukazy',
        'zpravy'    => 'Zprávy',
    ],
    'Úprava webu' => [
        'cenik'   => 'Ceník',
        'sluzby'  => 'Služby',
        'galerie' => 'Fotky a videa',
        'texty'   => 'Texty a fotky stránek',
        'recenze' => 'Recenze',
        'seo'     => 'SEO (Google)',
    ],
    'Nastavení' => [
        'emaily'    => 'E-maily',
        'sms'       => 'SMS',
        'nastaveni' => 'Kontakty a heslo',
    ],
];
$titles = array_merge(...array_values($nav));
$about = [
    'prehled'   => 'Co se děje a co je potřeba udělat.',
    'rezervace' => 'Všechny objednané klientky. Tady termín potvrdíte, přesunete nebo zrušíte.',
    'doba'      => 'Kdy pracujete a kdy máte volno. Podle toho web nabízí volné termíny.',
    'poukazy'   => 'Prodané dárkové poukazy. Označíte je jako zaplacené nebo uplatněné.',
    'zpravy'    => 'Co vám lidé napsali přes kontaktní formulář.',
    'cenik'     => 'Ceny a délky služeb. Změna se projeví na webu i v rezervaci.',
    'sluzby'    => 'Stránky jednotlivých služeb: texty, fotky, časté dotazy.',
    'galerie'   => 'Fotky před a po, ostatní fotky a videa v galerii.',
    'texty'     => 'Nadpisy, texty a velké fotky na stránkách webu.',
    'recenze'   => 'Recenze, které se ukazují na úvodní stránce.',
    'seo'       => 'Jak se stránky zobrazují v Googlu a při sdílení.',
    'emaily'    => 'Schránka, ze které web posílá e-maily, a jejich texty.',
    'sms'       => 'SMS klientkám. Zatím není potřeba nic nastavovat.',
    'nastaveni' => 'Telefon, adresa, sociální sítě a heslo do administrace.',
];
$icons = [
    'prehled'   => '<path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/>',
    'rezervace' => '<rect x="3.5" y="5" width="17" height="16" rx="3"/><path d="M8 3v4M16 3v4M3.5 10.5h17"/>',
    'doba'      => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
    'poukazy'   => '<rect x="3.5" y="9" width="17" height="12" rx="2"/><path d="M2.5 9h19M12 9v12M12 9C9 9 6.5 7.5 7.5 5.5S12 6 12 9c0-3 3.5-5.5 4.5-3.5S15 9 12 9"/>',
    'zpravy'    => '<rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 8 8 5.5L20 8"/>',
    'cenik'     => '<path d="M20 13 11 22l-9-9V3h10z"/><circle cx="7.5" cy="8" r="1.5"/>',
    'sluzby'    => '<path d="M9 6h12M9 12h12M9 18h12M4 6h.01M4 12h.01M4 18h.01"/>',
    'galerie'   => '<rect x="3" y="4" width="18" height="16" rx="3"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="m4 18 5-5 4 4 3-3 4 4"/>',
    'texty'     => '<path d="M4 20h4L19 9l-4-4L4 16zM13.5 6.5l4 4"/>',
    'recenze'   => '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-3-5.6 3 1.1-6.2L3 9.6l6.2-.9z"/>',
    'seo'       => '<circle cx="10.5" cy="10.5" r="6.5"/><path d="m15.5 15.5 5 5"/>',
    'emaily'    => '<path d="M21 3 10 14M21 3l-7 18-4-7-7-4z"/>',
    'sms'       => '<path d="M21 12a8 8 0 0 1-8 8H4l2-3a8 8 0 1 1 15-5z"/>',
    'nastaveni' => '<path d="M4 7h10M18 7h2M4 17h2M10 17h10"/><circle cx="16" cy="7" r="2"/><circle cx="8" cy="17" r="2"/>',
    'web'       => '<path d="M14 4h6v6M20 4l-9 9M19 14v6H4V5h6"/>',
    'out'       => '<path d="M10 4H4v16h6M15 8l4 4-4 4M19 12H9"/>',
    'plus'      => '<path d="M12 5v14M5 12h14"/>',
    'menu'      => '<path d="M4 7h16M4 12h16M4 17h16"/>',
];
$icon = static fn (string $k): string => '<svg class="ico" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icons[$k] . '</svg>';
if (!isset($titles[$p])) $p = 'prehled';

if ($_SERVER['REQUEST_METHOD'] === 'POST') csrf_check();

ob_start();
try {
    require __DIR__ . '/pages/' . $p . '.php';
} catch (RuntimeException $ex) {
    ob_end_clean();
    go(http_build_query(array_intersect_key($_GET, array_flip(['p', 'id', 'slug']))), $ex->getMessage(), false);
}
$body  = ob_get_clean();
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$unread  = (int) db()->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
$waiting = (int) db()->query("SELECT COUNT(*) FROM bookings WHERE status = 'ceka'")->fetchColumn();
$badge = ['zpravy' => $unread, 'rezervace' => $waiting];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title><?= e($titles[$p]) ?> | Admin – Pedikúra JANA</title>
    <link rel="icon" href="<?= e(asset('img/favicon.png')) ?>" type="image/png">
    <link rel="stylesheet" href="<?= e(url('admin/admin.css?v=' . ASSET_VER)) ?>">
    <script src="<?= e(url('admin/admin.js?v=' . ASSET_VER)) ?>" defer></script>
</head>
<body>
    <header class="top">
        <button class="top__menu" type="button" data-menu aria-label="Menu" aria-expanded="false"><span></span><span></span><span></span></button>
        <strong><?= e($titles[$p]) ?></strong>
        <a class="b b--main b--sm" href="?p=rezervace&amp;nova=1">+ Objednat klientku</a>
    </header>
    <nav class="side" data-side>
        <a class="side__brand" href="?"><img src="<?= e(img('logo/logo.jpg')) ?>" alt="" width="64" height="64"><span>Pedikúra JANA</span></a>
        <?php foreach ($nav as $group => $items): ?>
            <p><?= e($group) ?></p>
            <?php foreach ($items as $k => $label): ?>
                <a href="?p=<?= $k ?>"<?= $k === $p ? ' class="on"' : '' ?>><?= $icon($k) ?><span><?= e($label) ?></span><?php if (!empty($badge[$k])): ?><i><?= (int) $badge[$k] ?></i><?php endif; ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <p>Web</p>
        <a href="<?= e(url('')) ?>" target="_blank" rel="noopener"><?= $icon('web') ?><span>Zobrazit web</span></a>
        <form method="post" action="?p=odhlasit"><?= csrf() ?><button class="side__out"><?= $icon('out') ?><span>Odhlásit se</span></button></form>
    </nav>
    <main class="main">
        <?php if ($flash): ?><p class="flash<?= $flash[0] ? '' : ' flash--bad' ?>"><?= e($flash[1]) ?></p><?php endif; ?>
        <p class="intro"><?= e($about[$p]) ?></p>
        <?= $body ?>
    </main>
    <nav class="tabbar" aria-label="Rychlé menu">
        <?php foreach (['prehled' => 'Přehled', 'rezervace' => 'Rezervace'] as $k => $label): ?>
            <a href="?p=<?= $k ?>"<?= $k === $p ? ' class="on"' : '' ?>><?= $icon($k) ?><span><?= $label ?></span></a>
        <?php endforeach; ?>
        <a class="tabbar__add" href="?p=rezervace&amp;nova=1"><i><?= $icon('plus') ?></i><span>Objednat</span></a>
        <a href="?p=cenik"<?= $p === 'cenik' ? ' class="on"' : '' ?>><?= $icon('cenik') ?><span>Ceník</span></a>
        <button type="button" data-menu aria-expanded="false"><?= $icon('menu') ?><span>Vše</span></button>
    </nav>
</body>
</html>
