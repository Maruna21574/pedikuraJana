<?php
$page = [
    'nav'   => 'home',
    'solid' => true,
    'path' => '',
];
require __DIR__ . '/inc/header.php';

require __DIR__ . '/inc/gallery.php';

$steps = $services['pristrojova-pedikura']['steps'] ?? [];

// Náhled galerie na úvodu: z každého případu jedna fotka (přednostně „po“)
$bento = [];
foreach ($gallery_cases as $c) {
    $file = $c['after'][0] ?? $c['photos'][0] ?? null;
    if ($file) $bento[] = [$file, $c['title']];
}
usort($bento, static fn ($a, $b) => (int) !str_starts_with($a[0], 'priestory/') <=> (int) !str_starts_with($b[0], 'priestory/'));
$bento = array_slice($bento, 0, 10);
?>

<section class="hero">
    <img class="hero__bg" src="<?= e(img(t('home.hero'))) ?>" alt="Interiér salonu JANA – Přístrojová pedikúra v Litvínově" fetchpriority="high">
    <div class="hero__shade"></div>
    <div class="wrap hero__inner">
        <div class="hero__panel reveal">
            <p class="label"><?= e(t('home.label')) ?></p>
            <h1><?= em(t('home.title')) ?></h1>
            <p class="hero__lead"><?= e(t('home.lead')) ?></p>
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

<?php $perks = array_values(array_filter(array_map('trim', explode("\n", t('home.salon_list')))));
if ($perks): ?>
<div class="ticker">
    <div class="ticker__track">
        <?php for ($copy = 0; $copy < 4; $copy++): ?>
            <ul<?= $copy ? ' aria-hidden="true"' : '' ?>>
                <?php foreach ($perks as $perk): ?><li><?= e($perk) ?></li><?php endforeach; ?>
            </ul>
        <?php endfor; ?>
    </div>
</div>
<?php endif; ?>

<section class="section section--sand">
    <div class="wrap">
        <div class="section-head reveal">
            <h2><?= em(t('home.services')) ?></h2>
            <p><?= e(t('home.services_txt')) ?></p>
        </div>
        <?php service_cards($services, ['domaci-pece']); ?>
    </div>
</section>

<section class="section">
    <div class="wrap split">
        <div class="split__media wipe">
            <img src="<?= e(img(t('home.salon_img'))) ?>" alt="Salon JANA – Přístrojová pedikúra" loading="lazy" style="object-position:30% 50%">
        </div>
        <div class="reveal">
            <h2><?= em(t('home.salon')) ?></h2>
            <p><?= e(t('home.salon_txt')) ?></p>
            <ul class="ticks">
                <?php foreach (array_filter(array_map('trim', explode("\n", t('home.salon_list')))) as $li): ?><li><?= e($li) ?></li><?php endforeach; ?>
            </ul>
            <a class="btn btn--solid" href="<?= e(url('o-mne')) ?>"><span>Více o mně</span></a>
        </div>
    </div>
</section>

<section class="section section--dark process-sec">
    <div class="wrap process">
        <div class="process__grid">
            <div class="reveal">
                <h2><?= em(t('home.process')) ?></h2>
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
            <h2><?= em(t('home.gallery')) ?></h2>
            <p><?= e(t('home.gallery_txt')) ?></p>
        </div>
        <div class="gslider reveal" data-gslider>
            <div class="gslider__track" data-gallery tabindex="0" aria-label="Fotogalerie salonu">
                <?php foreach ($bento as [$file, $cap]): ?>
                    <a class="gslider__slide" href="<?= e(img($file)) ?>">
                        <img src="<?= e(thumb($file)) ?>" alt="<?= e($cap) ?>" loading="lazy" draggable="false">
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
            <h2><?= em(t('home.results')) ?></h2>
            <p><?= e(t('home.results_txt')) ?></p>
        </div>
        <div class="grid-3">
            <?php foreach (array_slice($transformations, 0, 3) as $i => $t): ?>
                <div class="reveal"><?= compare($t['before'], $t['after'], $t['title'], $i + 1) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($reviews): ?>
<section class="section section--white">
    <div class="wrap">
        <div class="section-head reveal">
            <h2><?= em(t('home.reviews')) ?></h2>
            <p><?= e(t('home.reviews_txt')) ?></p>
        </div>
        <?php reviews_slider($reviews); ?>
    </div>
</section>
<?php endif; ?>

<section class="section">
    <div class="wrap duo">
        <div class="panel reveal">
            <h2><?= em(t('home.prices')) ?></h2>
            <ul class="prices">
                <?php foreach (array_slice($price_main, 0, 4) as [$name, $note, $price, $href]): ?>
                    <li><a href="<?= e(url($href)) ?>"><span class="name"><?= e($name) ?></span></a><span class="dots"></span><span class="sum"><?= e($price) ?></span></li>
                <?php endforeach; ?>
            </ul>
            <a class="link" style="margin-top:1.2rem" href="<?= e(url('cenik')) ?>"><span>Kompletní ceník</span><?= icon('arrow', 18) ?></a>
        </div>

        <div class="gift reveal">
            <div>
                <h2><?= em(t('home.gift')) ?></h2>
                <p><?= e(t('home.gift_txt')) ?></p>
            </div>
            <a class="btn btn--light" href="<?= e(url('darkove-poukazy')) ?>"><span>Zjistit více</span></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
