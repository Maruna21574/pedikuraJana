<?php
$page = [
    'title' => 'Galerie',
    'desc'  => 'Fotogalerie salonu JANA – Přístrojová pedikúra v Litvínově: paty a chodidla před a po, nehty, zarůstající nehty, pedikúra s gel lakem, videa z ošetření.',
    'nav'   => 'galerie',
    'path'  => 'galerie',
];
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/gallery.php';

page_head('Galerie', t('gallery.title'), t('gallery.lead'));

$used = array_unique(array_column($gallery_cases, 'cat'));
$shots = static function (array $files, string $title, string $tag): void {
    foreach ($files as $f): ?>
        <a class="case__shot" href="<?= e(img($f)) ?>">
            <img src="<?= e(thumb($f)) ?>" alt="<?= e($title . ($tag ? ' – ' . mb_strtolower($tag) : '')) ?>" loading="lazy">
            <?php if ($tag): ?><span class="case__tag case__tag--<?= $tag === 'Po' ? 'po' : 'pred' ?>"><?= e($tag) ?></span><?php endif; ?>
        </a>
    <?php endforeach;
};
?>

<section class="block">
    <div class="wrap">
        <div class="tabs reveal" role="tablist" aria-label="Kategorie galerie">
            <button type="button" class="tabs__btn is-active" data-filter="vse">Vše</button>
            <?php foreach ($gallery_cats as $slug => $label): if (!in_array($slug, $used, true)) continue; ?>
                <button type="button" class="tabs__btn" data-filter="<?= e($slug) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="cases">
            <?php foreach ($gallery_cases as $c):
                $pair = $c['before'] && $c['after']; ?>
                <article class="case<?= $pair ? '' : ' case--plain' ?>" data-cat="<?= e($c['cat']) ?>">
                    <header class="case__head">
                        <small><?= e($gallery_cats[$c['cat']] ?? '') ?></small>
                        <h2><?= e($c['title']) ?></h2>
                    </header>
                    <div data-gallery>
                        <?php if ($c['before'] || $c['after']): ?>
                            <div class="case__pair<?= $pair ? '' : ' case__pair--one' ?>">
                                <?php if ($c['before']): ?><div class="case__col"><?php $shots($c['before'], $c['title'], 'Před'); ?></div><?php endif; ?>
                                <?php if ($c['after']): ?><div class="case__col"><?php $shots($c['after'], $c['title'], 'Po'); ?></div><?php endif; ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($c['photos']): ?>
                            <div class="case__photos"><?php $shots($c['photos'], $c['title'], ''); ?></div>
                        <?php endif; ?>
                    </div>
                    <?php if ($c['videos']): ?>
                        <div class="case__videos">
                            <?php foreach ($c['videos'] as $v) echo video($v['src'], $v['title'], $v['poster'] ?? ''); ?>
                        </div>
                    <?php endif; ?>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
