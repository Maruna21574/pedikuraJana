<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/data.php';

session_start();

$slots = [
    'kdykoli'    => 'Kdykoli, je mi to jedno',
    'dopoledne'  => 'Dopoledne',
    'odpoledne'  => 'Odpoledne',
    'vecer'      => 'Spíše večer',
];

$errors = [];
$old = [
    'sluzba' => preg_replace('/[^a-z0-9-]/', '', strtolower($_GET['sluzba'] ?? '')),
    'datum'  => '', 'cas' => 'kdykoli', 'jmeno' => '', 'telefon' => '', 'email' => '', 'poznamka' => '', 'souhlas' => '',
];

if (empty($_SESSION['rez_token'])) {
    $_SESSION['rez_token'] = bin2hex(random_bytes(16));
}
$_SESSION['rez_start'] = $_SESSION['rez_start'] ?? time();

/** Očistí vstup od značek a nadbytečných mezer. */
function clean(string $v, int $max): string
{
    $v = trim(strip_tags($v));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v);
    return mb_substr($v, 0, $max);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $k => $_) {
        $old[$k] = clean((string) ($_POST[$k] ?? ''), $k === 'poznamka' ? 1000 : 120);
    }
    $old['sluzba'] = preg_replace('/[^a-z0-9-]/', '', strtolower($old['sluzba']));

    if (!hash_equals($_SESSION['rez_token'], (string) ($_POST['token'] ?? ''))) {
        $errors['obecna'] = 'Platnost formuláře vypršela. Zkuste to prosím znovu.';
    }
    if (!empty($_POST['web'])) {                       // honeypot
        $errors['obecna'] = 'Odeslání se nezdařilo.';
    }
    if (time() - ($_SESSION['rez_start'] ?? 0) < 3) {  // příliš rychlé odeslání = robot
        $errors['obecna'] = 'Odeslání se nezdařilo, zkuste to prosím znovu.';
    }
    if (time() - ($_SESSION['rez_last'] ?? 0) < 30) {
        $errors['obecna'] = 'Rezervaci jste právě odeslali. Počkejte prosím chvíli.';
    }

    if ($old['jmeno'] === '' || mb_strlen($old['jmeno']) < 2) $errors['jmeno'] = 'Napište prosím své jméno.';
    if (!preg_match('/^\+?[0-9 ()\/-]{9,20}$/', $old['telefon'])) $errors['telefon'] = 'Zadejte prosím platné telefonní číslo.';
    if ($old['email'] !== '' && !filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'E-mail nemá správný tvar.';
    if ($old['sluzba'] !== 'nevim' && !isset($services[$old['sluzba']])) $errors['sluzba'] = 'Vyberte prosím službu.';
    if (!isset($slots[$old['cas']])) $old['cas'] = 'kdykoli';

    $d = DateTime::createFromFormat('Y-m-d', $old['datum']);
    if (!$d || $d->format('Y-m-d') !== $old['datum']) {
        $errors['datum'] = 'Vyberte prosím preferovaný den.';
    } elseif ($old['datum'] < date('Y-m-d') || $old['datum'] > date('Y-m-d', strtotime('+1 year'))) {
        $errors['datum'] = 'Zvolený den není možný.';
    }
    if ($old['souhlas'] !== '1') $errors['souhlas'] = 'Pro odeslání je nutný souhlas se zpracováním údajů.';

    if (!$errors) {
        $service = $old['sluzba'] === 'nevim' ? 'Nevím, poradím se' : $services[$old['sluzba']]['title'];
        $when    = $d->format('j. n. Y');
        $body = "Nová rezervace z webu\n\n"
              . "Jméno: {$old['jmeno']}\nTelefon: {$old['telefon']}\nE-mail: " . ($old['email'] ?: '-') . "\n"
              . "Služba: {$service}\nPreferovaný den: {$when}\nPreferovaný čas: {$slots[$old['cas']]}\n"
              . "Poznámka: " . ($old['poznamka'] ?: '-') . "\n\n"
              . "Odesláno: " . date('j. n. Y H:i') . "\n";

        $ok = false;
        if (RESERVATION_EMAIL !== '') {
            $host = preg_replace('/^www\./', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
            $headers = [
                'From: Web ' . SITE_SHORT . ' <no-reply@' . $host . '>',
                'MIME-Version: 1.0',
                'Content-Type: text/plain; charset=UTF-8',
            ];
            if ($old['email'] !== '') $headers[] = 'Reply-To: ' . str_replace(["\r", "\n"], '', $old['email']);
            $subject = '=?UTF-8?B?' . base64_encode('Nová rezervace: ' . $old['jmeno'] . ' – ' . $when) . '?=';
            $ok = @mail(RESERVATION_EMAIL, $subject, $body, implode("\r\n", $headers));
        }
        // Záloha do souboru (nebo jediné úložiště, pokud není nastaven e-mail)
        $dir = __DIR__ . '/data';
        if (!is_dir($dir)) {
            @mkdir($dir, 0755, true);
            @file_put_contents($dir . '/.htaccess', "Require all denied\n");
        }
        $saved = @file_put_contents($dir . '/rezervace.log', str_repeat('=', 40) . "\n" . $body . "\n", FILE_APPEND | LOCK_EX) !== false;

        if ($ok || $saved) {
            $_SESSION['rez_last'] = time();
            $_SESSION['rez_ok']   = $old['jmeno'];
            unset($_SESSION['rez_start']);
            header('Location: ' . url('rezervace') . '?odeslano=1');
            exit;
        }
        $errors['obecna'] = 'Rezervaci se nepodařilo odeslat. Zavolejte prosím na ' . PHONE . '.';
    }
}

$sentName = null;
if (isset($_GET['odeslano']) && !empty($_SESSION['rez_ok'])) {
    $sentName = $_SESSION['rez_ok'];
    unset($_SESSION['rez_ok']);
}

$page = [
    'title' => 'Rezervace termínu',
    'desc'  => 'Rezervujte si termín přístrojové pedikúry v Litvínově online. Vyberte službu, den a čas, ozvu se vám s potvrzením.',
    'nav'   => 'rezervace',
    'path'  => 'rezervace',
    'nocta' => true,
];
require __DIR__ . '/inc/header.php';

page_head('Rezervace', 'Rezervace *termínu*', 'Vyberte službu a preferovaný den. Termín vám potvrdím telefonicky nebo zprávou.');

/** Pole formuláře s chybou. */
$err = static fn (string $k): string => isset($errors[$k]) ? '<span class="field__err" role="alert">' . e($errors[$k]) . '</span>' : '';
$has = static fn (string $k): string => isset($errors[$k]) ? ' has-error' : '';
?>

<section class="block">
    <div class="wrap booking">
        <aside class="booking__info reveal">
            <p class="booking__kicker">Jak to probíhá</p>
            <ol>
                <li><strong>Vyplníte formulář</strong><span>Vyberete službu a den, který vám vyhovuje.</span></li>
                <li><strong>Ozvu se vám</strong><span>Termín potvrdím telefonicky nebo zprávou.</span></li>
                <li><strong>Přijdete v klidu</strong><span>Každému ošetření věnuji dostatek času.</span></li>
            </ol>
            <div class="booking__contact">
                <a class="booking__row" href="tel:<?= e(PHONE_LINK) ?>">
                    <span class="kt__ico"><?= icon('phone', 24) ?></span>
                    <span><small>Raději rovnou zavoláte?</small><strong><?= e(PHONE) ?></strong></span>
                </a>
                <div class="booking__row">
                    <span class="kt__ico"><?= icon('pin', 24) ?></span>
                    <address><?= e(ADDRESS_1) ?>, <?= e(ADDRESS_2) ?></address>
                </div>
            </div>
        </aside>

        <div class="booking__form reveal">
            <?php if ($sentName): ?>
                <div class="notice-ok" role="status">
                    <span class="notice-ok__icon"><?= icon('shield', 34) ?></span>
                    <h2>Děkuji, <?= e($sentName) ?>!</h2>
                    <p>Vaše rezervace byla odeslána. Ozvu se vám co nejdříve s potvrzením termínu.</p>
                    <a class="btn btn--solid" href="<?= e(url('')) ?>"><span>Zpět na úvod</span></a>
                </div>
            <?php else: ?>
                <form method="post" action="<?= e(url('rezervace')) ?>" novalidate>
                    <?php if (!empty($errors['obecna'])): ?><p class="form-alert" role="alert"><?= e($errors['obecna']) ?></p><?php endif; ?>

                    <input type="hidden" name="token" value="<?= e($_SESSION['rez_token']) ?>">
                    <div class="hp" aria-hidden="true"><label>Web <input type="text" name="web" tabindex="-1" autocomplete="off"></label></div>

                    <div class="field<?= $has('sluzba') ?>">
                        <label for="sluzba">Služba</label>
                        <select id="sluzba" name="sluzba" required>
                            <option value="">Vyberte službu…</option>
                            <?php foreach ($services as $slug => $s): ?>
                                <option value="<?= e($slug) ?>"<?= $old['sluzba'] === $slug ? ' selected' : '' ?>><?= e($s['title']) ?></option>
                            <?php endforeach; ?>
                            <option value="nevim"<?= $old['sluzba'] === 'nevim' ? ' selected' : '' ?>>Nevím, poradím se</option>
                        </select>
                        <?= $err('sluzba') ?>
                    </div>

                    <div class="field-row">
                        <div class="field<?= $has('datum') ?>">
                            <label for="datum">Preferovaný den</label>
                            <input id="datum" type="date" name="datum" min="<?= date('Y-m-d') ?>" max="<?= date('Y-m-d', strtotime('+1 year')) ?>" value="<?= e($old['datum']) ?>" required>
                            <?= $err('datum') ?>
                        </div>
                        <div class="field">
                            <label for="cas">Preferovaný čas</label>
                            <select id="cas" name="cas">
                                <?php foreach ($slots as $k => $label): ?>
                                    <option value="<?= e($k) ?>"<?= $old['cas'] === $k ? ' selected' : '' ?>><?= e($label) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="field<?= $has('jmeno') ?>">
                        <label for="jmeno">Jméno a příjmení</label>
                        <input id="jmeno" type="text" name="jmeno" autocomplete="name" value="<?= e($old['jmeno']) ?>" required>
                        <?= $err('jmeno') ?>
                    </div>

                    <div class="field-row">
                        <div class="field<?= $has('telefon') ?>">
                            <label for="telefon">Telefon</label>
                            <input id="telefon" type="tel" name="telefon" autocomplete="tel" placeholder="+420 …" value="<?= e($old['telefon']) ?>" required>
                            <?= $err('telefon') ?>
                        </div>
                        <div class="field<?= $has('email') ?>">
                            <label for="email">E-mail <small>(nepovinné)</small></label>
                            <input id="email" type="email" name="email" autocomplete="email" value="<?= e($old['email']) ?>">
                            <?= $err('email') ?>
                        </div>
                    </div>

                    <div class="field">
                        <label for="poznamka">Poznámka <small>(nepovinné)</small></label>
                        <textarea id="poznamka" name="poznamka" rows="4" placeholder="Např. zarůstající nehet, citlivá pokožka, jiný vhodný čas…"><?= e($old['poznamka']) ?></textarea>
                    </div>

                    <div class="field field--check<?= $has('souhlas') ?>">
                        <label class="check">
                            <input type="checkbox" name="souhlas" value="1"<?= $old['souhlas'] === '1' ? ' checked' : '' ?> required>
                            <span>Souhlasím se <a href="<?= e(url('ochrana-osobnich-udaju')) ?>" target="_blank">zpracováním osobních údajů</a> za účelem vyřízení rezervace.</span>
                        </label>
                        <?= $err('souhlas') ?>
                    </div>

                    <button class="btn btn--solid btn--block" type="submit"><span>Odeslat rezervaci</span><?= icon('arrow', 18) ?></button>
                    <p class="form-note">Rezervace je nezávazná poptávka termínu. Potvrdím ji vám osobně.</p>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
