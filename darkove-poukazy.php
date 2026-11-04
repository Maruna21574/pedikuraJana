<?php
$page = [
    'title' => 'Dárkové poukazy',
    'desc'  => 'Darujte chvíli péče a odpočinku. Dárkové poukazy na přístrojovou pedikúru v Litvínově jsou k dispozici v elektronické podobě, hodnotu si zvolíte sami.',
    'nav'   => 'poukazy',
    'path'  => 'darkove-poukazy',
];
require __DIR__ . '/inc/header.php';

page_head('Dárkové poukazy', 'Darujte chvíli *péče*', 'Chcete někomu udělat radost a darovat mu chvíli péče a odpočinku?');
?>

<section class="vc-sec">
    <div class="wrap">
        <div class="vc" data-voucher data-mail="<?= e(EMAIL) ?>" data-ig="<?= e(INSTAGRAM) ?>">
            <div class="vc__stage reveal">
                <div class="vc3d" data-v-stage>
                    <div class="vc3d__card" data-v-card data-theme="dark">
                        <div class="vface vface--front">
                            <img class="vface__logo" src="<?= e(img('logo/logo.jpg')) ?>" alt="" width="120" height="120">
                            <div class="vface__body">
                                <b>Dárkový poukaz</b>
                                <strong data-v-out="amount">800 Kč</strong>
                                <em data-v-out="to">Pro koho: doplníte vedle</em>
                            </div>
                            <small>Přístrojová pedikúra · Litvínov · Náměstí Míru 336</small>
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

            <form class="vc__form reveal" data-v-form novalidate onsubmit="return false">
                <h2 class="sub">Poskládejte si poukaz</h2>
                <p class="vc__intro">Vyberte hodnotu, napište pro koho je a přidejte věnování. Vše se hned ukáže na poukazu.</p>

                <fieldset class="field vc__fs">
                    <legend>Hodnota poukazu</legend>
                    <div class="chips" role="radiogroup" aria-label="Hodnota poukazu">
                        <?php foreach ([500, 800, 1000, 1500] as $i => $v): ?>
                            <label class="chip"><input type="radio" name="amt" value="<?= $v ?>"<?= $v === 800 ? ' checked' : '' ?>><span><?= $v ?> Kč</span></label>
                        <?php endforeach; ?>
                        <label class="chip"><input type="radio" name="amt" value="custom"><span>Jiná</span></label>
                    </div>
                    <div class="vc__custom" data-v-custom hidden>
                        <label for="v-custom">Vlastní částka (Kč)</label>
                        <input id="v-custom" type="number" inputmode="numeric" min="100" step="50" placeholder="např. 1200">
                    </div>
                </fieldset>

                <div class="field-row">
                    <div class="field">
                        <label for="v-to">Pro koho</label>
                        <input id="v-to" type="text" maxlength="40" placeholder="např. Mamince" autocomplete="off">
                    </div>
                    <div class="field">
                        <label for="v-from">Od koho <small>(volitelné)</small></label>
                        <input id="v-from" type="text" maxlength="40" placeholder="např. Petra" autocomplete="off">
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
                    <textarea id="v-msg" maxlength="120" rows="3" placeholder="Co se má na poukazu objevit?"></textarea>
                </div>

                <fieldset class="field vc__fs">
                    <legend>Vzhled</legend>
                    <div class="swatches" role="radiogroup" aria-label="Vzhled poukazu">
                        <label class="sw sw--dark"><input type="radio" name="theme" value="dark" checked><span>Tmavý</span></label>
                        <label class="sw sw--sand"><input type="radio" name="theme" value="sand"><span>Písková</span></label>
                        <label class="sw sw--pearl"><input type="radio" name="theme" value="pearl"><span>Perlová</span></label>
                    </div>
                </fieldset>

                <fieldset class="field vc__fs">
                    <legend>Forma poukazu</legend>
                    <div class="chips" role="radiogroup" aria-label="Forma poukazu">
                        <label class="chip"><input type="radio" name="form" value="elektronický" checked><span>Elektronický</span></label>
                        <label class="chip"><input type="radio" name="form" value="tištěný (vyzvednutí v salonu)"><span>Tištěný v salonu</span></label>
                    </div>
                </fieldset>

                <div class="vc__send">
                    <p class="vc__note">Objednávka se neodesílá sama. Otevře se připravená zpráva s vaším návrhem, kterou mi stačí odeslat. Poukaz s vámi potvrdím a domluvíme další postup.</p>
                    <div class="btn-row">
                        <a class="btn btn--solid" href="#" data-v-mail><span>Odeslat e-mailem</span><?= icon('arrow', 18) ?></a>
                        <button type="button" class="btn btn--outline" data-v-ig><span>Instagram</span></button>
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
            <div><h3>Pošlete návrh</h3><p>E-mailem, přes Instagram nebo telefonicky. Návrh poukazu potvrdím a domluvíme další postup.</p></div>
            <div><h3>Darujte</h3><p>Poukaz obdržíte elektronicky, brzy i v tištěné podobě v salonu.</p></div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
