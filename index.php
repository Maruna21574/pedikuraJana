<?php
$page = [
    'nav'   => 'home',
    'solid' => true,
    'path' => '',
];
require __DIR__ . '/inc/header.php';

$steps = $services['pristrojova-pedikura']['steps'];

// Fotky pro náhled galerie na úvodu: [soubor, popisek]
$bento = [
    ['priestory/priestor.jpg',           'Salon'],
    ['pedikura/po1.jpg',                 'Pedikúra a gel lak'],
    ['kozmetika/produkty.jpg',           'Přípravky'],
    ['paty1/po-pata.jpg',                'Paty a chodidla'],
    ['dratova-spona/dratova-spona.jpg',  'Zarůstající nehty'],
    ['testovanie-mykozy/test.jpg',       'Test na mykózu'],
    ['pedikura/po2.jpg',                 'Pedikúra a gel lak'],
    ['kozmetika/produkty-2.jpg',         'Přípravky'],
    ['popraskane-paty/po.jpg',           'Popraskané paty'],
    ['kurieoko/po.jpg',                  'Kuří oko'],
];
?>

<section class="hero">
    <img class="hero__bg" src="<?= e(img('priestory/priestor.jpg')) ?>" alt="Interiér salonu JANA – Přístrojová pedikúra v Litvínově" fetchpriority="high">
    <div class="hero__shade"></div>
    <div class="wrap hero__inner">
        <div class="hero__panel reveal">
            <p class="label">Litvínov · Náměstí Míru 336</p>
            <h1>Chodidla v dobrých <em>rukou.</em></h1>
            <p class="hero__lead">Přístrojová pedikúra zaměřená na čistou a precizní práci, hygienu a pohodlí klienta. Každému ošetření věnuji dostatek času a důraz na detail.</p>
            <div class="btn-row">
                <a class="btn btn--solid" href="<?= e(url('rezervace')) ?>"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></a>
                <a class="btn btn--outline" href="<?= e(url('cenik')) ?>"><span>Ceník služeb</span></a>
            </div>
        </div>
        <div class="hero__call reveal">
            <small>Raději zavoláte?</small>
            <a href="tel:<?= e(PHONE_LINK) ?>"><?= e(PHONE) ?></a>
        </div>
    </div>
</section>

<section class="section section--sand">
    <div class="wrap">
        <div class="section-head reveal">
            <h2>Naše <em>služby</em></h2>
            <p>Od pravidelné přístrojové pedikúry až po ošetření zarůstajících nehtů a orientační test na mykózu.</p>
        </div>
        <?php service_cards($services, ['domaci-pece']); ?>
    </div>
</section>

<section class="section">
    <div class="wrap split">
        <div class="split__media wipe">
            <img src="<?= e(img('priestory/priestor.jpg')) ?>" alt="Salon JANA – Přístrojová pedikúra" loading="lazy" style="object-position:30% 50%">
        </div>
        <div class="reveal">
            <h2>Klid, čistota a <em>čas jen pro vás</em></h2>
            <p>Salon je zařízený v jemných neutrálních barvách: bílá, světlá šedá, přírodní dřevo a černé detaily. Přesně takovou atmosféru chci pro vás vytvořit.</p>
            <ul class="ticks">
                <li>Sterilizované nástroje a jednorázové brusné nástavce</li>
                <li>Profesionální kosmetika PODOPHARM Therapy</li>
                <li>Individuální přístup, bez spěchu</li>
            </ul>
            <a class="btn btn--solid" href="<?= e(url('o-mne')) ?>"><span>Více o mně</span></a>
        </div>
    </div>
</section>

<section class="section section--dark process-sec">
    <div class="wrap process">
        <div class="process__grid">
            <div class="reveal">
                <h2>Moderní technika, <em>šetrně</em> a přesně</h2>
                <ol>
                    <?php foreach ($steps as [$h, $t]): ?>
                        <li><strong><?= e($h) ?></strong><span><?= e($t) ?></span></li>
                    <?php endforeach; ?>
                </ol>
                <a class="btn btn--light" href="<?= e(url('sluzby/pristrojova-pedikura')) ?>"><span>Přístrojová pedikúra</span></a>
            </div>
            <div class="reveal"><?= video('priprava-leto-video', 'Příprava na léto – ukázka ošetření') ?></div>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <div class="section-head reveal">
            <h2>Nahlédněte <em>do salonu</em></h2>
            <p>Salon, ošetření, přípravky i videa. Vše přehledně rozdělené podle témat.</p>
        </div>
        <div class="gslider reveal" data-gslider>
            <div class="gslider__track" data-gallery tabindex="0" aria-label="Fotogalerie salonu">
                <?php foreach ($bento as [$file, $cap]): ?>
                    <a class="gslider__slide" href="<?= e(img($file)) ?>">
                        <img src="<?= e(img('thumbs/' . $file)) ?>" alt="<?= e($cap) ?>" loading="lazy" draggable="false">
                        <span><?= e($cap) ?></span>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="gslider__bar">
                <div class="gslider__progress" aria-hidden="true"><i data-gprogress></i></div>
                <div class="reviews__nav gslider__nav">
                    <button type="button" data-prev aria-label="Předchozí fotky"><?= icon('arrow', 18) ?></button>
                    <button type="button" data-next aria-label="Další fotky"><?= icon('arrow', 18) ?></button>
                </div>
            </div>
        </div>
        <div class="btn-row reveal" style="justify-content:center">
            <a class="btn btn--solid" href="<?= e(url('galerie')) ?>"><span>Celá galerie</span><?= icon('arrow', 18) ?></a>
            <a class="btn btn--outline" href="<?= e(url('promeny')) ?>"><span>Proměny před a po</span></a>
        </div>
    </div>
</section>

<section class="section section--sand">
    <div class="wrap">
        <div class="section-head reveal">
            <h2>Výsledky mluví <em>samy za sebe</em></h2>
            <p>Posunutím jezdce porovnejte stav před a po ošetření.</p>
        </div>
        <div class="grid-3">
            <?php foreach (array_slice($transformations, 0, 3) as $i => $t): ?>
                <div class="reveal"><?= compare($t['before'], $t['after'], $t['title'], $i + 1) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--white">
    <div class="wrap">
        <div class="section-head reveal">
            <h2>Co říkají <em>klientky</em></h2>
            <p>Skutečné recenze z Googlu od klientek, které se vrací.</p>
        </div>
        <?php reviews_slider($reviews); ?>
    </div>
</section>

<section class="section">
    <div class="wrap duo">
        <div class="panel reveal">
            <h2>Přehledné a férové ceny</h2>
            <ul class="prices">
                <?php foreach (array_slice($price_main, 0, 4) as [$name, $note, $price, $href]): ?>
                    <li><a href="<?= e(url($href)) ?>"><span class="name"><?= e($name) ?></span></a><span class="dots"></span><span class="sum"><?= e($price) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <a class="link" style="margin-top:1.2rem" href="<?= e(url('cenik')) ?>"><span>Kompletní ceník</span><?= icon('arrow', 18) ?></a>
        </div>

        <div class="gift reveal">
            <div>
                <h2>Darujte chvíli <em>péče</em></h2>
                <p>Dárkové poukazy jsou k dispozici v elektronické podobě. Hodnotu poukazu si zvolíte sami.</p>
            </div>
            <a class="btn btn--light" href="<?= e(url('darkove-poukazy')) ?>"><span>Zjistit více</span></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
