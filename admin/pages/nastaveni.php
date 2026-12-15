<?php
defined('ASSET_VER') || exit;
$set = array_replace(SETTINGS_DEFAULTS, (array) content('settings', []));
$labels = [
    'phone' => 'Telefon', 'email' => 'E-mail na webu', 'address_1' => 'Ulice a číslo', 'address_2' => 'PSČ a město',
    'facebook' => 'Odkaz na Facebook', 'instagram' => 'Odkaz na Instagram', 'google_reviews' => 'Odkaz na napsání recenze na Googlu',
    'operator' => 'Provozovatelka (jméno)', 'company_id' => 'IČO', 'map_lat' => 'Mapa: zeměpisná šířka', 'map_lng' => 'Mapa: zeměpisná délka',
];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('akce', 20) === 'heslo') {
        $acc = admin_account();
        if (!password_verify((string) ($_POST['stare'] ?? ''), $acc['hash'])) throw new RuntimeException('Současné heslo není správně.');
        $new = (string) ($_POST['nove'] ?? '');
        if (mb_strlen($new) < 10) throw new RuntimeException('Nové heslo musí mít alespoň 10 znaků.');
        if ($new !== (string) ($_POST['znovu'] ?? '')) throw new RuntimeException('Nová hesla se neshodují.');
        $acc['hash'] = password_hash($new, PASSWORD_DEFAULT);
        json_write('admin.json', $acc);
        admin_sign_in();
        go('p=nastaveni', 'Heslo je změněné.');
    }
    $out = [];
    foreach ($labels as $k => $_) $out[$k] = post($k, 400);
    if (!filter_var($out['email'], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('E-mail nemá správný tvar.');
    foreach (['facebook', 'instagram', 'google_reviews'] as $k) if ($out[$k] !== '' && !preg_match('#^https://#i', $out[$k])) throw new RuntimeException($labels[$k] . ' musí začínat https://');
    foreach (['phone', 'address_1', 'address_2'] as $k) if ($out[$k] === '') throw new RuntimeException($labels[$k] . ' nemůže být prázdné.');
    content_save('settings', $out);
    go('p=nastaveni', 'Kontaktní údaje jsou uložené.');
}
?>
<form method="post" class="card">
    <?= csrf() ?>
    <h2>Kontaktní údaje</h2>
    <div class="grid2">
        <?php foreach ($labels as $k => $label): ?>
            <div class="f"><label><?= e($label) ?></label><input name="<?= $k ?>" value="<?= e($set[$k]) ?>"></div>
        <?php endforeach; ?>
    </div>
    <button class="b b--main">Uložit kontakty</button>
</form>
<form method="post" class="card">
    <?= csrf() ?><input type="hidden" name="akce" value="heslo">
    <h2>Změna hesla do adminu</h2>
    <div class="f"><label>Současné heslo</label><input type="password" name="stare" autocomplete="current-password" required></div>
    <div class="grid2">
        <div class="f"><label>Nové heslo</label><input type="password" name="nove" autocomplete="new-password" minlength="10" required></div>
        <div class="f"><label>Nové heslo znovu</label><input type="password" name="znovu" autocomplete="new-password" minlength="10" required></div>
    </div>
    <button class="b b--main">Změnit heslo</button>
</form>
