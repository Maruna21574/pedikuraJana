<?php
defined('ASSET_VER') || exit;
$groups = require __DIR__ . '/../../inc/texts.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $g = post('skupina', 40);
    if (!isset($groups[$g])) go('p=texty');
    $own = (array) content('texts', []);
    foreach ($groups[$g][1] as $key => [$label, $type, $default]) {
        $field = str_replace('.', '__', $key);
        if ($type === 'image') {
            foreach (uploaded($field) as $f) $own[$key] = save_photo($f);
            if (!empty($_POST['reset_' . $field])) unset($own[$key]);
            continue;
        }
        $v = post($field, 20000);
        if ($v === '' || $v === $default) unset($own[$key]); else $own[$key] = $v;
    }
    content_save('texts', $own);
    go('p=texty&g=' . $g, 'Uloženo. Změny jsou hned na webu.');
}
$g = (string) ($_GET['g'] ?? 'home');
if (!isset($groups[$g])) $g = 'home';
?>
<div class="tabs">
    <?php foreach ($groups as $k => [$name]): ?><a href="?p=texty&amp;g=<?= e($k) ?>"<?= $k === $g ? ' class="on"' : '' ?>><?= e($name) ?></a><?php endforeach; ?>
</div>
<form method="post" enctype="multipart/form-data">
    <?= csrf() ?><input type="hidden" name="skupina" value="<?= e($g) ?>">
    <div class="card">
        <p class="muted">Slovo mezi hvězdičkami se v nadpisu zobrazí kurzívou, například: Chodidla v dobrých *rukou.* Když pole smažete, vrátí se původní text.</p>
        <?php foreach ($groups[$g][1] as $key => [$label, $type, $default]):
            $field = str_replace('.', '__', $key); $val = t($key);
            if ($type === 'image'):
                echo photo_field($field, $label, $val);
                if ($val !== $default): ?><label class="ck"><input type="checkbox" name="reset_<?= e($field) ?>" value="1"><span>Vrátit původní fotku</span></label><?php endif;
            elseif ($type === 'text'): ?>
                <div class="f"><label><?= e($label) ?></label><input name="<?= e($field) ?>" value="<?= e($val) ?>"></div>
            <?php else: ?>
                <div class="f"><label><?= e($label) ?></label><textarea name="<?= e($field) ?>" rows="<?= min(10, max(3, (int) (mb_strlen($val) / 60) + substr_count($val, "\n") + 1)) ?>"><?= e($val) ?></textarea><?php if ($type === 'list'): ?><small>Každý řádek = jedna odrážka.</small><?php endif; ?></div>
            <?php endif;
        endforeach; ?>
    </div>
    <div class="save"><button class="b b--main">Uložit</button></div>
</form>
