<?php
$page = [
    'title' => 'Ceník služeb',
    'desc'  => 'Ceník přístrojové pedikúry v Litvínově: přístrojová pedikúra 750 Kč, rozšířená 950 Kč, gel lak 390 Kč, ošetření zarůstajících nehtů a kuřích ok.',
    'nav'   => 'cenik',
    'path'  => 'cenik',
];
require __DIR__ . '/inc/header.php';

page_head('Ceník', 'Ceník *služeb*', 'Přehledné ceny bez překvapení. Platba v salonu.');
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

            <p class="menu__note"><?= icon('clock', 24) ?><span>U rozsáhlejších či časově náročnějších ošetření může být účtován příplatek <strong>od 100 Kč</strong>.</span></p>

            <div class="menu__trio">
                <div><strong>Sterilizované nástroje</strong><span>Pro vaši bezpečnost.</span></div>
                <div><strong>Jednorázové nástavce</strong><span>Hygienicky a šetrně.</span></div>
                <div><strong>Péče bez spěchu</strong><span>Pohodlí a individuální přístup.</span></div>
            </div>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <div class="section-head reveal">
            <h2 class="">Jaký je <em>rozdíl?</em></h2>
            <p>Základní a rozšířená přístrojová pedikúra: co obě zahrnují a pro koho jsou vhodné.</p>
        </div>

        <table class="vs reveal">
            <thead>
                <tr>
                    <th></th>
                    <th scope="col">Přístrojová pedikúra<small>750 Kč · pravidelná péče</small></th>
                    <th scope="col">Rozšířená pedikúra<small>950 Kč · důkladnější péče</small></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th scope="row">Nehty</th>
                    <td data-l="Přístrojová pedikúra" colspan="2">Úprava délky a tvaru nehtů, ošetření nehtových valů a kůžičky. Součástí obou ošetření.</td>
                </tr>
                <tr>
                    <th scope="row">Kůže</th>
                    <td data-l="Přístrojová pedikúra">Odstranění běžné zrohovatělé kůže pomocí moderní přístrojové techniky a pododisku.</td>
                    <td data-l="Rozšířená pedikúra">Ošetření většího rozsahu zrohovatělé a suché pokožky pomocí moderní přístrojové techniky a pododisku.</td>
                </tr>
                <tr>
                    <th scope="row">Vyhlazení</th>
                    <td data-l="Obě" colspan="2">Vyhlazení chodidel olejem a pododiskem.</td>
                </tr>
                <tr>
                    <th scope="row">Závěr</th>
                    <td data-l="Obě" colspan="2">Závěrečná hydratační péče.</td>
                </tr>
                <tr>
                    <th scope="row">Vhodné pro</th>
                    <td data-l="Přístrojová pedikúra"><strong>Pravidelně udržovaná chodidla.</strong></td>
                    <td data-l="Rozšířená pedikúra"><strong>Chodidla dlouhodobě bez péče, výrazně suchou pokožku nebo časově náročnější ošetření.</strong></td>
                </tr>
            </tbody>
        </table>

        <div class="btn-row reveal">
            <a class="btn btn--solid" href="<?= e(url('rezervace')) ?>"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></a>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
