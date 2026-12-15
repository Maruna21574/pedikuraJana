<?php
defined('ASSET_VER') || exit;
global $services;
$slug = preg_replace('/[^a-z0-9-]/', '', (string) ($_GET['slug'] ?? ''));
$isNew = isset($_GET['nova']);
if ($slug !== '' && !isset($services[$slug])) go('p=sluzby', 'Služba nebyla nalezena.', false);

$pairs = static function (string $text): array {
    $out = [];
    foreach (explode("\n", $text) as $line) {
        if (trim($line) === '') continue;
        [$a, $b] = array_pad(array_map('trim', explode('|', $line, 2)), 2, '');
        $out[] = [$a, $b];
    }
    return $out;
};
$unpairs = static fn (array $rows): string => implode("\n", array_map(static fn ($r) => $r[0] . ' | ' . $r[1], $rows));
$strip = static function (array $all): array {
    foreach ($all as &$s) unset($s['variants'], $s['price']);
    return $all;
};

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akce = post('akce', 20);
    if ($akce === 'poradi') {
        $keys = array_keys($services);
        $i = array_search(post('slug', 100), $keys, true);
        $j = $i === false ? false : $i + (post('smer', 5) === 'up' ? -1 : 1);
        if ($i !== false && isset($keys[$j])) {
            [$keys[$i], $keys[$j]] = [$keys[$j], $keys[$i]];
            $sorted = [];
            foreach ($keys as $k) $sorted[$k] = $services[$k];
            content_save('services', $strip($sorted));
        }
        go('p=sluzby');
    }
    if ($akce === 'smazat' && $slug !== '') {
        if (count($services) < 2) throw new RuntimeException('Poslední službu smazat nelze.');
        $all = $services;
        unset($all[$slug]);
        content_save('services', $strip($all));
        go('p=sluzby', 'Služba byla smazána.');
    }
    if ($akce === 'ulozit') {
        $title = post('title', 150);
        if ($title === '') throw new RuntimeException('Vyplňte název služby.');
        $s = $slug !== '' ? $services[$slug] : ['hero' => 'priestory/priestor.jpg', 'gallery' => [], 'video' => null, 'video2' => null, 'certs' => [], 'icon' => 'foot'];
        $key = $slug;
        if ($key === '') {
            $key = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', strtr(mb_strtolower($title), [
                'á' => 'a', 'č' => 'c', 'ď' => 'd', 'é' => 'e', 'ě' => 'e', 'í' => 'i', 'ň' => 'n', 'ó' => 'o', 'ř' => 'r', 'š' => 's', 'ť' => 't', 'ú' => 'u', 'ů' => 'u', 'ý' => 'y', 'ž' => 'z', 'ľ' => 'l', 'ä' => 'a', 'ô' => 'o',
            ])), '-')) ?: 'sluzba';
            for ($base = $key, $n = 2; isset($services[$key]); $n++) $key = "$base-$n";
        }
        $s['title']  = $title;
        $s['short']  = post('short', 300);
        $s['lead']   = post('lead', 1000);
        $s['text']   = array_values(array_filter(array_map('trim', preg_split('/\n\s*\n/', post('text', 20000)))));
        $s['steps']  = $pairs(post('steps', 10000));
        $s['faq']    = $pairs(post('faq', 20000));
        $s['custom'] = true;
        foreach (uploaded('hero') as $f) $s['hero'] = save_photo($f);
        $s['gallery'] = photos_value('gallery', $s['gallery'] ?? []);
        $s['certs']   = photos_value('certs', $s['certs'] ?? []);
        foreach (['video', 'video2'] as $vk) if (!empty($_POST['del_' . $vk])) $s[$vk] = null;
        foreach (uploaded('new_video') as $f) {
            $entry = [save_video($f), post('new_video_title', 150) ?: $title, save_poster((string) ($_POST['poster'] ?? ''))];
            if (empty($s['video'])) $s['video'] = $entry;
            elseif (empty($s['video2'])) $s['video2'] = $entry;
            else throw new RuntimeException('Služba může mít nejvýš dvě videa. Nejdřív jedno odeberte.');
        }
        $all = $services;
        $all[$key] = $s;
        content_save('services', $strip($all));
        go('p=sluzby&slug=' . $key, 'Služba je uložená.');
    }
}

