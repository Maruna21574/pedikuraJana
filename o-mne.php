<?php
$page = [
    'title' => 'O mně a salonu',
    'desc'  => 'Jana Kešeláková – přístrojová pedikúra v Litvínově. Hygiena, precizní práce a čas na každého klienta. Certifikáty Gehwol Academy.',
    'nav'   => 'o-mne',
    'path'  => 'o-mne',
];
require __DIR__ . '/inc/header.php';

page_head('O mně', 'Jmenuji se *Jana*', 'Pedikúra je pro mě řemeslo, kterému se věnuji s pokorou, přesností a láskou k detailu.');
?>

<section class="block">
    <div class="wrap split">
        <div class="split__media wipe"><img src="<?= e(img('priestory/priestor.jpg')) ?>" alt="Salon JANA – Přístrojová pedikúra" loading="lazy"></div>
        <div class="reveal">
            <h2 class="">Čistá práce, hygiena a <em>pohodlí</em></h2>
            <p>Přístrojová pedikúra v Litvínově je zaměřená na čistou a precizní práci, hygienu a pohodlí klienta. Každému ošetření věnuji dostatek času a důraz na detail.</p>
            <ul class="ticks">
                <li>Sterilizované nástroje a jednorázové brusné nástavce.</li>
                <li>Individuální přístup a klidná atmosféra.</li>
                <li>Profesionální kosmetika PODOPHARM Therapy.</li>
                <li>Průběžné vzdělávání v oboru.</li>
            </ul>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="cert reveal">
            <div class="cert__text">
                <p class="label">Vzdělávání</p>
                <h2>Certifikáty a <em>semináře</em></h2>
                <p>Absolvovala jsem odborný seminář Gehwol Academy zaměřený na ošetření zarostlého nehtu pomocí nehtových spon Naspan®-Platinium a GTO.</p>
            </div>
            <div class="cert__pics" data-gallery>
                <a href="<?= e(img('certifikaty/nechtove-spony.jpg')) ?>"><img src="<?= e(img('certifikaty/nechtove-spony.jpg')) ?>" alt="Osvědčení Gehwol Academy – nehtové spony Naspan Platinium a GTO" loading="lazy"></a>
                <a href="<?= e(img('certifikaty/zarustajuc-nechet.jpg')) ?>"><img src="<?= e(img('certifikaty/zarustajuc-nechet.jpg')) ?>" alt="Osvědčení o absolvování semináře – zarůstající nehet" loading="lazy"></a>
            </div>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap split split--rev">
        <div class="split__media wipe"><img src="<?= e(img('kozmetika/produkty.jpg')) ?>" alt="Profesionální kosmetika PODOPHARM Therapy" loading="lazy"></div>
        <div class="reveal">
            <h2 class="">PODOPHARM <em>Therapy</em></h2>
            <p>V salonu pracuji s kosmetikou určenou i pro náročnou pokožku chodidel a problematické nehty. Podle stavu vašich chodidel vám doporučím vhodnou domácí péči.</p>
            <a class="link" href="<?= e(url('sluzby/domaci-pece')) ?>"><span>Domácí péče</span><?= icon('arrow', 18) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
