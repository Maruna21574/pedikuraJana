<?php
require_once __DIR__ . '/inc/booking.php';
require_once __DIR__ . '/inc/antispam.php';
require_once __DIR__ . '/inc/components.php';

// Volné termíny pro kalendář: ?volne=2026-12&min=90
if (isset($_GET['volne'])) {
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    header('X-Robots-Tag: noindex');
    $month   = (string) $_GET['volne'];
    $minutes = min(720, (int) ($_GET['min'] ?? 0));
    $out = [];
    if (preg_match('/^\d{4}-(0[1-9]|1[0-2])$/', $month) && $minutes > 0) {
        $d = new DateTimeImmutable($month . '-01');
        for ($last = $d->modify('last day of this month'); $d <= $last; $d = $d->modify('+1 day')) {
            $slots = free_slots($d->format('Y-m-d'), $minutes);
            if ($slots) $out[$d->format('Y-m-d')] = $slots;
        }
    }
    echo json_encode((object) $out);
    exit;
}

session_boot();
$cfg    = booking_settings();
$items  = bookable_items();
$errors = [];
$old    = ['sluzby' => [], 'den' => '', 'cas' => '', 'jmeno' => '', 'telefon' => '', 'email' => '', 'poznamka' => '', 'souhlas' => ''];

// Předvybraná služba z odkazu na stránce služby (jen když má jedinou položku v ceníku).
$preSlug = is_string($_GET['sluzba'] ?? null) ? $_GET['sluzba'] : '';
$pre = $preSlug === '' ? [] : array_keys(array_filter($items, static fn ($i) => $i['service'] === $preSlug));
if (count($pre) === 1) $old['sluzby'] = $pre;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach (['den' => 10, 'cas' => 5, 'jmeno' => 120, 'telefon' => 30, 'email' => 160, 'poznamka' => 1000, 'souhlas' => 1] as $k => $max) {
        $old[$k] = clean(is_string($_POST[$k] ?? null) ? $_POST[$k] : '', $max);
    }
    $old['sluzby'] = array_values(array_filter((array) ($_POST['sluzby'] ?? []), static fn ($id) => is_string($id) && isset($items[$id])));
    $sum = booking_summary($old['sluzby']);

    if ($err = spam_check('rezervace', $old['poznamka'] . ' ' . $old['jmeno'])) $errors['obecna'] = $err;
    if (!$old['sluzby']) $errors['sluzby'] = 'Vyberte prosím alespoň jednu službu.';
    if ($old['den'] === '' || $old['cas'] === '') $errors['termin'] = 'Vyberte prosím den a čas.';
    if (mb_strlen($old['jmeno']) < 2) $errors['jmeno'] = 'Napište prosím své jméno.';
    if (!preg_match('/^\+?[0-9 ()\/-]{9,20}$/', $old['telefon'])) $errors['telefon'] = 'Zadejte prosím platné telefonní číslo.';
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL)) $errors['email'] = 'Zadejte prosím e-mail, pošlu vám na něj potvrzení.';
    if ($old['souhlas'] !== '1') $errors['souhlas'] = 'Pro odeslání je nutný souhlas se zpracováním údajů.';

    if (!$errors) {
        $id = booking_create_online([
            'status'     => $cfg['auto_confirm'] ? 'potvrzeno' : 'ceka',
            'services'   => json_encode($sum['names'], JSON_UNESCAPED_UNICODE),
            'price'      => $sum['price'],
            'price_from' => (int) $sum['from'],
            'name'       => $old['jmeno'], 'phone' => $old['telefon'], 'email' => $old['email'], 'note' => $old['poznamka'],
        ], $old['den'], $old['cas'], $sum['minutes']);

        if ($id === null) {
            $errors['termin'] = 'Tento termín už bohužel není volný. Vyberte prosím jiný.';
            $old['cas'] = '';
        } else {
            spam_done('rezervace');
            $b = booking_get($id);
            booking_notify($b, 'new');
            $_SESSION['rez_ok'] = $b['token'];
            header('Location: ' . url('rezervace') . '?hotovo=1');
            exit;
        }
    }
}

$done = null;
if (isset($_GET['hotovo']) && !empty($_SESSION['rez_ok'])) {
    $done = booking_by_token($_SESSION['rez_ok']);
}

$page = [
    'title' => 'Rezervace termínu',
    'desc'  => 'Rezervujte si termín přístrojové pedikúry v Litvínově online. Vyberte jednu nebo více služeb, volný den a čas. Potvrzení přijde e-mailem.',
    'nav'   => 'rezervace',
    'path'  => 'rezervace',
    'nocta' => true,
];
require __DIR__ . '/inc/header.php';

