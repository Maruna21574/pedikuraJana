<?php
defined('ASSET_VER') || exit;
global $gallery_cases, $gallery_cats;
$cases = array_values($gallery_cases);
$id = isset($_GET['id']) ? (int) $_GET['id'] : null;
$isNew = isset($_GET['nova']);
if ($id !== null && !isset($cases[$id])) go('p=galerie', 'Položka nebyla nalezena.', false);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akce = post('akce', 20);
    if ($akce === 'poradi') {
        $i = (int) post('i', 5);
        $j = $i + (post('smer', 5) === 'up' ? -1 : 1);
        if (isset($cases[$i], $cases[$j])) {
            [$cases[$i], $cases[$j]] = [$cases[$j], $cases[$i]];
            content_save('gallery', $cases);
        }
        go('p=galerie');
    }
    if ($akce === 'smazat' && $id !== null) {
        array_splice($cases, $id, 1);
        content_save('gallery', $cases);
        go('p=galerie', 'Smazáno.');
    }
    if ($akce === 'ulozit') {
        $title = post('title', 150);
        if ($title === '') throw new RuntimeException('Vyplňte název.');
        $c = $id !== null ? $cases[$id] : ['before' => [], 'after' => [], 'photos' => [], 'videos' => []];
        $cat = post('cat', 30);
        $c['title']  = $title;
        $c['cat']    = isset($gallery_cats[$cat]) ? $cat : 'paty';
        $c['slider'] = !empty($_POST['slider']);
        foreach (['before', 'after', 'photos'] as $k) $c[$k] = photos_value($k, $c[$k]);
        $del = (array) ($_POST['del_video'] ?? []);
        $c['videos'] = array_values(array_filter($c['videos'], static fn ($v) => !in_array($v['src'], $del, true)));
        foreach (uploaded('new_video') as $f) {
            $c['videos'][] = ['src' => save_video($f), 'poster' => save_poster((string) ($_POST['poster'] ?? '')), 'title' => post('new_video_title', 150) ?: $title];
        }
        if (!$c['before'] && !$c['after'] && !$c['photos'] && !$c['videos']) throw new RuntimeException('Přidejte alespoň jednu fotku nebo video.');
        if ($id !== null) $cases[$id] = $c; else array_unshift($cases, $c);
        content_save('gallery', $cases);
        go('p=galerie', 'Uloženo. Fotky jsou v galerii na webu.');
    }
}

if ($id !== null || $isNew):
    $c = $id !== null ? $cases[$id] : ['title' => '', 'cat' => 'paty', 'slider' => true, 'before' => [], 'after' => [], 'photos' => [], 'videos' => []];
    ?>
    <form method="post" enctype="multipart/form-data">
        <?= csrf() ?><input type="hidden" name="akce" value="ulozit">
        <div class="card">
            <h2><?= $id !== null ? e($c['title']) : 'Nové fotky do galerie' ?></h2>
            <div class="f"><label>Název (např. „Popraskaná pata“)</label><input name="title" value="<?= e($c['title']) ?>" required></div>
            <div class="f"><label>Kategorie</label><select name="cat">
                <?php foreach ($gallery_cats as $k => $label): ?><option value="<?= e($k) ?>"<?= $c['cat'] === $k ? ' selected' : '' ?>><?= e($label) ?></option><?php endforeach; ?>
            </select></div>
        </div>
        <div class="card">
            <h2>Fotky, které patří k sobě</h2>
            <?= photos_field('before', 'PŘED ošetřením', $c['before']) ?>
            <?= photos_field('after', 'PO ošetření', $c['after']) ?>
            <label class="ck"><input type="checkbox" name="slider" value="1"<?= $c['slider'] ? ' checked' : '' ?>><span>Ukázat i na stránce Proměny jako posuvník (první fotka před + první fotka po, ideálně stejná noha ze stejného úhlu)</span></label>
        </div>
        <div class="card">
            <h2>Ostatní fotky</h2>
            <?= photos_field('photos', 'Fotky bez „před a po“ (salon, přípravky, koláže…)', $c['photos']) ?>
        </div>
        <div class="card">
            <h2>Videa</h2>
            <?php foreach ($c['videos'] as $v): ?>
                <label class="ck"><input type="checkbox" name="del_video[]" value="<?= e($v['src']) ?>"><span>Odebrat video: <?= e($v['title']) ?></span></label>
            <?php endforeach; ?>
            <div class="f"><label>Přidat video (MP4)</label><input type="file" name="new_video" accept="video/mp4,video/quicktime" data-video-file><input type="hidden" name="poster" data-video-poster>
                <small>Maximální velikost určuje hosting (<?= e((string) ini_get('upload_max_filesize')) ?>).</small></div>
            <div class="f"><label>Popisek nového videa</label><input name="new_video_title"></div>
        </div>
        <div class="save"><button class="b b--main">Uložit</button><a class="b" href="?p=galerie">Zpět</a></div>
    </form>
    <?php if ($id !== null): ?>
        <form method="post"><?= csrf() ?><input type="hidden" name="akce" value="smazat"><button class="b b--bad b--sm" data-confirm="Opravdu smazat tuto položku z galerie?">Smazat z galerie</button></form>
    <?php endif;
else: ?>
    <div class="acts" style="margin-bottom:1rem"><a class="b b--main" href="?p=galerie&amp;nova=1">+ Přidat fotky nebo video</a></div>
    <p class="muted">Jedna položka = jedno ošetření: fotky před, fotky po a případně video se na webu zobrazí pohromadě.</p>
    <div class="rows">
        <?php foreach ($cases as $i => $c): $first = $c['after'][0] ?? $c['before'][0] ?? $c['photos'][0] ?? ($c['videos'][0]['poster'] ?? ''); ?>
            <div class="row">
                <?php if ($first): ?><img src="<?= e(thumb($first)) ?>" alt=""><?php endif; ?>
                <div class="row__txt"><strong><?= e($c['title']) ?></strong><small><?= e($gallery_cats[$c['cat']] ?? '') ?> · před: <?= count($c['before']) ?>, po: <?= count($c['after']) ?>, ostatní: <?= count($c['photos']) ?>, videa: <?= count($c['videos']) ?></small></div>
                <div class="acts">
                    <a class="b b--sm" href="?p=galerie&amp;id=<?= $i ?>">Upravit</a>
                    <?php foreach (['up' => '↑', 'down' => '↓'] as $dir => $arrow): ?>
                        <form method="post"><?= csrf() ?><input type="hidden" name="akce" value="poradi"><input type="hidden" name="i" value="<?= $i ?>"><input type="hidden" name="smer" value="<?= $dir ?>"><button class="b b--sm" aria-label="<?= $dir === 'up' ? 'Posunout nahoru' : 'Posunout dolů' ?>"><?= $arrow ?></button></form>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
