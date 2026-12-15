<?php
$page = [
    'title' => 'O mně a salonu',
    'desc'  => 'Jana Kešeláková – přístrojová pedikúra v Litvínově. Hygiena, precizní práce a čas na každého klienta. Certifikáty Gehwol Academy.',
    'nav'   => 'o-mne',
    'path'  => 'o-mne',
];
require __DIR__ . '/inc/header.php';

page_head('O mně', t('about.title'), t('about.lead'));
$paras = static function (string $txt): string {
    $out = '';
    foreach (preg_split('/\n\s*\n/', trim(str_replace("\r\n", "\n", $txt))) as $p) $out .= '<p>' . nl2br(e(trim($p)), false) . '</p>';
    return $out;
};
?>

<section class="block">
    <div class="wrap split">
        <div class="split__media wipe"><img src="<?= e(img(t('about.img1'))) ?>" alt="Salon JANA – Přístrojová pedikúra" loading="lazy"></div>
        <div class="reveal">
            <h2><?= em(t('about.h1')) ?></h2>
            <?= $paras(t('about.text1')) ?>
            <ul class="ticks">
                <?php foreach (array_filter(array_map('trim', explode("\n", t('about.list')))) as $li): ?><li><?= e($li) ?></li><?php endforeach; ?>
            </ul>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="cert reveal">
            <div class="cert__text">
                <p class="label">Vzdělávání</p>
                <h2><?= em(t('about.cert')) ?></h2>
                <?= $paras(t('about.cert_txt')) ?>
            </div>
            <div class="cert__pics" data-gallery>
                <?php foreach (['about.cert_img1', 'about.cert_img2'] as $k): ?>
                    <a href="<?= e(img(t($k))) ?>"><img src="<?= e(img(t($k))) ?>" alt="Osvědčení o absolvování odborného semináře" loading="lazy"></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap split split--rev">
        <div class="split__media wipe"><img src="<?= e(img(t('about.img2'))) ?>" alt="Profesionální kosmetika PODOPHARM Therapy" loading="lazy"></div>
        <div class="reveal">
            <h2><?= em(t('about.h2')) ?></h2>
            <?= $paras(t('about.text2')) ?>
            <a class="link" href="<?= e(url('sluzby/domaci-pece')) ?>"><span>Domácí péče</span><?= icon('arrow', 18) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
