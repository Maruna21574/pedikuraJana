<?php
require_once __DIR__ . '/inc/voucher.php';
require_once __DIR__ . '/inc/antispam.php';

session_boot();
$vs     = voucher_settings();
$errors = [];
$old    = ['amt' => (string) $vs['default'], 'custom' => '', 'to' => '', 'from' => '', 'msg' => '', 'theme' => 'dark', 'jmeno' => '', 'email' => '', 'telefon' => '', 'souhlas' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['amt' => 10, 'custom' => 10, 'to' => 40, 'from' => 40, 'msg' => 120, 'theme' => 10, 'jmeno' => 120, 'email' => 160, 'telefon' => 30, 'souhlas' => 1] as $k => $max) {
        $old[$k] = clean(is_string($_POST[$k] ?? null) ? $_POST[$k] : '', $max);
    }
    if (!isset(VOUCHER_THEMES[$old['theme']])) $old['theme'] = 'dark';
    $amount = $old['amt'] === 'custom' ? (int) $old['custom'] : (int) $old['amt'];

    if ($err = spam_check('poukaz', $old['msg'] . ' ' . $old['to'] . ' ' . $old['from'] . ' ' . $old['jmeno'], 3)) $errors['obecna'] = $err;
    if (($old['amt'] !== 'custom' && !in_array($amount, array_map('intval', $vs['amounts']), true)) || $amount < 100 || $amount > 50000) $errors['amt'] = 'Zvolte prosím hodnotu poukazu od 100 do 50 000 Kč.';
    if (mb_strlen($old['jmeno']) < 2) $errors['jmeno'] = 'Napište prosím své jméno.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Zadejte prosím e-mail, na který poukaz pošlu.';
    if ($old['telefon'] !== '' && !preg_match('/^\+?[0-9 ()\/-]{9,20}$/', $old['telefon'])) $errors['telefon'] = 'Zadejte prosím platné telefonní číslo.';
    if ($old['souhlas'] !== '1') $errors['souhlas'] = 'Pro odeslání je nutný souhlas se zpracováním údajů.';

    if (!$errors) {
        $v = voucher_create([
            'amount' => $amount, 'recipient' => $old['to'], 'sender' => $old['from'], 'message' => $old['msg'], 'theme' => $old['theme'],
            'buyer_name' => $old['jmeno'], 'buyer_email' => $old['email'], 'buyer_phone' => $old['telefon'],
        ]);
        spam_done('poukaz');
        if ($vs['auto_send']) voucher_send($v);
        else send_template('voucher_client_pending', $v['buyer_email'], voucher_vars($v), voucher_rows($v));
        send_template('voucher_admin_new', mail_settings()['notify_to'], voucher_vars($v), voucher_rows($v, true), ['Otevřít v adminu', site_url() . '/admin/?p=poukazy'], $v['buyer_email']);
        header('Location: ' . ($vs['auto_send'] ? voucher_url($v) . '&novy=1' : url('darkove-poukazy') . '?objednano=1'));
        exit;
    }
}
$err = static fn (string $k): string => isset($errors[$k]) ? '<span class="field__err" role="alert">' . e($errors[$k]) . '</span>' : '';
$has = static fn (string $k): string => isset($errors[$k]) ? ' has-error' : '';

$page = [
    'title' => 'Dárkové poukazy',
    'desc'  => 'Darujte chvíli péče a odpočinku. Dárkový poukaz na přístrojovou pedikúru v Litvínově si poskládáte online, přijde e-mailem a můžete ho vytisknout.',
    'nav'   => 'poukazy',
    'path'  => 'darkove-poukazy',
];
require __DIR__ . '/inc/header.php';

page_head('Dárkové poukazy', t('voucher.title'), t('voucher.lead'));
?>

