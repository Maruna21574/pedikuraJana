<?php
$page = [
    'title' => 'Galerie',
    'desc'  => 'Fotogalerie salonu JANA – Přístrojová pedikúra v Litvínově: salon, pedikúra a gel lak, paty, kuří oka, nehty, zarůstající nehty, přípravky a videa.',
    'nav'   => 'galerie',
    'path'  => 'galerie',
];
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/gallery.php';

page_head('Galerie', 'Naše *galerie*', 'Fotografie ze salonu a z ošetření podle témat. Kliknutím na fotku ji zvětšíte.');

$total = 0;
$sets  = [];
foreach ($gallery_cats as $slug => [$label, $folders]) {
    $items = gallery_items($folders);
    $sets[$slug] = [$label, $items];
    $total += count($items);
}
?>

<section class="block">
    <div class="wrap">
        <div class="tabs reveal" role="tablist" aria-label="Kategorie galerie">
            <button type="button" class="tabs__btn is-active" data-filter="vse">Vše</button>
            <?php foreach ($sets as $slug => [$label, $items]): if (!$items) continue; ?>
                <button type="button" class="tabs__btn" data-filter="<?= e($slug) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
            <button type="button" class="tabs__btn" data-filter="videa">Videa</button>
        </div>

        <div class="masonry" data-gallery>
            <?php foreach ($sets as $slug => [$label, $items]): foreach ($items as $it): ?>
                <a class="masonry__item" data-cat="<?= e($slug) ?>" href="<?= e(img($it['src'])) ?>">
                    <img src="<?= e(img($it['thumb'])) ?>" alt="<?= e($label) ?>" loading="lazy">
                    <?php if ($it['tag']): ?><span class="masonry__tag masonry__tag--<?= $it['tag'] === 'Po' ? 'po' : 'pred' ?>"><?= e($it['tag']) ?></span><?php endif; ?>
                    <span class="masonry__cap"><?= e($label) ?></span>
                </a>
            <?php endforeach; endforeach; ?>
        </div>

        <div class="videos videos--gal" data-videos>
            <?php foreach ($gallery_videos as [$file, $cap]): ?>
                <div data-cat="videa"><?= video($file, $cap) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