if ($slug !== '' || $isNew):
    $s = $slug !== '' ? $services[$slug] : ['title' => '', 'short' => '', 'lead' => '', 'text' => [], 'steps' => [], 'faq' => [], 'hero' => '', 'gallery' => [], 'certs' => [], 'video' => null, 'video2' => null];
    ?>
    <form method="post" enctype="multipart/form-data">
        <?= csrf() ?><input type="hidden" name="akce" value="ulozit">
        <div class="card">
            <h2><?= $slug !== '' ? e($s['title']) : 'Nová služba' ?></h2>
            <div class="f"><label>Název služby</label><input name="title" value="<?= e($s['title']) ?>" required></div>
            <div class="f"><label>Krátký popis (na kartě služby)</label><input name="short" value="<?= e($s['short']) ?>"></div>
            <div class="f"><label>Úvodní text</label><textarea name="lead"><?= e($s['lead']) ?></textarea></div>
            <div class="f"><label>Hlavní text</label><textarea name="text" rows="8"><?= e(implode("\n\n", $s['text'])) ?></textarea><small>Prázdný řádek = nový odstavec.</small></div>
            <?= photo_field('hero', 'Hlavní fotka', $s['hero'] ?? '') ?>
            <p class="muted">Ceny u služby se berou z <a href="?p=cenik">Ceníku</a> (položky, které mají u sebe „Patří ke službě“).</p>
        </div>
        <div class="card">
            <h2>Postup ošetření</h2>
            <div class="f"><label>Jeden krok na řádek: Nadpis | text</label><textarea name="steps" rows="6"><?= e($unpairs($s['steps'] ?? [])) ?></textarea></div>
        </div>
        <div class="card">
            <h2>Časté dotazy</h2>
            <div class="f"><label>Jeden dotaz na řádek: Otázka | odpověď</label><textarea name="faq" rows="8"><?= e($unpairs($s['faq'] ?? [])) ?></textarea></div>
        </div>
        <div class="card">
            <h2>Fotky a videa</h2>
            <?= photos_field('gallery', 'Fotky u služby', $s['gallery'] ?? []) ?>
            <?= photos_field('certs', 'Certifikáty u služby', $s['certs'] ?? []) ?>
            <?php foreach (['video', 'video2'] as $vk): if (empty($s[$vk])) continue; ?>
                <label class="ck"><input type="checkbox" name="del_<?= $vk ?>" value="1"><span>Odebrat video: <?= e($s[$vk][1]) ?></span></label>
            <?php endforeach; ?>
            <div class="f"><label>Přidat video (MP4)</label><input type="file" name="new_video" accept="video/mp4,video/quicktime" data-video-file><input type="hidden" name="poster" data-video-poster></div>
            <div class="f"><label>Popisek nového videa</label><input name="new_video_title"></div>
        </div>
        <div class="save"><button class="b b--main">Uložit službu</button><a class="b" href="?p=sluzby">Zpět</a></div>
    </form>
    <?php if ($slug !== ''): ?>
        <form method="post"><?= csrf() ?><input type="hidden" name="akce" value="smazat"><button class="b b--bad b--sm" data-confirm="Opravdu smazat celou službu i s její stránkou na webu?">Smazat službu</button></form>
    <?php endif;
else: ?>
    <div class="acts" style="margin-bottom:1rem"><a class="b b--main" href="?p=sluzby&amp;nova=1">+ Přidat službu</a></div>
    <div class="rows">
        <?php foreach ($services as $k => $s): ?>
            <div class="row">
                <img src="<?= e(thumb($s['hero'])) ?>" alt="">
                <div class="row__txt"><strong><?= e($s['title']) ?></strong><small><?= e($s['price']) ?></small></div>
                <div class="acts">
                    <a class="b b--sm" href="?p=sluzby&amp;slug=<?= e($k) ?>">Upravit</a>
                    <?php foreach (['up' => '↑', 'down' => '↓'] as $dir => $arrow): ?>
                        <form method="post"><?= csrf() ?><input type="hidden" name="akce" value="poradi"><input type="hidden" name="slug" value="<?= e($k) ?>"><input type="hidden" name="smer" value="<?= $dir ?>"><button class="b b--sm" aria-label="<?= $dir === 'up' ? 'Posunout nahoru' : 'Posunout dolů' ?>"><?= $arrow ?></button></form>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
