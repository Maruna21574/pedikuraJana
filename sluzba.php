<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/data.php';

$slug = preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['s'] ?? ''));
if (!isset($services[$slug])) {
    http_response_code(404);
    require __DIR__ . '/404.php';
    exit;
}
$s = $services[$slug];
$cur = $slug; // header.php přepisuje $slug při skládání menu

$page = [
    'title' => $s['title'],
    'desc'  => $s['lead'],
    'nav'   => 'sluzby',
    'path'  => 'sluzby/' . $slug,
];
require __DIR__ . '/inc/header.php';

$slug  = $cur;
$faqAll = $s['faq'] ?? [];

$slugs = array_keys($services);
$pos   = array_search($slug, $slugs, true);
$prev  = $slugs[($pos - 1 + count($slugs)) % count($slugs)];
$next  = $slugs[($pos + 1) % count($slugs)];
?>

<header class="d-hero">
    <div class="wrap d-hero__grid">
        <div class="d-hero__text">
            <nav class="crumbs" aria-label="Drobečková navigace">
                <a href="<?= e(url('')) ?>">Úvod</a><span aria-hidden="true">/</span><a href="<?= e(url('sluzby')) ?>">Služby</a>
            </nav>
            <h1><?= e($s['title']) ?></h1>
            <p class="lead"><?= e($s['lead']) ?></p>
            <div class="btn-row">
                <a class="btn btn--solid" href="<?= e(url('rezervace?sluzba=' . $slug)) ?>"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></a>
                <a class="link" href="<?= e(url('cenik')) ?>"><span>Ceník</span><?= icon('arrow', 18) ?></a>
            </div>
        </div>
        <div class="d-hero__media wipe">
            <img src="<?= e(img($s['hero'])) ?>" alt="<?= e($s['title']) ?>" fetchpriority="high">
            <div class="d-chip d-chip--price"><small>Cena</small><strong><?= e($s['price']) ?></strong></div>
            <div class="d-chip d-chip--loc"><?= icon('pin', 16) ?><span>Litvínov</span></div>
        </div>
    </div>
</header>

<section class="section d-panel">
<div class="wrap d-body">
    <div class="d-body__main">
        <div class="prose reveal">
            <?php foreach ($s['text'] as $i => $p): ?>
                <?php if ($i === 0): ?><p><?= e($p) ?></p>
                <?php else: ?><div class="d-note"><?= icon('sparkle', 20) ?><p><?= e($p) ?></p></div><?php endif; ?>
            <?php endforeach; ?>
        </div>

        <?php if ($slug === 'pristrojova-pedikura') pedicure_compare(); ?>

        <?php if ($s['steps']): ?>
            <p class="d-kicker reveal">Postup</p>
            <h2 class="reveal">Co ošetření <em>zahrnuje</em></h2>
            <ol class="flow reveal">
                <?php foreach ($s['steps'] as $n => [$h, $t]): ?>
                    <li data-n="<?= sprintf('%02d', $n + 1) ?>"><h3><?= e($h) ?></h3><p><?= e($t) ?></p></li>
                <?php endforeach; ?>
            </ol>
        <?php endif; ?>

        <?php if ($s['gallery']): ?>
            <p class="d-kicker reveal">Galerie</p>
            <h2 class="reveal">Fotografie</h2>
            <div class="gslider gslider--sm reveal" data-gslider>
                <div class="gslider__track" data-gallery tabindex="0" aria-label="Fotografie: <?= e($s['title']) ?>">
                    <?php foreach ($s['gallery'] as $g): ?>
                        <a class="gslider__slide" href="<?= e(img($g)) ?>"><img src="<?= e(img($g)) ?>" alt="<?= e($s['title']) ?>" loading="lazy" draggable="false"></a>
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
        <?php endif; ?>

        <?php if (!empty($s['video'])): ?>
            <p class="d-kicker reveal">Ukázka</p>
            <h2 class="reveal">Video</h2>
            <div class="videos reveal">
                <?= video($s['video'][0], $s['video'][1], $s['video'][2] ?? '') ?>
                <?php if (!empty($s['video2'])) echo video($s['video2'][0], $s['video2'][1], $s['video2'][2] ?? ''); ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($s['certs'])): ?>
            <p class="d-kicker reveal">Vzdělávání</p>
            <h2 class="reveal">Certifikáty</h2>
            <p class="reveal">V ošetření zarůstajících nehtů se průběžně vzdělávám. Absolvovala jsem odborné semináře Gehwol Academy.</p>
            <div class="frames reveal" data-gallery>
                <?php foreach ($s['certs'] as $c): ?>
                    <a class="mosaic__item" href="<?= e(img($c)) ?>"><img src="<?= e(img($c)) ?>" alt="Osvědčení o absolvování odborného semináře" loading="lazy"></a>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <?php if ($faqAll): ?>
            <p class="d-kicker reveal">Otázky</p>
            <h2 class="reveal">Časté <em>dotazy</em></h2>
            <div class="faq reveal">
                <?php foreach ($faqAll as [$q, $a]): ?>
                    <details><summary><?= e($q) ?></summary><p><?= e($a) ?></p></details>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>

    <aside class="d-body__aside">
        <div class="sheet reveal">
            <?php if ($s['variants']): ?>
                <p class="sheet__kicker">Ceník</p>
                <?php foreach ($s['variants'] as [$name, $price, $note, $for]): ?>
                    <div class="sheet__row"><strong><?= e($name) ?></strong></div>
                    <?php if ($note): ?><small><?= e($note) ?></small><?php endif; ?>
                    <?php if ($for): ?><small><em><?= e($for) ?></em></small><?php endif; ?>
                <?php endforeach; ?>
            <?php else: ?>
                <p class="sheet__kicker">Rezervace</p>
                <p class="sheet__big"><?= e($s['title']) ?></p>
                <small style="margin:0">Cenu a postup domluvíme po posouzení stavu.</small>
            <?php endif; ?>
            <a class="btn btn--solid btn--block" href="<?= e(url('rezervace?sluzba=' . $slug)) ?>"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></a>
            <a class="btn btn--outline btn--block" href="<?= e(url('cenik')) ?>"><span>Kompletní ceník</span></a>
            <a class="sheet__phone" href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone', 18) ?><span>nebo volejte</span><strong><?= e(PHONE) ?></strong></a>
        </div>
    </aside>
</div>

<?php
// tři další služby v pořadí za touto (cyklicky)
$others = [];
for ($i = 1; $i <= 3; $i++) { $k = $slugs[($pos + $i) % count($slugs)]; $others[$k] = $services[$k]; }
?>
<div class="wrap more">
    <div class="more__head reveal">
        <div>
            <p class="d-kicker">Mohlo by vás zajímat</p>
            <h2>Další <em>služby</em></h2>
        </div>
        <a class="link" href="<?= e(url('sluzby')) ?>"><span>Všechny služby</span><?= icon('arrow', 18) ?></a>
    </div>
    <div class="cards cards--more">
        <?php foreach ($others as $k => $o): ?>
            <a class="card reveal" href="<?= e(url('sluzby/' . $k)) ?>">
                <div class="card__media"><img src="<?= e(img($o['hero'])) ?>" alt="<?= e($o['title']) ?>" loading="lazy"></div>
                <div class="card__body">
                    <div><h3><?= e($o['title']) ?></h3><p><?= e($o['short']) ?></p></div>
                    <span class="card__arrow"><?= icon('arrow', 20) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
</div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
