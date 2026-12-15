<?php
$page = [
    'title' => 'Služby',
    'desc'  => 'Přístrojová pedikúra, gel lak, ošetření kuřích ok a otlaků, Mykogen PODOPHARM, ortonyxie zarůstajících nehtů a test na mykózu nehtů v Litvínově.',
    'nav'   => 'sluzby',
    'path'  => 'sluzby',
];
require __DIR__ . '/inc/header.php';

page_head('Služby', t('services.title'), t('services.lead'));
?>

<section class="block">
    <div class="wrap">
        <?php service_cards($services); ?>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
