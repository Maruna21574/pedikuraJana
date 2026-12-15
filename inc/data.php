<?php
/**
 * Obsah webu: služby a ceník. Výchozí hodnoty; vše se dá změnit v adminu.
 */
require_once __DIR__ . '/config.php';

$services = [
    'pristrojova-pedikura' => [
        'title'   => 'Přístrojová pedikúra',
        'short'   => 'Moderní, šetrná a precizní péče o chodidla a nehty.',
        'icon'    => 'foot',
        'price'   => 'od 750 Kč',
        'hero'    => 'nechty-porovnanie/po2.jpg',
        'lead'    => 'Moderní způsob péče o chodidla a nehty s důrazem na šetrné a precizní ošetření – bez zbytečného spěchu a s dostatkem času na každý detail.',
        'text'    => [
            'Přístrojová pedikúra je dnes nejšetrnější způsob, jak udržet chodidla a nehty v dobré kondici. Místo ostrých nástrojů pracuji s jemnými brusnými nástavci, které umožňují přesně odstranit zrohovatělou kůži a upravit nehty bez zbytečného zatížení pokožky.',
            'Používám sterilizované nástroje a jednorázové brusné nástavce, takže máte jistotu hygienického prostředí. Každému ošetření věnuji dostatek času – pedikúra u mě není běh na krátkou trať, ale chvíle, kdy si můžete odpočinout.',
        ],
        'steps'   => [
            ['Úprava nehtů', 'Úprava délky a tvaru nehtů, ošetření nehtových valů a kůžičky.'],
            ['Přístrojové ošetření', 'Odstranění zrohovatělé kůže pomocí moderní přístrojové techniky a pododisku.'],
            ['Vyhlazení', 'Vyhlazení chodidel olejem a pododiskem.'],
            ['Hydratační péče', 'Závěrečná hydratační péče, která pokožce vrátí pohodlí a jemnost.'],
        ],
        'variants' => [
            ['Přístrojová pedikúra', '750 Kč', 'Pravidelná péče o chodidla a nehty.', 'Vhodná pro pravidelně udržovaná chodidla.'],
            ['Přístrojová pedikúra rozšířená', '950 Kč', 'Důkladnější a časově náročnější péče o chodidla a nehty. Ošetření většího rozsahu zrohovatělé a suché pokožky.', 'Vhodná pro chodidla dlouhodobě bez péče, výrazně suchou pokožku nebo časově náročnější ošetření.'],
        ],
        'gallery' => ['pedikura/po2.jpg', 'pedikura/po1.jpg', 'pedikura/pred.jpg', 'pedikura/pred1.jpg'],
        'video'   => ['priprava-leto-video', 'Příprava na léto – ukázka ošetření'],
        'video2'  => ['brusenie-video', 'Ukázka přístrojového broušení'],
        'faq'     => [
            ['Jak dlouho pedikúra trvá?', 'Délka závisí na stavu chodidel a nehtů. Každému ošetření věnuji tolik času, kolik potřebuje – nikdy nespěchám.'],
            ['Jaký je rozdíl mezi základní a rozšířenou pedikúrou?', 'Rozšířená pedikúra je určena pro chodidla dlouhodobě bez péče, výrazně suchou pokožku nebo časově náročnější ošetření. Zahrnuje důkladnější práci s větším rozsahem zrohovatělé kůže.'],
            ['Je pedikúra hygienická?', 'Ano. Používám sterilizované nástroje a jednorázové brusné nástavce.'],
        ],
    ],
    'gel-lak' => [
        'title'   => 'Gel lak',
        'short'   => 'Barevná úprava nehtů – samostatně nebo jako součást pedikúry.',
        'icon'    => 'sparkle',
        'price'   => 'od 390 Kč',
        'hero'    => 'pedikura/po1.jpg',
        'lead'    => 'Aplikace gel laku samostatně nebo jako součást pedikúry. Pro upravené nehty, které vydrží a potěší na první pohled.',
        'text'    => [
            'Gel lak je ideální dokončení pedikúry. Nehty dostanou barvu, lesk a odolnost, díky které vydrží upravené po dlouhou dobu. K dispozici je široká škála odstínů – od nenápadných nude tónů až po výrazné barvy.',
            'Gel lak si můžete nechat nanést k pedikúře, nebo jako samostatnou službu. Pokud nosíte gel lak z jiného salonu, šetrně jej odstraním a nehty připravím na nové ošetření.',
        ],
        'steps'   => [
            ['Příprava nehtu', 'Šetrná úprava nehtu a nehtových valů.'],
            ['Aplikace', 'Precizní nanesení podkladu, barvy a vrchního gelu.'],
            ['Vytvrzení', 'Vytvrzení v lampě pro dlouhou výdrž a lesk.'],
        ],
        'variants' => [
            ['Gel lak k pedikúře', '390 Kč', 'Barevná úprava nehtů při pedikúře.', null],
            ['Aplikace gel laku bez pedikúry', '750 Kč', 'Samostatná úprava nehtů.', null],
            ['Odstranění gel laku z jiného salonu', '150 Kč', 'Šetrné odstranění materiálu.', null],
        ],
        'gallery' => ['pedikura/po1.jpg', 'pedikura/pred.jpg', 'pedikura/pred1.jpg', 'pedikura/po2.jpg'],
        'video'   => null,
        'video2'  => null,
        'faq'     => [
            ['Mohu mít gel lak i bez pedikúry?', 'Ano, gel lak lze aplikovat samostatně.'],
            ['Odstraníte gel lak z jiného salonu?', 'Ano, šetrně jej odstraním a nehty připravím na nové ošetření. Cenu najdete v ceníku.'],
        ],
    ],
    'kuri-oka-otlaky' => [
        'title'   => 'Kuří oka, otlaky a zrohovatělá pokožka',
        'short'   => 'Šetrné ošetření kuřích ok, otlaků, rhagád a ztluštělých nehtů.',
        'icon'    => 'heel',
        'price'   => 'od 150 Kč',
        'hero'    => 'kurieoko/po.jpg',
        'lead'    => 'Šetrné ošetření kuřích ok, otlaků a nadměrně zrohovatělé pokožky, rhagád a ztluštělých nehtů.',
        'text'    => [
            'Kuří oka, otlaky, popraskané paty nebo zrohovatělá pokožka dokážou výrazně zhoršit komfort každodenní chůze. Díky moderní přístrojové technice je mohu ošetřit šetrně a precizně.',
            'Každé chodidlo je jiné, proto ošetření vždy přizpůsobuji aktuálnímu stavu pokožky. Po ošetření vám doporučím vhodnou domácí péči, aby výsledek vydržel co nejdéle.',
        ],
        'steps'   => [
            ['Posouzení stavu', 'Prohlédnu chodidla a společně určíme rozsah ošetření.'],
            ['Šetrné ošetření', 'Přístrojové odstranění otlaků, kuřích ok a nadměrně zrohovatělé kůže.'],
            ['Rhagády a nehty', 'Péče o popraskanou pokožku a ztluštělé nehty.'],
            ['Domácí péče', 'Doporučení vhodných přípravků pro udržení výsledku.'],
        ],
        'variants' => [
            ['Ošetření kuřího oka', 'od 150 Kč', 'Cena podle rozsahu a náročnosti ošetření.', null],
            ['Přístrojová pedikúra rozšířená', '950 Kč', 'Vhodná pro výrazně zrohovatělou a suchou pokožku.', null],
        ],
        'gallery' => ['kurieoko/pred.jpg', 'kurieoko/po.jpg', 'paty1/pred-pata.jpg', 'paty1/po-pata.jpg', 'paty2/pata-pred.jpg', 'paty2/pata-po.jpg'],
        'video'   => ['paty-viedo', 'Ošetření zrohovatělých pat'],
        'video2'  => ['epidermolyticka-ichtyoza', 'Náročné ošetření zrohovatělé pokožky'],
        'faq'     => [
            ['Jak zabránit návratu zrohovatělé kůže?', 'Důležitá je pravidelná péče a vhodné domácí přípravky. Doporučení dostanete přímo po ošetření.'],
            ['Jakou pedikúru zvolit při výrazně suché pokožce?', 'Pro výrazně suchou a zrohovatělou pokožku je vhodná rozšířená přístrojová pedikúra.'],
        ],
    ],
    'mykogen-podopharm' => [
        'title'   => 'Mykogen PODOPHARM',
        'short'   => 'Ošetření problematických nehtů a doporučení vhodné domácí péče.',
        'icon'    => 'drop',
        'price'   => 'dle domluvy',
        'hero'    => 'onycholyza/po.jpg',
        'lead'    => 'Ošetření problematických nehtů a doporučení vhodné domácí péče podle jejich aktuálního stavu.',
        'text'    => [
            'Nehty změněné barvy, ztluštělé, křehké nebo oddělené od nehtového lůžka vyžadují systematický přístup. Pracuji s profesionální řadou PODOPHARM Therapy, která je určena k péči o problematické nehty a pokožku chodidel.',
            'Každý nehet posoudím individuálně a podle jeho stavu navrhnu ošetření i domácí péči. Pravidelnost a trpělivost jsou u problematických nehtů klíčové – proto vás celým procesem provedu.',
        ],
        'steps'   => [
            ['Posouzení nehtu', 'Zhodnocení aktuálního stavu nehtu a okolní pokožky.'],
            ['Ošetření', 'Šetrná úprava a ošetření problematického nehtu.'],
            ['Přípravky PODOPHARM', 'Aplikace vhodných přípravků z řady PODOPHARM Therapy.'],
            ['Plán domácí péče', 'Doporučení domácí péče na míru.'],
        ],
        'variants' => [],
        'gallery' => ['nechty-porovnanie/pred1.jpg', 'nechty-porovnanie/po1.jpg', 'nechty-porovnanie/pred2.jpg', 'nechty-porovnanie/po2.jpg', 'onycholyza/pred.jpg', 'onycholyza/po.jpg', 'onycholyza/pred1.jpg', 'onycholyza/po2.jpg'],
        'video'   => ['nechty-video', 'Ošetření nehtů'],
        'video2'  => null,
        'faq'     => [
            ['Co je onycholýza?', 'Jde o oddělení nehtu od nehtového lůžka. Ošetření a vhodná domácí péče pomáhají nehtu v jeho regeneraci.'],
            ['Jak často je třeba docházet?', 'Záleží na stavu nehtů. Interval doporučím po prvním posouzení.'],
        ],
    ],
    'ortonyxie' => [
        'title'   => 'Ortonyxie – zarůstající nehty',
        'short'   => 'Tamponáda, tejpování, B/S spona a drátová spona Naspan Platinium.',
        'icon'    => 'clip',
        'price'   => 'od 150 Kč',
        'hero'    => 'dratova-spona/dratova-spona.jpg',
        'lead'    => 'Ošetření zarůstajících nehtů pomocí tamponády, tejpování, B/S spony a drátové spony Naspan Platinium.',
        'text'    => [
            'Zarůstající nehet bolí a každý krok může být nepříjemný. Ortonyxie je neinvazivní metoda, která zarůstající nehet šetrně vede do správného tvaru – bez nutnosti chirurgického zákroku.',
            'Podle stavu nehtu zvolím nejvhodnější řešení: tamponádu, tejpování, B/S sponu nebo drátovou sponu Naspan Platinium. V této oblasti se průběžně vzdělávám, certifikáty najdete níže.',
        ],
        'steps'   => [
            ['Tamponáda, tejpování, Sulci Protector', 'Úleva a ochrana nehtového valu při pedikúře.'],
            ['Samostatné ošetření', 'Ošetření zarůstajícího nehtu bez pedikúry.'],
            ['B/S spona', 'Korekční spona, která nehet postupně vede do správného tvaru.'],
            ['Drátová spona Naspan Platinium', 'Jemná drátová spona pro šetrnou korekci.'],
        ],
        'variants' => [
            ['Tamponáda, tejpování nebo Sulci Protector k pedikúře', '150 Kč', null, null],
            ['Samostatné ošetření zarůstajícího nehtu', '350 Kč', 'Bez pedikúry.', null],
            ['Aplikace B/S spony (1 ks)', '600 Kč', null, null],
            ['Drátová spona Naspan Platinium (1 ks)', '900 Kč', null, null],
        ],
        'gallery' => ['tejpovanie/1.jpg', 'dratova-spona/dratova-spona.jpg', 'nechet-chirurgia/pred.jpg', 'nechet-chirurgia/po.jpg'],
        'video'   => null,
        'video2'  => null,
        'certs'   => ['certifikaty/nechtove-spony.jpg', 'certifikaty/zarustajuc-nechet.jpg'],
        'faq'     => [
            ['Kdy zvolit tamponádu a kdy sponu?', 'Záleží na stavu a tvaru nehtu. Vhodné řešení vždy navrhnu po prohlídce.'],
            ['Je potřeba objednání?', 'Ano, doporučuji se objednat telefonicky nebo zprávou, abych pro vás měla dostatek času.'],
        ],
    ],
    'test-na-dermatofyty' => [
        'title'   => 'Test na dermatofyty (mykózu nehtů)',
        'short'   => 'Orientační test při podezření na mykózu nehtu.',
        'icon'    => 'test',
        'price'   => 'dle domluvy',
        'hero'    => 'testovanie-mykozy/test.jpg',
        'lead'    => 'Orientační test při podezření na mykózu nehtu způsobenou dermatofyty.',
        'text'    => [
            'Zežloutlý, ztluštělý nebo drolivý nehet nemusí být vždy mykóza. Rychlý orientační test pomůže zjistit, zda se u nehtu nemůže jednat o infekci způsobenou dermatofyty.',
            'Jde o orientační test – nenahrazuje lékařské vyšetření. Podle výsledku vám doporučím další postup a vhodnou péči.',
        ],
        'steps'   => [
            ['Odběr vzorku', 'Šetrný odběr vzorku z nehtu.'],
            ['Test', 'Vyhodnocení rychlého testu na přítomnost dermatofytů.'],
            ['Doporučení', 'Poradím další postup a vhodnou péči.'],
        ],
        'variants' => [],
        'gallery' => ['testovanie-mykozy/test.jpg', 'testovanie-mykozy/test1.jpg', 'testovanie-mykozy/nechty.jpg', 'testovanie-mykozy/nechty1.jpg'],
        'video'   => null,
        'video2'  => null,
        'faq'     => [
            ['Nahrazuje test lékařské vyšetření?', 'Ne, jde o orientační test. Při podezření na onemocnění je vždy vhodné konzultovat lékaře.'],
        ],
    ],
    'domaci-pece' => [
        'title'   => 'Domácí péče',
        'short'   => 'Doporučení vhodných přípravků podle stavu nehtů a pokožky.',
        'icon'    => 'home',
        'price'   => 'poradenství',
        'hero'    => 'kozmetika/produkty.jpg',
        'lead'    => 'Doporučení vhodných přípravků podle stavu vašich nehtů a pokožky. Výsledek ošetření vydrží déle, když o chodidla pečujete i doma.',
        'text'    => [
            'Profesionální ošetření je základ, ale to, jak o chodidla pečujete mezi návštěvami, rozhoduje o dlouhodobém výsledku. Proto vám vždy doporučím přípravky, které odpovídají stavu vaší pokožky a nehtů.',
            'V salonu pracuji s profesionální kosmetikou PODOPHARM Therapy – krémy, oleje a čističe vhodné i pro náročnou pokožku chodidel.',
        ],
        'steps'   => [
            ['Posouzení', 'Zhodnotím stav pokožky a nehtů.'],
            ['Doporučení', 'Poradím vhodné přípravky a jejich používání.'],
            ['Pravidelná péče', 'Společně nastavíme jednoduchý režim domácí péče.'],
        ],
        'variants' => [],
        'gallery' => ['kozmetika/produkty.jpg', 'kozmetika/produkty-2.jpg'],
        'video'   => null,
        'video2'  => null,
        'faq'     => [],
    ],
];

