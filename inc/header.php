<?php
/**
 * Společná hlavička: <head>, navigace.
 * Očekává proměnnou $page = ['title', 'desc', 'nav', 'og' (volitelně), 'schema' (volitelně), 'path'].
 */
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/components.php';
require_once __DIR__ . '/seo.php';

$page      = seo_apply($page ?? []);
$title     = empty($page['title']) ? SITE_NAME . ' | Litvínov' : $page['title'] . ' | ' . SITE_SHORT;
$desc      = $page['desc'] ?? 'Přístrojová pedikúra v Litvínově zaměřená na čistou a precizní práci, hygienu a pohodlí klienta. Každému ošetření věnuji dostatek času a důraz na detail.';
$canonical = site_url() . '/' . ltrim($page['path'] ?? '', '/');
$ogImage   = $page['og'];
$nav       = $page['nav'] ?? '';

/**
 * Hlavní menu: klíč => [popisek, odkaz, [podpoložky: klíč => [popisek, odkaz]]].
 * Položky s podpoložkami se zobrazí jako rozbalovací nabídka.
 */
$serviceLinks = [];
foreach ($services as $slug => $svc) {
    $serviceLinks['sluzby/' . $slug] = [$svc['title'], 'sluzby/' . $slug, $svc['icon'], $svc['short'], $svc['hero'] ?? ''];
}
$serviceLinks['cenik'] = ['Kompletní ceník', 'cenik', 'tag', 'Přehledné ceny bez překvapení, platba v salonu.', 'pedikura/po2.jpg'];

$menu = [
    'sluzby'  => ['Služby', 'sluzby', $serviceLinks],
    'cenik'   => ['Ceník', 'cenik', []],
    'galerie' => ['Galerie', 'galerie', ['galerie' => ['Fotogalerie a videa', 'galerie', 'image', 'Salon, ošetření i přípravky.', 'priestory/priestor.jpg'], 'promeny' => ['Proměny před a po', 'promeny', 'compare', 'Posuvníkem porovnejte výsledky.', 'paty2/pata-po.jpg']]],
    'poukazy' => ['Poukazy', 'darkove-poukazy', []],
    'o-mne'   => ['O mně', 'o-mne', []],
    'kontakt' => ['Kontakt', 'kontakt', []],
];

