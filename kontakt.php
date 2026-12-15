<?php
require_once __DIR__ . '/inc/data.php';
require_once __DIR__ . '/inc/mail.php';
require_once __DIR__ . '/inc/antispam.php';

session_boot();
$errors = [];
$old = ['jmeno' => '', 'kontakt' => '', 'zprava' => '', 'souhlas' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = clean(is_string($_POST[$k] ?? null) ? $_POST[$k] : '', $k === 'zprava' ? 2000 : 120);
    }

    if ($err = spam_check('kontakt', $old['jmeno'] . ' ' . $old['zprava'])) $errors['obecna'] = $err;
    if (mb_strlen($old['jmeno']) < 2) $errors['jmeno'] = 'Napište prosím své jméno.';
    $isMail  = filter_var($old['kontakt'], FILTER_VALIDATE_EMAIL);
    $isPhone = preg_match('/^\+?[0-9 ()\/-]{9,20}$/', $old['kontakt']);
    if (!$isMail && !$isPhone) $errors['kontakt'] = 'Zadejte prosím platný e-mail nebo telefon.';
    if (mb_strlen($old['zprava']) < 5) $errors['zprava'] = 'Napište prosím svou zprávu.';
    if ($old['souhlas'] !== '1') $errors['souhlas'] = 'Pro odeslání je nutný souhlas se zpracováním údajů.';

    if (!$errors) {
        db()->prepare('INSERT INTO messages (name, contact, body, created_at) VALUES (?,?,?,?)')
            ->execute([$old['jmeno'], $old['kontakt'], $old['zprava'], date('Y-m-d H:i:s')]);
        spam_done('kontakt');
        send_template('contact_admin', mail_settings()['notify_to'], ['jmeno' => $old['jmeno']],
            ['Jméno' => $old['jmeno'], 'Kontakt' => $old['kontakt'], 'Zpráva' => $old['zprava']],
            ['Otevřít v adminu', site_url() . '/admin/?p=zpravy'], $isMail ? $old['kontakt'] : '');
        // Potvrzení pisateli neobsahuje nic z formuláře, aby přes něj nešlo rozesílat vlastní texty cizím lidem.
        if ($isMail) send_template('contact_client', $old['kontakt'], ['jmeno' => '']);
        $_SESSION['kon_ok'] = $old['jmeno'];
        header('Location: ' . url('kontakt') . '?odeslano=1#formular');
        exit;
    }
}

$sentName = null;
if (isset($_GET['odeslano']) && !empty($_SESSION['kon_ok'])) {
    $sentName = $_SESSION['kon_ok'];
    unset($_SESSION['kon_ok']);
}

$page = [
    'title' => 'Kontakt a objednání',
    'desc'  => 'Objednejte se na přístrojovou pedikúru v Litvínově: telefon ' . PHONE . ', ' . ADDRESS_1 . ', Litvínov. Kontaktní formulář a rezervace online.',
    'nav'   => 'kontakt',
    'path'  => 'kontakt',
    'nocta' => true,
];
require __DIR__ . '/inc/header.php';

page_head('Kontakt', t('contact.title'), t('contact.lead'));
$mapSrc = 'https://maps.google.com/maps?q=' . MAP_LAT . ',' . MAP_LNG . '&hl=cs&z=17&output=embed';

$err = static fn (string $k): string => isset($errors[$k]) ? '<span class="field__err" role="alert">' . e($errors[$k]) . '</span>' : '';
$has = static fn (string $k): string => isset($errors[$k]) ? ' has-error' : '';
?>