[$__more, $__common] = require __DIR__ . '/faq.php';
foreach ($services as $__slug => $__svc) {
    $services[$__slug]['faq'] = array_merge($__svc['faq'] ?? [], $__more[$__slug] ?? [], $__common);
}
unset($__more, $__common, $__slug, $__svc);

/** Služby upravené v adminu mají přednost. */
$services = content('services', $services);

/**
 * Recenze z Googlu (přidávají se v adminu). Dokud žádné nejsou, sekce se na webu nezobrazuje.
 */
$reviews = content('reviews', []);

/**
 * Ceník = zároveň položky, které si lze naklikat v rezervaci.
 * price: částka v Kč (0 = dle domluvy), from: cena „od“, minutes: délka v minutách,
 * list: zobrazit v ceníku, book: nabízet v online rezervaci.
 */
$price_items_default = [
    ['id' => 'pedikura',            'group' => 'main',    'name' => 'Přístrojová pedikúra',               'note' => 'Pravidelná péče o chodidla a nehty.',          'price' => 750, 'from' => false, 'minutes' => 60,  'service' => 'pristrojova-pedikura', 'list' => true, 'book' => true],
    ['id' => 'pedikura-rozsirena',  'group' => 'main',    'name' => 'Přístrojová pedikúra rozšířená',      'note' => 'Pro více zatížená chodidla a náročnější péči.', 'price' => 950, 'from' => false, 'minutes' => 90,  'service' => 'pristrojova-pedikura', 'list' => true, 'book' => true],
    ['id' => 'gel-lak',             'group' => 'main',    'name' => 'Gel lak k pedikúře',                 'note' => 'Barevná úprava nehtů.',                        'price' => 390, 'from' => false, 'minutes' => 30,  'service' => 'gel-lak',              'list' => true, 'book' => true],
    ['id' => 'gel-lak-samostatne',  'group' => 'main',    'name' => 'Aplikace gel laku bez pedikúry',     'note' => 'Samostatná úprava nehtů.',                     'price' => 750, 'from' => false, 'minutes' => 60,  'service' => 'gel-lak',              'list' => true, 'book' => true],
    ['id' => 'odstraneni',          'group' => 'main',    'name' => 'Odstranění gel laku z jiného salonu', 'note' => 'Šetrné odstranění materiálu.',                'price' => 150, 'from' => false, 'minutes' => 15,  'service' => 'gel-lak',              'list' => true, 'book' => true],
    ['id' => 'tamponada',           'group' => 'special', 'name' => 'Tamponáda, tejpování nebo Sulci Protector k pedikúře', 'note' => 'Ošetření zarůstajícího nehtu', 'price' => 150, 'from' => false, 'minutes' => 15, 'service' => 'ortonyxie',           'list' => true, 'book' => true],
    ['id' => 'zarustajici',         'group' => 'special', 'name' => 'Samostatné ošetření zarůstajícího nehtu', 'note' => 'Bez pedikúry',                             'price' => 350, 'from' => false, 'minutes' => 30,  'service' => 'ortonyxie',            'list' => true, 'book' => true],
    ['id' => 'bs-spona',            'group' => 'special', 'name' => 'Aplikace B/S spony (1 ks)',          'note' => '',                                             'price' => 600, 'from' => false, 'minutes' => 30,  'service' => 'ortonyxie',            'list' => true, 'book' => true],
    ['id' => 'naspan',              'group' => 'special', 'name' => 'Drátová spona Naspan Platinium (1 ks)', 'note' => '',                                          'price' => 900, 'from' => false, 'minutes' => 45,  'service' => 'ortonyxie',            'list' => true, 'book' => true],
    ['id' => 'kuri-oko',            'group' => 'special', 'name' => 'Ošetření kuřího oka',                'note' => '',                                             'price' => 150, 'from' => true,  'minutes' => 15,  'service' => 'kuri-oka-otlaky',      'list' => true, 'book' => true],
    ['id' => 'mykogen',             'group' => 'special', 'name' => 'Mykogen PODOPHARM',                  'note' => 'Cenu domluvíme po posouzení stavu.',           'price' => 0,   'from' => false, 'minutes' => 30,  'service' => 'mykogen-podopharm',    'list' => false, 'book' => true],
    ['id' => 'test-dermatofyty',    'group' => 'special', 'name' => 'Test na dermatofyty (mykózu nehtů)', 'note' => 'Cenu domluvíme po posouzení stavu.',           'price' => 0,   'from' => false, 'minutes' => 30,  'service' => 'test-na-dermatofyty',  'list' => false, 'book' => true],
];
$price_items = content('prices', $price_items_default);

