<?php
$page = [
    'title' => 'Služby',
    'desc'  => 'Přístrojová pedikúra, gel lak, ošetření kuřích ok a otlaků, Mykogen PODOPHARM, ortonyxie zarůstajících nehtů a test na mykózu nehtů v Litvínově.',
    'nav'   => 'sluzby',
    'path'  => 'sluzby',
];
require __DIR__ . '/inc/header.php';

page_head('Služby', 'Péče o *chodidla* a nehty', 'Každé ošetření přizpůsobuji aktuálnímu stavu vašich chodidel a nehtů. Vyberte si službu, nebo se mi ozvěte a společně najdeme tu správnou.');
?>

<section class="block">
    <div class="wrap">
        <?php service_cards($services); ?>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
