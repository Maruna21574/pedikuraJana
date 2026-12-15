<?php
/**
 * Galerie po „případech“: fotky před, fotky po, ostatní fotky a videa, které patří k sobě.
 * Výchozí rozdělení je níže, v adminu (Galerie) se dá všechno změnit.
 * slider = na stránce Proměny zobrazit posuvník (první fotka před + první fotka po; musí jít o stejnou nohu).
 */
require_once __DIR__ . '/data.php';

$gallery_cats = [
    'paty'     => 'Paty a chodidla',
    'nehty'    => 'Nehty',
    'pedikura' => 'Pedikúra a gel lak',
    'salon'    => 'Salon a přípravky',
];

$case = static fn (string $cat, string $title, bool $slider, array $before, array $after, array $photos = [], array $videos = []): array
    => compact('cat', 'title', 'slider', 'before', 'after', 'photos', 'videos');
$vid = static fn (string $name, string $title): array
    => ['src' => $name . '.mp4', 'poster' => $name . '-poster.jpg', 'title' => $title];

$gallery_default = [
    $case('paty', 'Popraskaná pata', true, ['paty1/pred-pata.jpg', 'paty1/pred-pata-2.jpg'], ['paty1/po-pata.jpg'], [], [$vid('paty-viedo', 'Ošetření pat')]),
    $case('paty', 'Suchá a zrohovatělá pata', true, ['paty2/pata-pred.jpg'], ['paty2/pata-po.jpg']),
    $case('paty', 'Praskliny na patě', true, ['popraskane-paty/pred.jpg'], ['popraskane-paty/po.jpg', 'popraskane-paty/po1.jpg']),
    $case('paty', 'Výrazně zrohovatělé chodidlo', true, ['nohy-extrem/pred1.jpg'], ['nohy-extrem/po1.jpg']),
    $case('paty', 'Zrohovatělé chodidlo a prsty', false, ['nohy-extrem/pred.jpg'], ['nohy-extrem/po2.jpg']),
    $case('paty', 'Hluboké praskliny paty', true, ['nohy-extrem/pred2.jpg', 'nohy-extrem/pred3.jpg'], ['nohy-extrem/po3.jpg']),
    $case('paty', 'Epidermolytická ichtyóza', true, ['epidermolyticka-ichtyoza/pred.jpg'], ['epidermolyticka-ichtyoza/po.jpg'], [], [$vid('epidermolyticka-ichtyoza', 'Náročné ošetření pokožky')]),
    $case('paty', 'Kuří oko', true, ['kurieoko/pred.jpg'], ['kurieoko/po.jpg']),
    $case('nehty', 'Ztluštělé nehty', true, ['nohy-extrem/pred4.jpg', 'nohy-extrem/pred5.jpg'], ['nohy-extrem/po4.jpg']),
    $case('nehty', 'Problematické nehty', true, ['nechty-porovnanie/pred1.jpg'], ['nechty-porovnanie/po1.jpg'], [], [$vid('nechty-video', 'Ošetření nehtů')]),
    $case('nehty', 'Ošetření nehtů PODOPHARM', true, ['nechty-porovnanie/pred2.jpg'], ['nechty-porovnanie/po2.jpg']),
    $case('nehty', 'Onycholýza', true, ['onycholyza/pred.jpg'], ['onycholyza/po2.jpg']),
    $case('nehty', 'Onycholýza – regenerace', true, ['onycholyza/pred1.jpg'], ['onycholyza/po.jpg']),
    $case('nehty', 'Zarůstající nehet', true, ['nechet-chirurgia/pred.jpg', 'nechet-chirurgia/pred1.jpg'], ['nechet-chirurgia/po.jpg']),
    $case('nehty', 'Drátová spona Naspan Platinium', false, [], [], ['dratova-spona/dratova-spona.jpg']),
    $case('nehty', 'Tejpování zarůstajícího nehtu', false, [], [], ['tejpovanie/1.jpg']),
    $case('nehty', 'Test na mykózu nehtů', false, [], [], ['testovanie-mykozy/nechty.jpg', 'testovanie-mykozy/nechty1.jpg', 'testovanie-mykozy/test.jpg', 'testovanie-mykozy/test1.jpg']),
    $case('pedikura', 'Pedikúra a gel lak', true, ['pedikura/pred.jpg', 'pedikura/pred1.jpg'], ['pedikura/po2.jpg', 'pedikura/po1.jpg']),
    $case('pedikura', 'Jak pracuji', false, [], [], [], [$vid('brusenie-video', 'Přístrojové broušení'), $vid('priprava-leto-video', 'Příprava na léto')]),
    $case('salon', 'Salon', false, [], [], ['priestory/priestor.jpg']),
    $case('salon', 'Přípravky PODOPHARM', false, [], [], ['kozmetika/produkty.jpg', 'kozmetika/produkty-2.jpg']),
    $case('salon', 'Certifikáty', false, [], [], ['certifikaty/nechtove-spony.jpg', 'certifikaty/zarustajuc-nechet.jpg']),
];
unset($case, $vid);

$gallery_cases = content('gallery', $gallery_default);

/** Dvojice pro posuvník před / po. */
$transformations = [];
foreach ($gallery_cases as $__c) {
    if (!empty($__c['slider']) && !empty($__c['before'][0]) && !empty($__c['after'][0])) {
        $transformations[] = ['cat' => $__c['cat'], 'title' => $__c['title'], 'before' => $__c['before'][0], 'after' => $__c['after'][0]];
    }
}
unset($__c);
