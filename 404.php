<?php
http_response_code(404);
$page = [
    'title'   => 'Stránka nenalezena',
    'nav'     => '',
    'path'    => '404',
    'noindex' => true,
];
require_once __DIR__ . '/inc/header.php';
page_head('Chyba 404', 'Stránka *nenalezena*', 'Omlouvám se, tato stránka neexistuje nebo byla přesunuta.');
?>
<section class="block">
    <div class="wrap">
        <a class="btn btn--solid" href="<?= e(url('')) ?>"><span>Zpět na úvod</span><?= icon('arrow', 18) ?></a>
    </div>
</section>
<?php require __DIR__ . '/inc/footer.php'; ?>
