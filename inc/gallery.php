<?php
/**
 * Galerie: kategorie odpovídají složkám s fotkami (assets/img/<složka>).
 * Fotky se načítají automaticky – stačí přidat soubor do složky.
 */

/** slug kategorie => [název, [složky]] */
$gallery_cats = [
    'salon'    => ['Salon',                 ['priestory']],
    'pedikura' => ['Pedikúra a gel lak',    ['pedikura']],
    'paty'     => ['Paty a chodidla',       ['paty1', 'paty2', 'popraskane-paty']],
    'narocna'  => ['Náročná ošetření',      ['nohy-extrem', 'epidermolyticka-ichtyoza']],
    'oka'      => ['Kuří oka',              ['kurieoko']],
    'nehty'    => ['Nehty',                 ['nechty-porovnanie', 'onycholyza']],
    'zarust'   => ['Zarůstající nehty',     ['nechet-chirurgia', 'dratova-spona', 'tejpovanie']],
    'mykoza'   => ['Test na mykózu',        ['testovanie-mykozy']],
    'produkty' => ['Přípravky',             ['kozmetika']],
    'cert'     => ['Certifikáty',           ['certifikaty']],
];

$gallery_videos = [
    ['priprava-leto-video',     'Příprava na léto'],
    ['paty-viedo',              'Ošetření pat'],
    ['brusenie-video',          'Přístrojové broušení'],
    ['nechty-video',            'Ošetření nehtů'],
    ['epidermolyticka-ichtyoza', 'Náročné ošetření pokožky'],
];

/** Všechny fotky kategorie: [['src' => ..., 'thumb' => ..., 'tag' => 'Před'|'Po'|null], ...] */
function gallery_items(array $folders): array
{
    $out = [];
    foreach ($folders as $folder) {
        $files = glob(dirname(__DIR__) . '/assets/img/' . $folder . '/*.jpg') ?: [];
        natsort($files);
        foreach ($files as $f) {
            $name = strtolower(pathinfo($f, PATHINFO_FILENAME));
            $tag  = null;
            if (preg_match('/(^|-)pred/', $name))            $tag = 'Před';
            elseif (preg_match('/(^|-)po\d*(-|$)/', $name))  $tag = 'Po';
            $base = basename($f);
            $out[] = ['src' => $folder . '/' . $base, 'thumb' => 'thumbs/' . $folder . '/' . $base, 'tag' => $tag];
        }
    }
    return $out;
}
