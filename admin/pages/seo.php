<?php
defined('ASSET_VER') || exit;
$defs = seo_defaults();
$path = (string) ($_GET['s'] ?? '__list');
if ($path === '-') $path = '';
$editing = isset($defs[$path]) && isset($_GET['s']);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $editing) {
    $all = (array) content('seo', []);
    $own = $all[$path] ?? [];
    foreach (['title' => 200, 'desc' => 400, 'keywords' => 500] as $k => $max) $own[$k] = post($k, $max);
    foreach (uploaded('image') as $f) $own['image'] = save_photo($f);
    if (!empty($_POST['reset_image'])) unset($own['image']);
    $own = array_filter($own, static fn ($v) => $v !== '');
    if ($own) $all[$path] = $own; else unset($all[$path]);
    content_save('seo', $all);
    go('p=seo', 'SEO stránky je uložené.');
}
if ($editing):
    $d = $defs[$path]; $own = content('seo', [])[$path] ?? [];
    ?>
    <form method="post" enctype="multipart/form-data">
        <?= csrf() ?>
        <div class="card">
            <h2><?= e($d[0]) ?></h2>
            <p class="muted">Prázdné pole = použije se přednastavený text (vidíte ho šedě).</p>
            <div class="f"><label>Titulek v Googlu</label><input name="title" value="<?= e($own['title'] ?? '') ?>" placeholder="<?= e($d[1] ?: SITE_NAME . ' | Litvínov') ?>"></div>
            <div class="f"><label>Popis v Googlu (ideálně do 160 znaků)</label><textarea name="desc" placeholder="<?= e($d[2]) ?>"><?= e($own['desc'] ?? '') ?></textarea></div>
            <div class="f"><label>Klíčová slova (oddělená čárkou)</label><textarea name="keywords" placeholder="<?= e($d[3]) ?>"><?= e($own['keywords'] ?? '') ?></textarea></div>
            <?= photo_field('image', 'Obrázek při sdílení na Facebooku, Messengeru, WhatsAppu', $own['image'] ?? $d[4]) ?>
            <?php if (isset($own['image'])): ?><label class="ck"><input type="checkbox" name="reset_image" value="1"><span>Vrátit původní obrázek</span></label><?php endif; ?>
        </div>
        <div class="save"><button class="b b--main">Uložit</button><a class="b" href="?p=seo">Zpět</a></div>
    </form>
<?php else: ?>
    <p class="muted">Každá stránka webu má vlastní titulek, popis, klíčová slova a obrázek pro sdílení. Mapa stránek pro Google: <a href="<?= e(url('sitemap.xml')) ?>" target="_blank" rel="noopener">sitemap.xml</a></p>
    <div class="rows">
        <?php foreach ($defs as $k => $d): ?>
            <div class="row">
                <img src="<?= e(thumb((content('seo', [])[$k]['image'] ?? $d[4]))) ?>" alt="">
                <div class="row__txt"><strong><?= e($d[0]) ?></strong><small>/<?= e($k) ?></small></div>
                <div class="acts"><a class="b b--sm" href="?p=seo&amp;s=<?= e(urlencode($k === '' ? '-' : $k)) ?>">Upravit</a></div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
