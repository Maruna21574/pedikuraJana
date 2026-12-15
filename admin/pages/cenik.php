<?php
defined('ASSET_VER') || exit;
global $price_items, $price_items_default, $services;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $out = [];
    foreach ((array) ($_POST['it'] ?? []) as $row) {
        if (!is_array($row) || !empty($row['smazat'])) continue;
        $name = mb_substr(trim((string) ($row['name'] ?? '')), 0, 200);
        if ($name === '') continue;
        $id = preg_replace('/[^a-z0-9-]/', '', (string) ($row['id'] ?? '')) ?: 'p-' . bin2hex(random_bytes(4));
        $service = (string) ($row['service'] ?? '');
        $out[] = [
            'sort'    => (int) ($row['sort'] ?? 999),
            'id'      => $id,
            'group'   => ($row['group'] ?? '') === 'special' ? 'special' : 'main',
            'name'    => $name,
            'note'    => mb_substr(trim((string) ($row['note'] ?? '')), 0, 300),
            'price'   => min(1000000, max(0, (int) ($row['price'] ?? 0))),
            'from'    => !empty($row['from']),
            'minutes' => min(720, max(5, (int) ($row['minutes'] ?? 30))),
            'service' => isset($services[$service]) ? $service : '',
            'list'    => !empty($row['list']),
            'book'    => !empty($row['book']),
        ];
    }
    usort($out, static fn ($a, $b) => $a['sort'] <=> $b['sort']);
    foreach ($out as &$o) unset($o['sort']);
    unset($o);
    if (!$out) throw new RuntimeException('Ceník nemůže být úplně prázdný.');
    content_save('prices', $out);
    go('p=cenik', 'Ceník je uložený. Změna je hned na webu i v rezervaci.');
}

$render = static function (string $i, array $it, int $sort) use ($services): void { ?>
    <details class="item<?= $i === 'new' ? ' item--new' : '' ?>">
        <summary>
            <?php if ($i === 'new'): ?><span class="item__name">+ Přidat novou položku</span>
            <?php else: ?>
                <span class="item__name"><?= e($it['name']) ?><?php if (!$it['list']): ?><i>není v ceníku</i><?php endif; ?><?php if (!$it['book']): ?><i>není v rezervaci</i><?php endif; ?></span>
                <span class="item__min"><?= (int) $it['minutes'] ?> min</span>
                <span class="item__price"><?= e($it['price'] ? ($it['from'] ? 'od ' : '') . czk((int) $it['price']) : 'dle domluvy') ?></span>
                <span class="item__edit">Upravit</span>
            <?php endif; ?>
        </summary>
        <div class="item__body">
        <input type="hidden" name="it[<?= $i ?>][id]" value="<?= e($it['id']) ?>">
        <div class="price-row">
            <div class="f name"><label>Název</label><input name="it[<?= $i ?>][name]" value="<?= e($it['name']) ?>"></div>
            <div class="f"><label>Cena (Kč)</label><input type="number" name="it[<?= $i ?>][price]" min="0" value="<?= (int) $it['price'] ?>"></div>
            <div class="f"><label>Minut</label><input type="number" name="it[<?= $i ?>][minutes]" min="5" max="720" value="<?= (int) $it['minutes'] ?>"></div>
            <div class="f wide"><label>Popisek</label><input name="it[<?= $i ?>][note]" value="<?= e($it['note']) ?>"></div>
            <div class="price-opts">
                <label class="ck"><input type="checkbox" name="it[<?= $i ?>][list]" value="1"<?= $it['list'] ? ' checked' : '' ?>><span>V ceníku</span></label>
                <label class="ck"><input type="checkbox" name="it[<?= $i ?>][book]" value="1"<?= $it['book'] ? ' checked' : '' ?>><span>V rezervaci</span></label>
                <label class="ck"><input type="checkbox" name="it[<?= $i ?>][from]" value="1"<?= $it['from'] ? ' checked' : '' ?>><span>Cena „od“</span></label>
            </div>
        </div>
        <details class="more"><summary>Zařazení, pořadí, smazání</summary>
            <div class="grid2">
                <div class="f"><label>Část ceníku</label><select name="it[<?= $i ?>][group]">
                    <option value="main"<?= $it['group'] === 'main' ? ' selected' : '' ?>>Hlavní služby</option>
                    <option value="special"<?= $it['group'] === 'special' ? ' selected' : '' ?>>Specializovaná ošetření</option>
                </select></div>
                <div class="f"><label>Patří ke službě</label><select name="it[<?= $i ?>][service]">
                    <option value="">—</option>
                    <?php foreach ($services as $slug => $s): ?><option value="<?= e($slug) ?>"<?= $it['service'] === $slug ? ' selected' : '' ?>><?= e($s['title']) ?></option><?php endforeach; ?>
                </select></div>
                <div class="f"><label>Pořadí (menší číslo = výš)</label><input type="number" name="it[<?= $i ?>][sort]" value="<?= $sort ?>"></div>
            </div>
            <label class="ck"><input type="checkbox" name="it[<?= $i ?>][smazat]" value="1"><span>Smazat tuto položku (po uložení)</span></label>
        </details>
        </div>
    </details>
<?php };
?>
<form method="post">
    <?= csrf() ?>
    <p class="note">Klikněte na položku, přepište co potřebujete a dole dejte <b>Uložit ceník</b>. Cena 0 = „dle domluvy“. „Minut“ je čas, který služba zabere v kalendáři.</p>
    <?php foreach (array_values($price_items) as $n => $it) $render((string) $n, $it, ($n + 1) * 10); ?>
    <?php $render('new', ['id' => '', 'group' => 'main', 'name' => '', 'note' => '', 'price' => 0, 'from' => false, 'minutes' => 30, 'service' => '', 'list' => true, 'book' => true], (count($price_items) + 1) * 10); ?>
    <div class="save"><button class="b b--main">Uložit ceník</button></div>
</form>
