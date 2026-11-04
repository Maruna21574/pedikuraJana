<?php
$page = [
    'title' => 'Proměny před a po',
    'desc'  => 'Fotografie před a po ošetření: popraskané paty, zrohovatělá pokožka, kuří oka, problematické a zarůstající nehty. Skutečné výsledky z Litvínova.',
    'nav'   => 'promeny',
    'path'  => 'promeny',
];
require __DIR__ . '/inc/header.php';

page_head('Proměny', 'Před a *po*', 'Skutečné fotografie z mého salonu. Posuvníkem porovnejte stav před a po. Výsledek je vždy individuální a závisí na výchozím stavu.');

$cats = ['vse' => 'Vše', 'paty' => 'Paty a chodidla', 'oka' => 'Kuří oka', 'nehty' => 'Nehty'];
?>

<section class="block">
    <div class="wrap">
        <div class="tabs reveal" role="tablist" aria-label="Filtr proměn">
            <?php foreach ($cats as $k => $label): ?>
                <button type="button" class="tabs__btn<?= $k === 'vse' ? ' is-active' : '' ?>" data-filter="<?= e($k) ?>"><?= e($label) ?></button>
            <?php endforeach; ?>
        </div>

        <div class="plates" data-filter-grid>
            <?php foreach ($transformations as $i => $t): ?>
                <div class="reveal" data-cat="<?= e($t['cat']) ?>"><?= compare($t['before'], $t['after'], $t['title'], $i + 1) ?></div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <h2 class="reveal h-sec">Zarůstající <em>nehty</em></h2>
        <div class="collages">
            <?php foreach ($collages as $c): ?>
                <figure class="collage reveal" data-gallery>
                    <a href="<?= e(img($c['img'])) ?>" class="mosaic__item" style="display:block"><img src="<?= e(img($c['img'])) ?>" alt="<?= e($c['title']) ?> – před a po" loading="lazy"></a>
                    <figcaption><?= e($c['title']) ?><small>Nahoře před, dole po ošetření.</small></figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="block">
    <div class="wrap">
        <h2 class="reveal h-sec">Ukázky <em>z praxe</em></h2>
        <div class="videos">
            <div class="reveal"><?= video('priprava-leto-video', 'Příprava na léto') ?></div>
            <div class="reveal"><?= video('paty-viedo', 'Ošetření pat') ?></div>
            <div class="reveal"><?= video('nechty-video', 'Ošetření nehtů') ?></div>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