function price_label(array $it): string
{
    if ((int) $it['price'] <= 0) return 'dle domluvy';
    return (!empty($it['from']) ? 'od ' : '') . number_format((int) $it['price'], 0, ',', ' ') . ' Kč';
}

$price_main = $price_special = [];
foreach ($price_items as $__it) {
    if (empty($__it['list'])) continue;
    $__row = [$__it['name'], $__it['note'] ?: null, price_label($__it), isset($services[$__it['service']]) ? 'sluzby/' . $__it['service'] : 'cenik'];
    if ($__it['group'] === 'special') $price_special[] = $__row; else $price_main[] = $__row;
}

// Ceny u služeb se berou z ceníku, aby se měnily na jednom místě.
foreach ($services as $__slug => &$__svc) {
    $__own = array_values(array_filter($price_items, static fn ($i) => $i['service'] === $__slug && !empty($i['list'])));
    $__svc['variants'] = array_map(static fn ($i) => [$i['name'], price_label($i), $i['note'] ?: null, null], $__own);
    $__paid = array_filter(array_column($__own, 'price'));
    $__svc['price'] = $__paid ? 'od ' . number_format(min($__paid), 0, ',', ' ') . ' Kč' : ($__slug === 'domaci-pece' ? 'poradenství' : 'dle domluvy');
}
unset($__svc, $__it, $__row, $__own, $__paid, $__slug);

