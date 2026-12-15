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
$plural = static fn (int $n, string $one, string $few, string $many): string
    => $n . ' ' . ($n === 1 ? $one : ($n < 5 ? $few : $many));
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
                // všechny fotky případu v pořadí pro prohlížeč fotek: [soubor, štítek]
                $all = [];
                foreach (['before' => 'Před', 'after' => 'Po', 'photos' => ''] as $k => $tag) {
                    foreach ($c[$k] as $f) $all[] = [$f, $tag];
                }
                $pair  = $c['before'] && $c['after'];
                $cover = $pair ? [0, count($c['before'])] : array_keys(array_slice($all, 0, 2));
                $vids  = $c['videos'];
                if (!$all && !$vids) continue; ?>
                <article class="case" data-cat="<?= e($c['cat']) ?>">
                    <?php if ($all): ?>
                        <div class="case__media<?= count($cover) < 2 ? ' case__media--one' : '' ?>" data-gallery>
                            <?php foreach ($all as $i => [$f, $tag]): $shown = in_array($i, $cover, true); ?>
                                <a class="case__shot<?= $shown ? '' : ' case__shot--more' ?>" href="<?= e(img($f)) ?>">
                                    <img src="<?= e(thumb($f)) ?>" alt="<?= e($c['title'] . ($tag ? ' – ' . mb_strtolower($tag) : '')) ?>" loading="lazy">
                                    <?php if ($tag && $shown): ?><span class="case__tag case__tag--<?= $tag === 'Po' ? 'po' : 'pred' ?>"><?= e($tag) ?></span><?php endif; ?>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php else: ?>
                        <div class="case__media<?= count($vids) < 2 ? ' case__media--one' : '' ?>">
                            <?php foreach (array_slice($vids, 0, 2) as $v): ?>
                                <button type="button" class="case__shot case__shot--video" data-play="<?= e(asset('video/' . $v['src'])) ?>" aria-label="Přehrát video: <?= e($v['title']) ?>">
                                    <?php if (!empty($v['poster'])): ?><img src="<?= e(img($v['poster'])) ?>" alt="" loading="lazy"><?php endif; ?>
                                    <i aria-hidden="true"></i>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    <footer class="case__foot">
                        <div>
                            <small><?= e($gallery_cats[$c['cat']] ?? '') ?></small>
                            <h2><?= e($c['title']) ?></h2>
                        </div>
                        <div class="case__acts">
                            <?php if (count($all) > count($cover)): ?>
                                <button type="button" class="case__btn" data-open-photos><?= e($plural(count($all), 'fotka', 'fotky', 'fotek')) ?></button>
                            <?php endif; ?>
                            <?php if ($all) foreach ($vids as $n => $v): ?>
                                <button type="button" class="case__btn case__btn--play" data-play="<?= e(asset('video/' . $v['src'])) ?>"><i aria-hidden="true"></i>Video<?= count($vids) > 1 ? ' ' . ($n + 1) : '' ?></button>
                            <?php endforeach; ?>
                        </div>
                    </footer>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<dialog class="vmodal" data-vmodal aria-label="Přehrávání videa">
    <button type="button" class="vmodal__close" aria-label="Zavřít">×</button>
    <video controls playsinline></video>
</dialog>

<?php require __DIR__ . '/inc/footer.php'; ?>
