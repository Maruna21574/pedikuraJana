<?php
defined('ASSET_VER') || exit;
$vs = voucher_settings();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $akce = post('akce', 20);
    if ($akce === 'nastaveni') {
        $amounts = array_values(array_unique(array_filter(array_map('intval', preg_split('/[^0-9]+/', post('amounts', 200))), static fn ($n) => $n >= 100 && $n <= 50000)));
        if (!$amounts) throw new RuntimeException('Zadejte alespoň jednu hodnotu poukazu.');
        sort($amounts);
        content_save('vouchers', [
            'amounts'      => $amounts,
            'default'      => in_array(950, $amounts, true) ? 950 : $amounts[0],
            'auto_send'    => !empty($_POST['auto_send']),
            'valid_months' => min(60, max(1, (int) post('months', 2))),
            'payment'      => post('payment', 1000),
        ]);
        go('p=poukazy', 'Nastavení poukazů je uložené.');
    }
    if ($akce === 'novy') {
        $amount = (int) post('amount', 6);
        $email  = post('email', 160);
        if ($amount < 100) throw new RuntimeException('Zadejte hodnotu poukazu.');
        if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('E-mail nemá správný tvar.');
        $theme = post('theme', 10);
        $v = voucher_create([
            'status' => 'zaplaceno', 'amount' => $amount, 'recipient' => post('to', 40), 'sender' => post('from', 40), 'message' => post('msg', 120),
            'theme' => isset(VOUCHER_THEMES[$theme]) ? $theme : 'dark', 'buyer_name' => post('jmeno', 120), 'buyer_email' => $email,
        ]);
        $sent = $email !== '' && voucher_send($v);
        go('p=poukazy', 'Poukaz ' . $v['code'] . ' je vystavený' . ($sent ? ' a odeslaný na e-mail.' : '. Otevřít a vytisknout ho můžete v seznamu.'));
    }
    $v = voucher_get((int) post('id', 10));
    if (!$v) go('p=poukazy', 'Poukaz nebyl nalezen.', false);
    if ($akce === 'stav') {
        $new = post('stav', 20);
        if (!isset(VOUCHER_STATUS[$new])) go('p=poukazy');
        db()->prepare('UPDATE vouchers SET status = ? WHERE id = ?')->execute([$new, $v['id']]);
        $msg = 'Poukaz ' . $v['code'] . ': ' . VOUCHER_STATUS[$new] . '.';
        if ($new === 'zaplaceno' && $v['status'] === 'nezaplaceno' && !$vs['auto_send'] && voucher_send(voucher_get((int) $v['id']))) $msg .= ' Poukaz odešel kupujícímu na e-mail.';
        go('p=poukazy', $msg);
    }
    if ($akce === 'poslat') {
        $ok = voucher_send($v);
        go('p=poukazy', $ok ? 'Poukaz byl odeslán na ' . $v['buyer_email'] . '.' : 'E-mail se nepodařilo odeslat. Zkontrolujte nastavení e-mailů.', $ok);
    }
    go('p=poukazy');
}

$search = mb_substr(trim((string) ($_GET['q'] ?? '')), 0, 60);
$q = db()->prepare("SELECT * FROM vouchers WHERE ? = '' OR code LIKE ? OR buyer_name LIKE ? OR recipient LIKE ? OR buyer_email LIKE ? ORDER BY id DESC LIMIT 300");
$like = '%' . $search . '%';
$q->execute([$search, $like, $like, $like, $like]);
$list = $q->fetchAll();
$btn = static function (array $v, string $akce, string $label, string $stav = '', string $cls = '', string $confirm = ''): string {
    return '<form method="post">' . csrf() . '<input type="hidden" name="akce" value="' . $akce . '"><input type="hidden" name="id" value="' . (int) $v['id'] . '"><input type="hidden" name="stav" value="' . $stav . '"><button class="b b--sm ' . $cls . '"' . ($confirm ? ' data-confirm="' . e($confirm) . '"' : '') . '>' . e($label) . '</button></form>';
};
?>
<form class="card" method="get">
    <input type="hidden" name="p" value="poukazy">
    <div class="f"><label>Najít poukaz (kód, jméno, e-mail)</label><input name="q" value="<?= e($search) ?>" placeholder="JANA-…"></div>
    <div class="acts"><button class="b b--main b--sm">Hledat</button><?php if ($search !== ''): ?><a class="b b--sm" href="?p=poukazy">Zobrazit všechny</a><?php endif; ?></div>
</form>