<section class="vc-sec">
    <div class="wrap">
        <?php if (isset($_GET['objednano'])): ?>
            <p class="pk__ok" role="status">Děkuji za objednávku! Na e-mail jsem vám poslala potvrzení. Poukaz přijde hned, jak přijmu platbu.</p>
        <?php endif; ?>
        <div class="vc" data-voucher>
            <div class="vc__stage reveal">
                <div class="vc3d" data-v-stage>
                    <div class="vc3d__card" data-v-card data-theme="dark">
                        <div class="vface vface--front">
                            <img class="vface__logo" src="<?= e(img('logo/logo.jpg')) ?>" alt="" width="120" height="120">
                            <div class="vface__body">
                                <b>Dárkový poukaz</b>
                                <strong data-v-out="amount"><?= e(voucher_money((int) $vs['default'])) ?></strong>
                                <em data-v-out="to">Pro koho: doplníte vedle</em>
                            </div>
                            <small>Přístrojová pedikúra · Litvínov · <?= e(ADDRESS_1) ?></small>
                        </div>
                        <div class="vface vface--back">
                            <small class="vface__kicker">Věnování</small>
                            <p data-v-out="msg">Chvíle péče a odpočinku jen pro vás.</p>
                            <span data-v-out="from"></span>
                            <div class="vface__contact">
                                <span><?= icon('mail', 14) ?><?= e(EMAIL) ?></span>
                                <span><?= icon('phone', 14) ?><?= e(PHONE) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="vc__tools">
                    <button type="button" class="vc__flip" data-v-flip aria-pressed="false">Otočit poukaz</button>
                    <span>Poukaz můžete myší natáčet.</span>
                </div>
            </div>

            <form class="vc__form reveal" data-v-form method="post" action="<?= e(url('darkove-poukazy')) ?>" novalidate>
                <?= spam_fields('poukaz') ?>
                <?php if (!empty($errors['obecna'])): ?><p class="form-alert" role="alert"><?= e($errors['obecna']) ?></p><?php endif; ?>
                <h2 class="sub">Poskládejte si poukaz</h2>
                <p class="vc__intro">Vyberte hodnotu, napište pro koho je a přidejte věnování. Vše se hned ukáže na poukazu.</p>

                <fieldset class="field vc__fs">
                    <legend>Hodnota poukazu</legend>
                    <div class="chips" role="radiogroup" aria-label="Hodnota poukazu">
                        <?php foreach ($vs['amounts'] as $v): ?>
                            <label class="chip"><input type="radio" name="amt" value="<?= (int) $v ?>"<?= $old['amt'] === (string) $v ? ' checked' : '' ?>><span><?= e(voucher_money((int) $v)) ?></span></label>
                        <?php endforeach; ?>
                        <label class="chip"><input type="radio" name="amt" value="custom"<?= $old['amt'] === 'custom' ? ' checked' : '' ?>><span>Jiná</span></label>
                    </div>
                    <div class="vc__custom" data-v-custom hidden>
                        <label for="v-custom">Vlastní částka (Kč)</label>
                        <input id="v-custom" name="custom" type="number" inputmode="numeric" min="100" max="50000" placeholder="např. 1200" value="<?= e($old['custom']) ?>">
                    </div>
                    <?= $err('amt') ?>
                </fieldset>

                <div class="field-row">
                    <div class="field">
                        <label for="v-to">Pro koho</label>
                        <input id="v-to" name="to" value="<?= e($old['to']) ?>" type="text" maxlength="40" placeholder="např. Mamince" autocomplete="off">
                    </div>
                    <div class="field">
                        <label for="v-from">Od koho <small>(volitelné)</small></label>
                        <input id="v-from" name="from" value="<?= e($old['from']) ?>" type="text" maxlength="40" placeholder="např. Petra" autocomplete="off">
                    </div>
                </div>

                <fieldset class="field vc__fs">
                    <legend>Příležitost</legend>
                    <div class="chips" role="radiogroup" aria-label="Příležitost">
                        <label class="chip"><input type="radio" name="occ" value="Vše nejlepší k narozeninám! Dopřejte si chvíli péče." checked><span>Narozeniny</span></label>
                        <label class="chip"><input type="radio" name="occ" value="Veselé Vánoce a chvíle odpočinku pod stromeček."><span>Vánoce</span></label>
                        <label class="chip"><input type="radio" name="occ" value="Děkuji, že jsi."><span>Poděkování</span></label>
                        <label class="chip"><input type="radio" name="occ" value="Jen tak, pro radost a pohodu."><span>Jen tak</span></label>
                        <label class="chip"><input type="radio" name="occ" value=""><span>Vlastní text</span></label>
                    </div>
                </fieldset>

                <div class="field">
                    <label for="v-msg">Věnování <small>(<span data-v-count>0</span>/120)</small></label>
                    <textarea id="v-msg" name="msg" maxlength="120" rows="3" placeholder="Co se má na poukazu objevit?"><?= e($old['msg']) ?></textarea>
                </div>

                <fieldset class="field vc__fs">
                    <legend>Vzhled</legend>
                    <div class="swatches" role="radiogroup" aria-label="Vzhled poukazu">
                        <label class="sw sw--dark"><input type="radio" name="theme" value="dark" checked><span>Tmavý</span></label>
                        <label class="sw sw--sand"><input type="radio" name="theme" value="sand"><span>Písková</span></label>
                        <label class="sw sw--pearl"><input type="radio" name="theme" value="pearl"><span>Perlová</span></label>
                    </div>
                </fieldset>

                <h3 class="vc__sub">Kam poukaz poslat</h3>
                <div class="field<?= $has('jmeno') ?>">
                    <label for="v-jmeno">Vaše jméno</label>
                    <input id="v-jmeno" type="text" name="jmeno" autocomplete="name" value="<?= e($old['jmeno']) ?>" required>
                    <?= $err('jmeno') ?>
                </div>
                <div class="field-row">
                    <div class="field<?= $has('email') ?>">
                        <label for="v-email">Váš e-mail</label>
                        <input id="v-email" type="email" name="email" autocomplete="email" value="<?= e($old['email']) ?>" required>
                        <?= $err('email') ?>
                    </div>
                    <div class="field<?= $has('telefon') ?>">
                        <label for="v-tel">Telefon <small>(volitelné)</small></label>
                        <input id="v-tel" type="tel" name="telefon" autocomplete="tel" value="<?= e($old['telefon']) ?>">
                        <?= $err('telefon') ?>
                    </div>
                </div>
                <div class="field field--check<?= $has('souhlas') ?>">
                    <label class="check">
                        <input type="checkbox" name="souhlas" value="1"<?= $old['souhlas'] === '1' ? ' checked' : '' ?> required>
                        <span>Souhlasím se <a href="<?= e(url('ochrana-osobnich-udaju')) ?>" target="_blank">zpracováním osobních údajů</a> za účelem vyřízení objednávky.</span>
                    </label>
                    <?= $err('souhlas') ?>
                </div>

                <div class="vc__send">
                    <p class="vc__note"><?= e($vs['payment']) ?></p>
                    <div class="btn-row">
                        <button class="btn btn--solid" type="submit"><span>Objednat poukaz</span><?= icon('arrow', 18) ?></button>
                        <a class="link" href="tel:<?= e(PHONE_LINK) ?>"><span><?= e(PHONE) ?></span><?= icon('arrow', 18) ?></a>
                    </div>
                    <p class="vc__status" data-v-status role="status" aria-live="polite"></p>
                </div>
            </form>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="how reveal">
            <div><h3>Poskládejte poukaz</h3><p>Zvolte hodnotu, jméno obdarovaného, věnování a vzhled. Vše uvidíte hned na poukazu.</p></div>
            <div><h3>Objednejte</h3><p><?= $vs['auto_send'] ? 'Poukaz s unikátním kódem vám hned přijde na e-mail.' : 'Jakmile přijmu platbu, poukaz s unikátním kódem vám přijde na e-mail.' ?></p></div>
            <div><h3>Darujte</h3><p>Poukaz si stáhněte jako PDF nebo obrázek, vytiskněte ho nebo ho rovnou přepošlete.</p></div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
