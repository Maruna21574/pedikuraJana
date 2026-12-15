<?php
$page = [
    'title' => 'Proměny před a po',
    'desc'  => 'Fotografie před a po ošetření: popraskané paty, zrohovatělá pokožka, kuří oka, problematické a zarůstající nehty. Skutečné výsledky z Litvínova.',
    'nav'   => 'promeny',
    'path'  => 'promeny',
];
require __DIR__ . '/inc/header.php';
require __DIR__ . '/inc/gallery.php';

page_head('Proměny', t('results.title'), t('results.lead'));

$cats = ['vse' => 'Vše'] + array_intersect_key($gallery_cats, array_flip(array_column($transformations, 'cat')));
?>

<section class="block">
    <div class="wrap">
        <div class="tabs reveal" role="tablist" aria-label="Filtr proměn">
            <?php foreach ($cats as $k => $label): ?>
                <button type="button" class="tabs__btn<?= $k === 'vse' ? ' is-active' : '' ?>" data-filter="<?= e($k) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="plates" data-filter-grid>
            <?php foreach ($transformations as $i => $t): ?>
                <div class="reveal" data-cat="<?= e($t['cat']) ?>"><?= compare($t['before'], $t['after'], $t['title'], $i + 1) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="btn-row reveal" style="justify-content:center;margin:0">
            <a class="btn btn--solid" href="<?= e(url('galerie')) ?>"><span>Celá galerie a videa</span><?= icon('arrow', 18) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
