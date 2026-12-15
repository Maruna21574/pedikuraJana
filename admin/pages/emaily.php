<?php
defined('ASSET_VER') || exit;
$cfg = mail_settings();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akce = post('akce', 20);
    if ($akce === 'schranka') {
        $new = [
            'notify_to' => post('notify_to', 160), 'from' => post('from', 160), 'host' => post('host', 160),
            'port' => (int) post('port', 5), 'user' => post('user', 160),
            'pass' => ($_POST['pass'] ?? '') !== '' ? (string) $_POST['pass'] : $cfg['pass'],
        ];
        foreach (['notify_to', 'from'] as $k) if (!filter_var($new[$k], FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Zkontrolujte e-mailové adresy.');
        private_save(['mail' => $new]);
        go('p=emaily', 'Nastavení e-mailů je uložené. Teď si pošlete zkušební e-mail.');
    }
    if ($akce === 'test') {
        $ok = send_mail($cfg['notify_to'], 'Zkušební e-mail z webu', "Když čtete tento e-mail, odesílání z webu funguje.", ['Odesláno' => date('j. n. Y H:i')]);
        go('p=emaily', $ok ? 'Zkušební e-mail odešel na ' . $cfg['notify_to'] . '.' : 'E-mail se nepodařilo odeslat: ' . ($GLOBALS['mail_error'] ?? 'server odeslání odmítl'), $ok);
    }
    if ($akce === 'sablony') {
        $out = [];
        foreach (MAIL_TEMPLATES as $id => [, , $subj, $body]) {
            $s = post($id . '_s', 300); $b = post($id . '_b', 5000);
            $row = [];
            if ($s !== '' && $s !== $subj) $row['subject'] = $s;
            if ($b !== '' && $b !== $body) $row['body'] = $b;
            if ($row) $out[$id] = $row;
        }
        content_save('mails', $out);
        go('p=emaily', 'Texty e-mailů jsou uložené.');
    }
}
?>
<form method="post" class="card">
    <?= csrf() ?><input type="hidden" name="akce" value="schranka">
    <h2>E-mailová schránka</h2>
    <p class="muted">Údaje ke schránce najdete u poskytovatele e-mailu (např. Websupport). Port 465 = SSL, 587 = STARTTLS. Když necháte server prázdný, web zkusí poslat e-mail přes hosting.</p>
    <div class="grid2">
        <div class="f"><label>Kam mají chodit rezervace a zprávy</label><input type="email" name="notify_to" value="<?= e($cfg['notify_to']) ?>" required></div>
        <div class="f"><label>Z jaké adresy web píše klientkám</label><input type="email" name="from" value="<?= e($cfg['from']) ?>" required></div>
        <div class="f"><label>SMTP server</label><input name="host" value="<?= e($cfg['host']) ?>" placeholder="např. smtp.websupport.cz" autocapitalize="none"></div>
        <div class="f"><label>Port</label><input type="number" name="port" value="<?= (int) $cfg['port'] ?>"></div>
        <div class="f"><label>Přihlašovací jméno (obvykle celý e-mail)</label><input name="user" value="<?= e($cfg['user']) ?>" autocomplete="off" autocapitalize="none"></div>
        <div class="f"><label>Heslo ke schránce</label><input type="password" name="pass" autocomplete="new-password" placeholder="<?= $cfg['pass'] !== '' ? 'uložené, vyplňte jen při změně' : '' ?>"></div>
    </div>
    <button class="b b--main">Uložit schránku</button>
</form>
<form method="post" class="card">
    <?= csrf() ?><input type="hidden" name="akce" value="test">
    <h2>Vyzkoušet</h2>
    <button class="b">Poslat zkušební e-mail na <?= e($cfg['notify_to']) ?></button>
</form>
<form method="post">
    <?= csrf() ?><input type="hidden" name="akce" value="sablony">
    <div class="card">
        <h2>Texty e-mailů</h2>
        <p class="muted">Logo, tabulka s termínem, tlačítko a patička se doplní samy. V textu můžete použít: {jmeno}, {datum}, {cas}, {telefon}, u poukazů {kod}, {castka}, {platba}.</p>
        <?php foreach (MAIL_TEMPLATES as $id => [$name, $who]): [$s, $b] = mail_template($id); ?>
            <details class="more">
                <summary><strong><?= e($name) ?></strong> (chodí <?= e($who) ?>)</summary>
                <div class="f"><label>Předmět</label><input name="<?= e($id) ?>_s" value="<?= e($s) ?>"></div>
                <div class="f"><label>Text</label><textarea name="<?= e($id) ?>_b" rows="7"><?= e($b) ?></textarea></div>
            </details>
        <?php endforeach; ?>
    </div>
    <div class="save"><button class="b b--main">Uložit texty</button></div>
</form>