page_head('Rezervace', t('booking.title'), t('booking.lead'));

$err    = static fn (string $k): string => isset($errors[$k]) ? '<span class="field__err" role="alert">' . e($errors[$k]) . '</span>' : '';
$has    = static fn (string $k): string => isset($errors[$k]) ? ' has-error' : '';
$groups = ['main' => 'Pedikúra a gel lak', 'special' => 'Specializovaná ošetření'];
?>

<section class="block rz-block">
    <div class="wrap">
    <?php if ($done): ?>
        <div class="rz-done">
            <span class="notice-ok__icon"><?= icon('shield', 34) ?></span>
            <h2><?= $done['status'] === 'ceka' ? 'Rezervace je přijatá' : 'Termín je váš' ?></h2>
            <p><?= $done['status'] === 'ceka'
                ? 'Děkuji! Termín je pro vás předběžně držený a ještě vám ho potvrdím.'
                : 'Děkuji, těším se na vás!' ?> Podrobnosti jsem poslala na <strong><?= e($done['email']) ?></strong>.</p>
            <dl class="rz-facts">
                <?php foreach (booking_rows($done) as $k => $v): ?>
                    <div><dt><?= e($k) ?></dt><dd><?= nl2br(e($v)) ?></dd></div>
                <?php endforeach; ?>
            </dl>
            <div class="btn-row rz-center">
                <a class="btn btn--solid" href="<?= e(url('')) ?>"><span>Zpět na úvod</span></a>
                <a class="btn btn--outline" href="<?= e(url('moje-rezervace?t=' . $done['token'])) ?>"><span>Spravovat termín</span></a>
            </div>
        </div>
    <?php elseif (!$cfg['online']): ?>
        <div class="rz-done">
            <h2>Online rezervace je teď pozastavená</h2>
            <p>Objednejte se prosím telefonicky nebo mi napište zprávu. Ráda vám najdu termín.</p>
            <div class="btn-row rz-center">
                <a class="btn btn--solid" href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone', 18) ?><span><?= e(PHONE) ?></span></a>
                <a class="btn btn--outline" href="<?= e(url('kontakt')) ?>"><span>Napsat zprávu</span></a>
            </div>
        </div>
    <?php else: ?>
        <form class="rz" method="post" action="<?= e(url('rezervace')) ?>" novalidate data-rz data-endpoint="<?= e(url('rezervace')) ?>" data-horizon="<?= (int) $cfg['horizon_days'] ?>">
            <?= spam_fields('rezervace') ?>
            <input type="hidden" name="den" value="<?= e($old['den']) ?>" data-rz-den>
            <input type="hidden" name="cas" value="<?= e($old['cas']) ?>" data-rz-cas>

            <div class="rz__main">
                <?php if (!empty($errors['obecna'])): ?><p class="form-alert" role="alert"><?= e($errors['obecna']) ?></p><?php endif; ?>
                <noscript><p class="form-alert">Pro online výběr termínu je potřeba zapnutý JavaScript. Objednat se můžete na <?= e(PHONE) ?>.</p></noscript>

                <ol class="rz-prog" data-rz-prog hidden>
                    <?php foreach (['Služby', 'Termín', 'Vaše údaje'] as $n => $label): ?>
                        <li><button type="button"><i><?= $n + 1 ?></i><span><?= $label ?></span></button></li>
                    <?php endforeach; ?>
                </ol>

                <fieldset class="rz-step<?= $has('sluzby') ?>">
                    <legend><i>1</i>Co pro vás mohu udělat?</legend>
                    <p class="rz-hint">Můžete naklikat i více služeb najednou, například pedikúru a ošetření kuřího oka. Čas se sečte sám.</p>
                    <?php foreach ($groups as $g => $label):
                        $list = array_filter($items, static fn ($i) => ($i['group'] === 'special' ? 'special' : 'main') === $g);
                        if (!$list) continue; ?>
                        <h3 class="rz-group"><?= e($label) ?></h3>
                        <div class="rz-items">
                            <?php foreach ($list as $id => $it): ?>
                                <label class="rz-item">
                                    <input type="checkbox" name="sluzby[]" value="<?= e($id) ?>"<?= in_array($id, $old['sluzby'], true) ? ' checked' : '' ?>
                                        data-min="<?= (int) $it['minutes'] ?>" data-price="<?= (int) $it['price'] ?>" data-from="<?= !empty($it['from']) || !$it['price'] ? 1 : 0 ?>" data-name="<?= e($it['name']) ?>">
                                    <span class="rz-item__box" aria-hidden="true"></span>
                                    <span class="rz-item__txt">
                                        <strong><?= e($it['name']) ?></strong>
                                        <?php if ($it['note']): ?><small><?= e($it['note']) ?></small><?php endif; ?>
                                    </span>
                                    <span class="rz-item__meta"><b><?= e(price_label($it)) ?></b><small><?= (int) $it['minutes'] ?> min</small></span>
                                </label>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                    <?= $err('sluzby') ?>
                    <details class="rz-diff">
                        <summary>Nevíte, jestli základní, nebo rozšířenou pedikúru?</summary>
                        <?php pedicure_compare(false); ?>
                    </details>
                </fieldset>

                <fieldset class="rz-step<?= $has('termin') ?>">
                    <legend><i>2</i>Vyberte den a čas</legend>
                    <p class="rz-empty" data-rz-empty>Nejdříve vyberte alespoň jednu službu, pak se vám ukážou volné termíny.</p>
                    <div class="rz-when" data-rz-when hidden>
                        <div class="rz-cal">
                            <div class="rz-cal__head">
                                <button type="button" data-rz-prev aria-label="Předchozí měsíc">‹</button>
                                <strong data-rz-month></strong>
                                <button type="button" data-rz-next aria-label="Další měsíc">›</button>
                            </div>
                            <div class="rz-cal__week"><span>Po</span><span>Út</span><span>St</span><span>Čt</span><span>Pá</span><span>So</span><span>Ne</span></div>
                            <div class="rz-cal__grid" data-rz-days></div>
                        </div>
                        <div class="rz-times">
                            <p class="rz-times__title" data-rz-daylabel>Vyberte den v kalendáři</p>
                            <div class="rz-times__grid" data-rz-times></div>
                        </div>
                    </div>
                    <?= $err('termin') ?>
                </fieldset>

                <fieldset class="rz-step">
                    <legend><i>3</i>Vaše údaje</legend>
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
                            <label for="email">E-mail</label>
                            <input id="email" type="email" name="email" autocomplete="email" value="<?= e($old['email']) ?>" required>
                            <?= $err('email') ?>
                        </div>
                    </div>
                    <div class="field">
                        <label for="poznamka">Poznámka <small>(nepovinné)</small></label>
                        <textarea id="poznamka" name="poznamka" rows="3" placeholder="Např. citlivá pokožka, bolestivý palec…"><?= e($old['poznamka']) ?></textarea>
                    </div>
                    <div class="field field--check<?= $has('souhlas') ?>">
                        <label class="check">
                            <input type="checkbox" name="souhlas" value="1"<?= $old['souhlas'] === '1' ? ' checked' : '' ?> required>
                            <span>Souhlasím se <a href="<?= e(url('ochrana-osobnich-udaju')) ?>" target="_blank">zpracováním osobních údajů</a> za účelem vyřízení rezervace.</span>
                        </label>
                        <?= $err('souhlas') ?>
                    </div>
                </fieldset>

                <div class="rz-nav" data-rz-nav hidden>
                    <p class="rz-nav__msg" data-rz-msg role="alert" hidden></p>
                    <p class="rz-nav__sum" data-rz-mini></p>
                    <div class="rz-nav__btns">
                        <button type="button" class="btn btn--outline" data-rz-back><span>Zpět</span></button>
                        <button type="button" class="btn btn--solid" data-rz-fwd><span>Pokračovat</span><?= icon('arrow', 18) ?></button>
                        <button type="submit" class="btn btn--solid" data-rz-send><span>Rezervovat termín</span><?= icon('arrow', 18) ?></button>
                    </div>
                </div>
            </div>

            <aside class="rz__side">
                <div class="rz-sum">
                    <h3>Vaše rezervace</h3>
                    <ul data-rz-list><li class="rz-sum__none">Zatím nic nevybráno</li></ul>
                    <dl>
                        <div><dt>Délka</dt><dd data-rz-dur>–</dd></div>
                        <div><dt>Cena</dt><dd data-rz-price>–</dd></div>
                        <div><dt>Termín</dt><dd data-rz-term>–</dd></div>
                    </dl>
                    <button class="btn btn--solid btn--block" type="submit"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></button>
                    <p class="rz-sum__note">Platí se až v salonu.</p>
                    <a class="rz-sum__phone" href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone', 18) ?><span>Raději zavoláte? <strong><?= e(PHONE) ?></strong></span></a>
                </div>
            </aside>
        </form>
        <script src="<?= e(asset('js/rezervace.js?v=' . ASSET_VER)) ?>" defer></script>
    <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
