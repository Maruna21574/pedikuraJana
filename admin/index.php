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
    'Provoz' => [
        'prehled'   => 'Přehled',
        'rezervace' => 'Rezervace',
        'doba'      => 'Otevírací doba',
        'poukazy'   => 'Dárkové poukazy',
        'zpravy'    => 'Zprávy',
    ],
    'Obsah webu' => [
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
                <a href="?p=<?= $k ?>"<?= $k === $p ? ' class="on"' : '' ?>><?= e($label) ?><?php if (!empty($badge[$k])): ?><i><?= (int) $badge[$k] ?></i><?php endif; ?></a>
            <?php endforeach; ?>
        <?php endforeach; ?>
        <p>Web</p>
        <a href="<?= e(url('')) ?>" target="_blank" rel="noopener">Zobrazit web</a>
        <form method="post" action="?p=odhlasit"><?= csrf() ?><button class="side__out">Odhlásit se</button></form>
    </nav>
    <main class="main">
        <?php if ($flash): ?><p class="flash<?= $flash[0] ? '' : ' flash--bad' ?>"><?= e($flash[1]) ?></p><?php endif; ?>
        <?= $body ?>
    </main>
</body>
</html>
