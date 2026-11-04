<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/data.php';

session_start();

if (!function_exists('clean')) {
    /** Očistí vstup od značek a nadbytečných mezer. */
    function clean(string $v, int $max): string
    {
        $v = trim(strip_tags($v));
        $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v);
        return mb_substr($v, 0, $max);
    }
}

$errors = [];
$old = ['jmeno' => '', 'kontakt' => '', 'zprava' => '', 'souhlas' => ''];

if (empty($_SESSION['kon_token'])) {
    $_SESSION['kon_token'] = bin2hex(random_bytes(16));
}
$_SESSION['kon_start'] = $_SESSION['kon_start'] ?? time();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = clean((string) ($_POST[$k] ?? ''), $k === 'zprava' ? 2000 : 120);
    }

    if (!hash_equals($_SESSION['kon_token'], (string) ($_POST['token'] ?? ''))) {
        $errors['obecna'] = 'Platnost formuláře vypršela. Zkuste to prosím znovu.';
    }
    if (!empty($_POST['web']) || time() - ($_SESSION['kon_start'] ?? 0) < 3) {
        $errors['obecna'] = 'Odeslání se nezdařilo, zkuste to prosím znovu.';
    }
    if (time() - ($_SESSION['kon_last'] ?? 0) < 30) {
        $errors['obecna'] = 'Zpráva byla právě odeslána. Počkejte prosím chvíli.';
    }

    if (mb_strlen($old['jmeno']) < 2) $errors['jmeno'] = 'Napište prosím své jméno.';
    $isMail  = filter_var($old['kontakt'], FILTER_VALIDATE_EMAIL);
    $isPhone = preg_match('/^\+?[0-9 ()\/-]{9,20}$/', $old['kontakt']);
    if (!$isMail && !$isPhone) $errors['kontakt'] = 'Zadejte prosím platný e-mail nebo telefon.';
    if (mb_strlen($old['zprava']) < 5) $errors['zprava'] = 'Napište prosím svou zprávu.';
    if ($old['souhlas'] !== '1') $errors['souhlas'] = 'Pro odeslání je nutný souhlas se zpracováním údajů.';

    if (!$errors) {
        $body = "Nová zpráva z kontaktního formuláře\n\n"
              . "Jméno: {$old['jmeno']}\nKontakt: {$old['kontakt']}\n\nZpráva:\n{$old['zprava']}\n\n"
              . "Odesláno: " . date('j. n. Y H:i') . "\n";

        $ok = false;
        if (RESERVATION_EMAIL !== '') {
            $host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
            $headers = [
                'From: Web ' . SITE_SHORT . ' <no-reply@' . $host . '>',
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
            ];
            if ($isMail) $headers[] = 'Reply-To: ' . str_replace(["\r", "\n"], '', $old['kontakt']);
            $subject = '=?UTF-8?B?' . base64_encode('Nová zpráva z webu: ' . $old['jmeno']) . '?=';
            $ok = @mail(RESERVATION_EMAIL, $subject, $body, implode("\r\n", $headers));
        }
        $dir = __DIR__ . '/data';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
            @file_put_contents($dir . '/.htaccess', "Require all denied\n");
        }
        $saved = @file_put_contents($dir . '/zpravy.log', str_repeat('=', 40) . "\n" . $body . "\n", FILE_APPEND | LOCK_EX) !== false;

        if ($ok || $saved) {
            $_SESSION['kon_last'] = time();
            $_SESSION['kon_ok']   = $old['jmeno'];
            unset($_SESSION['kon_start']);
            header('Location: ' . url('kontakt') . '?odeslano=1#formular');
            exit;
        }
        $errors['obecna'] = 'Zprávu se nepodařilo odeslat. Zavolejte prosím na ' . PHONE . '.';
    }
}

$sentName = null;
if (isset($_GET['odeslano']) && !empty($_SESSION['kon_ok'])) {
    $sentName = $_SESSION['kon_ok'];
    unset($_SESSION['kon_ok']);
}

$page = [
    'title' => 'Kontakt a objednání',
    'desc'  => 'Objednejte se na přístrojovou pedikúru v Litvínově: telefon +420 736 247 851, Náměstí Míru 336, Litvínov. Kontaktní formulář a rezervace online.',
    'nav'   => 'kontakt',
    'path'  => 'kontakt',
    'nocta' => true,
];
require __DIR__ . '/inc/header.php';

page_head('Kontakt', 'Pojďme se domluvit', 'Objednat se můžete online, telefonicky, zprávou přes formulář nebo na sociálních sítích.');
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
                        <input type="hidden" name="token" value="<?= e($_SESSION['kon_token']) ?>">
                        <div class="hp" aria-hidden="true"><label>Web <input type="text" name="web" tabindex="-1" autocomplete="off"></label></div>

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
                <p>Vyberte službu a preferovaný den, termín vám potvrdím telefonicky nebo zprávou.</p>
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
