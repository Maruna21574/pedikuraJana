<?php
/**
 * SEO jednotlivých stránek: titulek, popis, klíčová slova a obrázek pro sdílení (OG).
 * Výchozí hodnoty jsou zde, v adminu (SEO) se dají u každé stránky přepsat.
 */
require_once __DIR__ . '/data.php';

/** cesta stránky => [název v adminu, titulek, popis, klíčová slova, obrázek] */
function seo_defaults(): array
{
    global $services;
    $out = [
        ''                => ['Úvodní stránka', '', 'Přístrojová pedikúra v Litvínově: pedikúra, gel lak, kuří oka, popraskané paty a zarůstající nehty. Sterilní nástroje, čas jen pro vás. Online rezervace.', 'pedikúra Litvínov, přístrojová pedikúra Litvínov, pedikúra Most, mokrá a suchá pedikúra, ošetření nohou Litvínov', 'priestory/priestor.jpg'],
        'sluzby'          => ['Služby', 'Služby', 'Přístrojová pedikúra, gel lak, ošetření kuřích ok a otlaků, Mykogen PODOPHARM, ortonyxie zarůstajících nehtů a test na mykózu nehtů v Litvínově.', 'služby pedikúra Litvínov, gel lak na nohy, kuří oko, zarůstající nehet, mykóza nehtů', 'pedikura/po1.jpg'],
        'cenik'           => ['Ceník', 'Ceník služeb', '', 'ceník pedikúry, cena přístrojové pedikúry, pedikúra Litvínov cena', 'cennik/cenik.jpg'],
        'galerie'         => ['Galerie', 'Galerie', 'Fotogalerie salonu JANA – Přístrojová pedikúra v Litvínově: paty a chodidla před a po, nehty, zarůstající nehty, pedikúra s gel lakem, videa z ošetření.', 'fotky pedikúra, pedikúra před a po, galerie pedikúra Litvínov', 'pedikura/po2.jpg'],
        'promeny'         => ['Proměny', 'Proměny před a po', 'Fotografie před a po ošetření: popraskané paty, zrohovatělá pokožka, kuří oka, problematické a zarůstající nehty. Skutečné výsledky z Litvínova.', 'popraskané paty před a po, zrohovatělé paty, onycholýza, výsledky pedikúry', 'paty2/pata-po.jpg'],
        'rezervace'       => ['Rezervace', 'Rezervace termínu', 'Rezervujte si termín přístrojové pedikúry v Litvínově online. Vyberte jednu nebo více služeb, volný den a čas. Potvrzení přijde e-mailem.', 'objednat pedikúru Litvínov, online rezervace pedikúra, termín pedikúry', 'priestory/priestor.jpg'],
        'darkove-poukazy' => ['Dárkové poukazy', 'Dárkové poukazy', 'Darujte chvíli péče a odpočinku. Dárkový poukaz na přístrojovou pedikúru v Litvínově si poskládáte online, přijde e-mailem a můžete ho vytisknout.', 'dárkový poukaz pedikúra, poukaz na pedikúru Litvínov, dárek pro maminku', 'pedikura/po2.jpg'],
        'o-mne'           => ['O mně', 'O mně a salonu', 'Jana Kešeláková – přístrojová pedikúra v Litvínově. Hygiena, precizní práce a čas na každého klienta. Certifikáty Gehwol Academy.', 'Jana Kešeláková pedikúra, pedikérka Litvínov, salon pedikúry Litvínov', 'kozmetika/produkty.jpg'],
        'kontakt'         => ['Kontakt', 'Kontakt a objednání', 'Objednejte se na přístrojovou pedikúru v Litvínově: telefon ' . PHONE . ', ' . ADDRESS_1 . ', Litvínov. Kontaktní formulář a rezervace online.', 'kontakt pedikúra Litvínov, pedikúra Náměstí Míru Litvínov', 'priestory/priestor.jpg'],
        'ochrana-osobnich-udaju' => ['Ochrana údajů', 'Ochrana osobních údajů', 'Zásady ochrany osobních údajů (GDPR) webu JANA – Přístrojová pedikúra: jaké údaje zpracováváme, proč, jak dlouho a jaká máte práva.', 'ochrana osobních údajů, GDPR', 'priestory/priestor.jpg'],
        'cookies'         => ['Cookies', 'Zásady cookies', 'Jaké cookies web JANA – Přístrojová pedikúra používá, k čemu slouží a jak je můžete nastavit nebo odmítnout.', 'cookies', 'priestory/priestor.jpg'],
    ];
    $kw = [
        'pristrojova-pedikura' => 'přístrojová pedikúra Litvínov, rozšířená pedikúra, suchá pedikúra, zrohovatělá kůže',
        'gel-lak'              => 'gel lak na nohy Litvínov, gel lak k pedikúře, odstranění gel laku',
        'kuri-oka-otlaky'      => 'kuří oko Litvínov, otlaky na chodidlech, popraskané paty, rhagády',
        'mykogen-podopharm'    => 'Mykogen Podopharm, problematické nehty, onycholýza, ošetření nehtů Litvínov',
        'ortonyxie'            => 'zarůstající nehet Litvínov, ortonyxie, nehtová spona, B/S spona, Naspan',
        'test-na-dermatofyty'  => 'test na mykózu nehtů, dermatofyty test, plíseň nehtů Litvínov',
        'domaci-pece'          => 'domácí péče o chodidla, Podopharm kosmetika, krém na paty',
    ];
    foreach ($services as $slug => $s) {
        $out['sluzby/' . $slug] = ['Služba: ' . $s['title'], $s['title'] . ' Litvínov', $s['lead'], $kw[$slug] ?? $s['title'] . ', pedikúra Litvínov', $s['hero']];
    }
    return $out;
}