<section class="kt">
    <div class="wrap">
        <div class="kt__grid">
            <div class="kt__left reveal">
                <dl class="kt__info">
                <div>
                    <dt><span class="kt__ico"><?= icon('phone', 24) ?></span><span class="sr-only">Telefon</span></dt>
                    <dd><a class="kt__phone" href="tel:<?= e(PHONE_LINK) ?>"><?= e(PHONE) ?></a>
                        <span>Rádi se s vámi domluvíme na termínu.</span></dd>
                </div>
                <div>
                    <dt><span class="kt__ico"><?= icon('mail', 24) ?></span><span class="sr-only">E-mail</span></dt>
                    <dd><a class="kt__mail" href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a>
                        <span>Napište kdykoli, ozvu se vám co nejdříve.</span></dd>
                </div>
                <div>
                    <dt><span class="kt__ico"><?= icon('pin', 24) ?></span><span class="sr-only">Salon</span></dt>
                    <dd><address><?= e(ADDRESS_1) ?><br><?= e(ADDRESS_2) ?></address>
                        <span>Do salonu se prosím objednávejte předem.</span>
                        <a class="link" href="https://www.google.com/maps/search/?api=1&query=<?= MAP_LAT ?>,<?= MAP_LNG ?>" target="_blank" rel="noopener"><span>Navigovat</span><?= icon('arrow', 18) ?></a></dd>
                </div>
                </dl>

                <div class="map">
                    <iframe src="<?= e($mapSrc) ?>" title="Mapa – <?= e(ADDRESS_1) ?>, Litvínov" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                </div>
            </div>

            <div class="kt__card reveal" id="formular">
                <div class="kt__cardhead">
                    <span class="kt__ico kt__ico--dark"><?= icon('mail', 24) ?></span>
                    <div>
                        <h2>Napište mi <em>zprávu</em></h2>
                        <p>Máte dotaz k ošetření nebo cenám? Napište mi a ozvu se vám zpět.</p>
                    </div>
                </div>
                <?php if ($sentName): ?>
                    <div class="notice-ok" role="status">
                        <span class="notice-ok__icon"><?= icon('shield', 34) ?></span>
                        <h3>Děkuji, <?= e($sentName) ?>!</h3>
                        <p>Vaše zpráva byla odeslána. Ozvu se vám co nejdříve.</p>
                    </div>
                <?php else: ?>
                    <form method="post" action="<?= e(url('kontakt')) ?>#formular" novalidate>
                        <?php if (!empty($errors['obecna'])): ?><p class="form-alert" role="alert"><?= e($errors['obecna']) ?></p><?php endif; ?>
                        <?= spam_fields('kontakt') ?>

                        <div class="field-row">
                            <div class="field<?= $has('jmeno') ?>">
                                <label for="k-jmeno">Jméno a příjmení</label>
                                <input id="k-jmeno" type="text" name="jmeno" autocomplete="name" value="<?= e($old['jmeno']) ?>" required>
                                <?= $err('jmeno') ?>
                            </div>
                            <div class="field<?= $has('kontakt') ?>">
                                <label for="k-kontakt">E-mail nebo telefon</label>
                                <input id="k-kontakt" type="text" name="kontakt" autocomplete="email" value="<?= e($old['kontakt']) ?>" required>
                                <?= $err('kontakt') ?>
                            </div>
                        </div>

                        <div class="field<?= $has('zprava') ?>">
                            <label for="k-zprava">Zpráva</label>
                            <textarea id="k-zprava" name="zprava" rows="5" required><?= e($old['zprava']) ?></textarea>
                            <?= $err('zprava') ?>
                        </div>

                        <div class="field field--check<?= $has('souhlas') ?>">
                            <label class="check">
                                <input type="checkbox" name="souhlas" value="1"<?= $old['souhlas'] === '1' ? ' checked' : '' ?> required>
                                <span>Souhlasím se <a href="<?= e(url('ochrana-osobnich-udaju')) ?>" target="_blank">zpracováním osobních údajů</a> za účelem vyřízení dotazu.</span>
                            </label>
                            <?= $err('souhlas') ?>
                        </div>

                        <button class="btn btn--solid btn--block" type="submit"><span>Odeslat zprávu</span><?= icon('arrow', 18) ?></button>
                    </form>
                <?php endif; ?>
            </div>
        </div>

        <div class="kt__duo">
            <div class="kt__book reveal">
                <span class="kt__ico kt__ico--light"><?= icon('clock', 24) ?></span>
                <h2>Raději <em>online?</em></h2>
                <p>Vyberte si služby a volný termín, potvrzení vám přijde e-mailem.</p>
                <a class="btn btn--light" href="<?= e(url('rezervace')) ?>"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></a>
            </div>

            <div class="kt__social reveal">
                <h2>Sledujte mě <em>na sítích</em></h2>
                <p>Ukázky ošetření, novinky a volné termíny najdete na Instagramu i Facebooku.</p>
                <ul>
                    <li><a href="<?= e(INSTAGRAM) ?>" target="_blank" rel="noopener">
                        <span class="kt__ico"><?= icon('insta', 22) ?></span>
                        <span class="kt__handle"><small>Instagram</small>@pedikura.jana</span>
                        <?= icon('arrow', 18) ?>
                    </a></li>
                    <li><a href="<?= e(FACEBOOK) ?>" target="_blank" rel="noopener">
                        <span class="kt__ico"><?= icon('fb', 22) ?></span>
                        <span class="kt__handle"><small>Facebook</small>Pedikúra JANA</span>
                        <?= icon('arrow', 18) ?>
                    </a></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
