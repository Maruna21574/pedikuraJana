<?php
require_once __DIR__ . '/inc/data.php';
$__first = implode(', ', array_map(static fn ($r) => mb_strtolower($r[0]) . ' ' . $r[2], array_slice($price_main, 0, 3)));
$page = [
    'title' => 'Ceník služeb',
    'desc'  => 'Ceník přístrojové pedikúry v Litvínově: ' . $__first . ', ošetření zarůstajících nehtů a kuřích ok.',
    'nav'   => 'cenik',
    'path'  => 'cenik',
];
require __DIR__ . '/inc/header.php';

page_head('Ceník', t('prices.title'), t('prices.lead'));
?>

<section class="block">
    <div class="wrap">
        <div class="menu reveal">
            <img class="menu__seal" src="<?= e(img('logo/logo.jpg')) ?>" alt="JANA – Přístrojová pedikúra" width="120" height="120">
            <h2 class="menu__title">Ceník služeb</h2>
            <div class="menu__orn"><i></i></div>

            <ul class="prices">
                <?php foreach ($price_main as [$name, $note, $price, $href]): ?>
                    <li>
                        <a href="<?= e(url($href)) ?>"><span class="name"><?= e($name) ?></span><span class="note"><?= e($note) ?></span></a>
                        <span class="dots"></span><span class="sum"><?= e($price) ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>

            <div class="menu__special">
                <h2><?= icon('foot', 22) ?> Specializovaná ošetření</h2>
                <ul class="prices">
                    <?php foreach ($price_special as [$name, $note, $price, $href]): ?>
                        <li>
                            <a href="<?= e(url($href)) ?>"><span class="name"><?= e($name) ?></span><?php if ($note): ?><span class="note"><?= e($note) ?></span><?php endif; ?></a>
                            <span class="dots"></span><span class="sum"><?= e($price) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <p class="menu__note"><?= icon('clock', 24) ?><span><?= str_replace(['<em>', '</em>'], ['<strong>', '</strong>'], em(t('prices.note'))) ?></span></p>

            <div class="menu__trio">
                <div><strong>Sterilizované nástroje</strong><span>Pro vaši bezpečnost.</span></div>
                <div><strong>Jednorázové nástavce</strong><span>Hygienicky a šetrně.</span></div>
                <div><strong>Péče bez spěchu</strong><span>Pohodlí a individuální přístup.</span></div>
            </div>
        </div>
    </div>
</section>

<section class="block" id="rozdil">
    <div class="wrap">
        <?php pedicure_compare(); ?>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