<?php if (!$list): ?><div class="card"><p class="muted">Žádné poukazy.</p></div><?php endif; ?>
<?php foreach ($list as $v): ?>
    <div class="bk<?= ['nezaplaceno' => ' bk--ceka', 'uplatneno' => ' bk--hotovo', 'zruseno' => ' bk--zruseno'][$v['status']] ?? '' ?>">
        <div class="bk__time"><b><?= (int) $v['amount'] ?></b><small>Kč</small></div>
        <div class="bk__body">
            <strong class="code"><?= e($v['code']) ?></strong><span class="pill"><?= e(VOUCHER_STATUS[$v['status']]) ?></span>
            <p><?= e(implode(' · ', array_filter([$v['buyer_name'], $v['buyer_email'], $v['buyer_phone']]))) ?></p>
            <p class="muted"><?= $v['recipient'] !== '' ? 'Pro: ' . e($v['recipient']) . ' · ' : '' ?>vystaven <?= date('j. n. Y', strtotime($v['created_at'])) ?> · platí do <?= date('j. n. Y', strtotime($v['valid_until'])) ?><?= $v['valid_until'] < date('Y-m-d') ? ' (propadlý)' : '' ?></p>
            <div class="acts">
                <?php
                if ($v['status'] === 'nezaplaceno') echo $btn($v, 'stav', 'Zaplaceno', 'zaplaceno', 'b--ok');
                if (in_array($v['status'], ['nezaplaceno', 'zaplaceno'], true)) echo $btn($v, 'stav', 'Uplatněn', 'uplatneno', '', 'Označit poukaz jako uplatněný?');
                if ($v['status'] !== 'zruseno' && ($v['status'] !== 'nezaplaceno' || $vs['auto_send'])) {
                    echo '<a class="b b--sm" target="_blank" rel="noopener" href="' . e(url('poukaz?t=' . $v['token'])) . '">Otevřít / tisk</a>';
                    if ($v['buyer_email'] !== '') echo $btn($v, 'poslat', 'Poslat znovu');
                }
                if ($v['status'] !== 'zruseno') echo $btn($v, 'stav', 'Zrušit', 'zruseno', 'b--bad', 'Zrušit poukaz? Odkaz na něj přestane fungovat.');
                else echo $btn($v, 'stav', 'Obnovit', 'nezaplaceno');
                ?>
            </div>
        </div>
    </div>
<?php endforeach; ?>

<details class="card">
    <summary><strong>Vystavit poukaz ručně</strong> (když ho někdo koupí v salonu nebo po telefonu)</summary>
    <form method="post" style="margin-top:1rem">
        <?= csrf() ?><input type="hidden" name="akce" value="novy">
        <div class="grid2">
            <div class="f"><label>Hodnota (Kč)</label><input type="number" name="amount" min="100" value="<?= (int) $vs['default'] ?>" required></div>
            <div class="f"><label>Vzhled</label><select name="theme"><?php foreach (VOUCHER_THEMES as $k => $label): ?><option value="<?= $k ?>"><?= e($label) ?></option><?php endforeach; ?></select></div>
            <div class="f"><label>Pro koho</label><input name="to" maxlength="40"></div>
            <div class="f"><label>Od koho</label><input name="from" maxlength="40"></div>
        </div>
        <div class="f"><label>Věnování</label><textarea name="msg" maxlength="120" rows="2"></textarea></div>
        <div class="grid2">
            <div class="f"><label>Jméno kupujícího</label><input name="jmeno"></div>
            <div class="f"><label>E-mail (nepovinný, poukaz se na něj pošle)</label><input type="email" name="email"></div>
        </div>
        <button class="b b--main">Vystavit poukaz</button>
    </form>
</details>

<details class="card">
    <summary><strong>Nastavení poukazů</strong></summary>
    <form method="post" style="margin-top:1rem">
        <?= csrf() ?><input type="hidden" name="akce" value="nastaveni">
        <div class="f"><label>Nabízené hodnoty v Kč</label><input name="amounts" value="<?= e(implode(', ', $vs['amounts'])) ?>"><small>Oddělte čárkou. Možnost „Jiná“ je na webu vždy.</small></div>
        <div class="f"><label>Platnost poukazu (měsíců)</label><input type="number" name="months" min="1" max="60" value="<?= (int) $vs['valid_months'] ?>"></div>
        <label class="ck"><input type="checkbox" name="auto_send" value="1"<?= $vs['auto_send'] ? ' checked' : '' ?>><span>Poslat poukaz kupujícímu hned po objednání. Když vypnete, odejde až ve chvíli, kdy kliknete na „Zaplaceno“.</span></label>
        <div class="f"><label>Informace k platbě (zobrazí se u objednávky a v e-mailu)</label><textarea name="payment" placeholder="např. Částku prosím pošlete na účet 123456789/0800, do zprávy napište kód poukazu."><?= e($vs['payment']) ?></textarea></div>
        <button class="b b--main">Uložit nastavení</button>
    </form>
</details>