$schema = [
    '@context'    => 'https://schema.org',
    '@type'       => 'HealthAndBeautyBusiness',
    'name'        => SITE_NAME,
    'description' => $desc,
    'url'         => site_url() . '/',
    'image'       => $ogImage,
    'logo'        => site_url() . '/assets/img/logo/logo.jpg',
    'telephone'   => PHONE,
    'address'     => [
        '@type'           => 'PostalAddress',
        'streetAddress'   => ADDRESS_1,
        'addressLocality' => 'Litvínov',
        'postalCode'      => '43601',
        'addressCountry'  => 'CZ',
    ],
    'sameAs'      => [FACEBOOK, INSTAGRAM],
    'email'       => EMAIL,
    'geo'         => ['@type' => 'GeoCoordinates', 'latitude' => MAP_LAT, 'longitude' => MAP_LNG],
    'areaServed'  => ['Litvínov', 'Most'],
    'priceRange'  => '150–950 Kč',
    'potentialAction' => ['@type' => 'ReserveAction', 'target' => site_url() . '/rezervace'],
];
?>
<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?></title>
    <meta name="description" content="<?= e($desc) ?>">
    <?php if ($page['keywords'] !== ''): ?><meta name="keywords" content="<?= e($page['keywords']) ?>"><?php endif; ?>
    <meta name="theme-color" content="#FAF8F5">
    <?php if (!empty($page['noindex'])): ?><meta name="robots" content="noindex"><?php endif; ?>
    <link rel="canonical" href="<?= e($canonical) ?>">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="cs_CZ">
    <meta property="og:site_name" content="<?= e(SITE_NAME) ?>">
    <meta property="og:title" content="<?= e($title) ?>">
    <meta property="og:description" content="<?= e($desc) ?>">
    <meta property="og:url" content="<?= e($canonical) ?>">
    <meta property="og:image" content="<?= e($ogImage) ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= e($title) ?>">
    <meta name="twitter:description" content="<?= e($desc) ?>">
    <meta name="twitter:image" content="<?= e($ogImage) ?>">

    <link rel="icon" href="<?= e(asset('img/favicon.png')) ?>" type="image/png">
    <link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">

    <link rel="preload" href="<?= e(asset('fonts/libre-caslon-normal-400-latin.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="<?= e(asset('fonts/inter-normal-latin.woff2')) ?>" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/main.css?v=' . ASSET_VER)) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/app.css?v=' . ASSET_VER)) ?>">
    <script type="application/ld+json"><?= json_encode($schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
</head>
<body class="page-<?= e($nav ?: 'default') ?>">
<a class="skip-link" href="#obsah">Přeskočit na obsah</a>

<header class="site-header<?= !empty($page['solid']) ? ' site-header--solid' : '' ?>" id="top">
    <div class="wrap site-header__inner">
        <a class="brand" href="<?= e(url('')) ?>" aria-label="<?= e(SITE_NAME) ?> – úvodní stránka">
            <img src="<?= e(img('logo/logo.jpg')) ?>" alt="JANA – Přístrojová pedikúra" width="94" height="94">
        </a>

        <nav class="nav" id="nav" aria-label="Hlavní navigace">
            <ul>
                <?php foreach ($menu as $key => [$label, $href, $children]):
                    $current = $nav === $key || ($children && in_array($nav, ['promeny'], true) && isset($children[$nav])); ?>
                    <?php if ($children): ?>
                        <li class="has-sub">
                            <a href="<?= e(url($href)) ?>"<?= $current ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
                            <button class="sub-toggle" type="button" aria-expanded="false" aria-label="Rozbalit nabídku: <?= e($label) ?>"><?= icon('chevron', 16) ?></button>
                            <ul class="sub<?= count($children) > 3 ? ' sub--wide' : '' ?>">
                                <?php foreach ($children as $ck => [$cl, $ch, $ci, $cd, $cp]): ?>
                                    <li<?= $ck === 'cenik' ? ' class="sub__all"' : '' ?>>
                                        <a href="<?= e(url($ch)) ?>"<?= $nav === $ck ? ' aria-current="page"' : '' ?>>
                                            <?php if ($cp !== ''): ?>
                                                <span class="sub__ico sub__ico--photo"><img src="<?= e(thumb($cp)) ?>" alt="" width="52" height="52" loading="lazy"></span>
                                            <?php else: ?>
                                                <span class="sub__ico"><?= icon($ci, 20) ?></span>
                                            <?php endif; ?>
                                            <span class="sub__txt"><strong><?= e($cl) ?></strong><small><?= e($cd) ?></small></span>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li><a href="<?= e(url($href)) ?>"<?= $nav === $key ? ' aria-current="page"' : '' ?>><?= e($label) ?></a></li>
                    <?php endif; ?>
                <?php endforeach; ?>
            </ul>
            <a class="btn btn--solid btn--small" href="<?= e(url('rezervace')) ?>"><span>Rezervovat</span></a>
            <div class="nav__foot">
                <a href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone', 18) ?><span><?= e(PHONE) ?></span></a>
                <a href="mailto:<?= e(EMAIL) ?>"><?= icon('mail', 18) ?><span><?= e(EMAIL) ?></span></a>
                <p><?= icon('pin', 18) ?><span><?= e(ADDRESS_1) ?>, <?= e(ADDRESS_2) ?></span></p>
            </div>
        </nav>

        <button class="burger" type="button" aria-controls="nav" aria-expanded="false" aria-label="Otevřít menu"><span></span><span></span></button>
    </div>
</header>

<main id="obsah">
