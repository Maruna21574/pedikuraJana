<?php
defined('ASSET_VER') || exit;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $out = [];
    foreach ((array) ($_POST['r'] ?? []) as $row) {
        if (!is_array($row) || !empty($row['smazat'])) continue;
        $name = mb_substr(trim((string) ($row['name'] ?? '')), 0, 100);
        $text = mb_substr(trim((string) ($row['text'] ?? '')), 0, 2000);
        if ($name === '' || $text === '') continue;
        $out[] = ['name' => $name, 'when' => mb_substr(trim((string) ($row['when'] ?? '')), 0, 60), 'stars' => min(5, max(1, (int) ($row['stars'] ?? 5))), 'text' => $text];
    }
    content_save('reviews', $out);
    go('p=recenze', 'Recenze jsou uložené.');
}
$list = array_values((array) content('reviews', []));
$list[] = ['name' => '', 'when' => '', 'stars' => 5, 'text' => ''];
?>
<form method="post">
    <?= csrf() ?>
    <p class="muted">Opište sem recenze, které máte na Googlu. Dokud tu žádná není, sekce s recenzemi se na úvodní stránce nezobrazuje.</p>
    <?php foreach ($list as $i => $r): $new = $r['name'] === ''; ?>
        <div class="card">
            <h3><?= $new ? 'Přidat recenzi' : e($r['name']) ?></h3>
            <div class="grid2">
                <div class="f"><label>Jméno</label><input name="r[<?= $i ?>][name]" value="<?= e($r['name']) ?>"></div>
                <div class="f"><label>Kdy (např. „před měsícem“)</label><input name="r[<?= $i ?>][when]" value="<?= e($r['when']) ?>"></div>
            </div>
            <div class="f"><label>Hvězdičky</label><select name="r[<?= $i ?>][stars]"><?php for ($s = 5; $s >= 1; $s--): ?><option<?= (int) $r['stars'] === $s ? ' selected' : '' ?>><?= $s ?></option><?php endfor; ?></select></div>
            <div class="f"><label>Text recenze</label><textarea name="r[<?= $i ?>][text]"><?= e($r['text']) ?></textarea></div>
            <?php if (!$new): ?><label class="ck"><input type="checkbox" name="r[<?= $i ?>][smazat]" value="1"><span>Smazat (po uložení)</span></label><?php endif; ?>
        </div>
    <?php endforeach; ?>
    <div class="save"><button class="b b--main">Uložit recenze</button></div>
</form>