/** Obrázek 1200×630 pro sdílení, vytvoří se z fotky při prvním použití. */
function og_image(string $rel): string
{
    $root = dirname(__DIR__) . '/assets/img/';
    $src  = $root . $rel;
    if (!is_file($src) || !function_exists('imagecreatefromstring')) return site_url() . '/assets/img/og-image.jpg';
    $name = 'uploads/og/' . substr(md5($rel . filemtime($src)), 0, 16) . '.jpg';
    if (!is_file($root . $name)) {
        if (!is_dir($root . 'uploads/og')) @mkdir($root . 'uploads/og', 0755, true);
        $im = @imagecreatefromstring((string) file_get_contents($src));
        if (!$im) return site_url() . '/assets/img/og-image.jpg';
        $w = imagesx($im);
        $h = imagesy($im);
        $scale = max(1200 / $w, 630 / $h);
        $cw = (int) (1200 / $scale);
        $ch = (int) (630 / $scale);
        $dst = imagecreatetruecolor(1200, 630);
        imagecopyresampled($dst, $im, 0, 0, intdiv($w - $cw, 2), intdiv($h - $ch, 2), 1200, 630, $cw, $ch);
        if (!@imagejpeg($dst, $root . $name, 84)) return site_url() . '/assets/img/og-image.jpg';
    }
    return site_url() . '/assets/img/' . $name;
}

/** Doplní do $page titulek, popis, klíčová slova a OG obrázek. */
function seo_apply(array $page): array
{
    $path = $page['path'] ?? '';
    $def  = seo_defaults()[$path] ?? null;
    if (!$def || !empty($page['noindex'])) return $page + ['keywords' => '', 'og' => site_url() . '/assets/img/og-image.jpg'];
    $own  = content('seo', [])[$path] ?? [];
    $pick = static fn (string $k, string $fallback): string => ($own[$k] ?? '') !== '' ? $own[$k] : $fallback;
    $page['title']    = $pick('title', $def[1] !== '' ? $def[1] : (string) ($page['title'] ?? ''));
    $desc = $pick('desc', $def[2] !== '' ? $def[2] : (string) ($page['desc'] ?? ''));
    if ($desc !== '') $page['desc'] = $desc;
    $page['keywords'] = $pick('keywords', $def[3]);
    $page['og']       = og_image($pick('image', $def[4]));
    return $page;
}
