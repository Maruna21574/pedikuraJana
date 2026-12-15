<?php
defined('ASSET_VER') || exit;
$c = sms_settings();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (post('akce', 20) === 'test') {
        [$ok, $err] = sms_send(post('cislo', 40), 'Pedikura JANA: zkusebni SMS z webu.');
        go('p=sms', $ok ? 'Zkušební SMS byla odeslána.' : 'SMS se nepodařilo odeslat: ' . $err, $ok);
    }
    $texts = [];
    foreach (SMS_TEMPLATES as $k => [, $def]) {
        $v = post('t_' . $k, 400);
        if ($v !== '' && $v !== $def) $texts[$k] = $v;
    }
    private_save(['sms' => [
        'enabled' => !empty($_POST['enabled']), 'client_id' => post('client_id', 200),
        'secret' => ($_POST['secret'] ?? '') !== '' ? (string) $_POST['secret'] : $c['secret'],
        'sender' => post('sender', 20), 'texts' => $texts,
    ]]);
    go('p=sms', 'Nastavení SMS je uložené.');
}
?>
<form method="post">
    <?= csrf() ?>
    <div class="card">
        <h2>TopSMS</h2>
        <p class="muted">SMS jsou připravené, ale vypnuté. Až budete mít účet na topsms.cz, vložte sem přístupové údaje k API, pošlete si zkušební SMS a pak je zapněte. SMS jsou placené.</p>
        <label class="ck"><input type="checkbox" name="enabled" value="1"<?= $c['enabled'] ? ' checked' : '' ?>><span>Posílat klientkám SMS (potvrzení, přesun a zrušení termínu)</span></label>
        <div class="grid2">
            <div class="f"><label>Client ID</label><input name="client_id" value="<?= e($c['client_id']) ?>" autocomplete="off"></div>
            <div class="f"><label>Secret</label><input type="password" name="secret" autocomplete="new-password" placeholder="<?= $c['secret'] !== '' ? 'uložené, vyplňte jen při změně' : '' ?>"></div>
            <div class="f"><label>Odesílatel (nepovinné)</label><input name="sender" value="<?= e($c['sender']) ?>"></div>
        </div>
    </div>
    <div class="card">
        <h2>Texty SMS</h2>
        <p class="muted">Značky: {datum}, {cas}, {telefon}. Bez diakritiky se do jedné SMS vejde 160 znaků, s diakritikou jen 70.</p>
        <?php foreach (SMS_TEMPLATES as $k => [$name, $def]): ?>
            <div class="f"><label><?= e($name) ?></label><textarea name="t_<?= $k ?>" rows="2"><?= e(($c['texts'][$k] ?? '') ?: $def) ?></textarea></div>
        <?php endforeach; ?>
    </div>
    <div class="save"><button class="b b--main">Uložit</button></div>
</form>
<form method="post" class="card">
    <?= csrf() ?><input type="hidden" name="akce" value="test">
    <h2>Zkušební SMS</h2>
    <div class="f"><label>Telefonní číslo</label><input type="tel" name="cislo" placeholder="+420 …" required></div>
    <button class="b">Poslat zkušební SMS</button>
</form>