/** Text stránky upravitelný v adminu. */
function t(string $key): string
{
    static $defs = null;
    if ($defs === null) {
        $defs = [];
        foreach (require __DIR__ . '/texts.php' as [, $fields]) {
            foreach ($fields as $k => $f) $defs[$k] = $f[2];
        }
    }
    $own = content('texts', []);
    return isset($own[$key]) && $own[$key] !== '' ? $own[$key] : ($defs[$key] ?? '');
}

/** Jednoduché SVG ikony (outline, 1.4px). */
function icon(string $name, int $size = 28): string
{
    $paths = [
        'foot'    => '<path d="M9 3c-2 0-3.5 2.5-3.5 6S6 14 6 17c0 2.5 1.5 4 3.5 4s3-1.3 3-3.5c0-2 1-3 1-6.5S12.5 3 9 3z"/><circle cx="16" cy="5" r="1"/><circle cx="19" cy="8" r="1"/><circle cx="20" cy="12" r=".9"/>',
        'sparkle' => '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M19 15l.7 1.8L21.5 17.5l-1.8.7L19 20l-.7-1.8-1.8-.7 1.8-.7z"/>',
        'heel'    => '<path d="M7 3c-1 4-1 8 0 11 .6 2 .4 4-.5 6h9c1-3 1.5-6 1-9-.4-2.4-.4-5 1-8"/><path d="M10 12l2 1.5-2 1.5"/>',
        'drop'    => '<path d="M12 3c3.5 4.2 6 7.2 6 10.5a6 6 0 0 1-12 0C6 10.2 8.5 7.2 12 3z"/>',
        'clip'    => '<path d="M5 15c0-5 3-9 7-9s7 4 7 9"/><path d="M5 15h14"/><path d="M8.5 15c0-3 1.5-5.5 3.5-5.5s3.5 2.5 3.5 5.5"/>',
        'test'    => '<path d="M9 3h6"/><path d="M10 3v6.5L5.5 19a1.5 1.5 0 0 0 1.3 2.2h10.4a1.5 1.5 0 0 0 1.3-2.2L14 9.5V3"/><path d="M8 15h8"/>',
        'home'    => '<path d="M4 11l8-7 8 7"/><path d="M6 10v10h12V10"/><path d="M10 20v-5h4v5"/>',
        'heart'   => '<path d="M12 20s-7-4.4-7-10a4 4 0 0 1 7-2.5A4 4 0 0 1 19 10c0 5.6-7 10-7 10z"/>',
        'gift'    => '<rect x="4" y="9" width="16" height="11" rx="1"/><path d="M3 9h18v3H3zM12 9v11"/><path d="M12 9c-3 0-5-1-5-3a2 2 0 0 1 3.5-1L12 9zM12 9c3 0 5-1 5-3a2 2 0 0 0-3.5-1L12 9z"/>',
        'pin'     => '<path d="M12 21s-6.5-6-6.5-11a6.5 6.5 0 0 1 13 0c0 5-6.5 11-6.5 11z"/><circle cx="12" cy="10" r="2.3"/>',
        'phone'   => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A15 15 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
        'insta'   => '<rect x="4" y="4" width="16" height="16" rx="4.5"/><circle cx="12" cy="12" r="3.6"/><circle cx="16.8" cy="7.2" r=".8" fill="currentColor"/>',
        'fb'      => '<path d="M14 21v-8h2.7l.5-3.2H14V7.7c0-1 .4-1.7 1.8-1.7h1.5V3.2C17 3.1 16.1 3 15.1 3 12.9 3 11 4.3 11 7.1v2.7H8.2V13H11v8z"/>',
        'shield'  => '<path d="M12 3l7 3v5.5c0 4.3-3 7.6-7 9.5-4-1.9-7-5.2-7-9.5V6z"/><path d="M9 12l2 2 4-4"/>',
        'clock'   => '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>',
        'mail'    => '<rect x="3.5" y="5.5" width="17" height="13" rx="2.5"/><path d="M4.5 8.5l7.5 5.2 7.5-5.2"/>',
        'arrow'   => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'chevron' => '<path d="M6.5 9.5l5.5 5.5 5.5-5.5"/>',
        'image'   => '<rect x="3.5" y="4.5" width="17" height="15" rx="2.5"/><circle cx="9" cy="10" r="1.6"/><path d="M4 17l5-4.5 3.5 3 3-2.5 4.5 4"/>',
        'compare' => '<rect x="3.5" y="5" width="7.5" height="14" rx="2"/><rect x="13" y="5" width="7.5" height="14" rx="2"/><path d="M12 3v18"/>',
        'tag'     => '<path d="M4 12.5V5.5A1.5 1.5 0 0 1 5.5 4h7L20 11.5 12.5 19z"/><circle cx="8.5" cy="8.5" r="1.1"/>',
    ];
    $p = $paths[$name] ?? '';
    return '<svg class="icon" width="' . $size . '" height="' . $size . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $p . '</svg>';
}
