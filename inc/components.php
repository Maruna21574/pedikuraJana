<?php
/**
 * Opakovaně používané části stránek.
 */

/** Escapuje text a změní *slovo* na kurzívu <em>. */
function em(string $s): string
{
    return preg_replace('/\*(.+?)\*/u', '<em>$1</em>', e($s));
}

/** Posuvník před / po. */
function compare(string $before, string $after, string $title, ?int $n = null): string
{
    ob_start(); ?>
    <figure class="compare" data-compare>
        <div class="compare__stage">
            <img class="compare__img" src="<?= e(img($after)) ?>" alt="<?= e($title) ?> – po ošetření" loading="lazy" draggable="false">
            <div class="compare__before">
                <img class="compare__img" src="<?= e(img($before)) ?>" alt="<?= e($title) ?> – před ošetřením" loading="lazy" draggable="false">
            </div>
            <span class="compare__tag compare__tag--before">Před</span>
            <span class="compare__tag compare__tag--after">Po</span>
            <div class="compare__handle" aria-hidden="true"><span></span></div>
            <input class="compare__range" type="range" min="0" max="100" value="50" aria-label="Posuvník před a po: <?= e($title) ?>">
        </div>
        <figcaption><?= e($title) ?></figcaption>
    </figure>
    <?php
    return (string) ob_get_clean();
}

/**
 * Video s plakátem; stahuje se až po kliknutí.
 * $name: název souboru bez přípony (assets/video/<name>.mp4) nebo celý název v assets/video (uploads/x.mp4).
 */
function video(string $name, string $caption = '', string $poster = ''): string
{
    $src = str_ends_with($name, '.mp4') ? $name : $name . '.mp4';
    if ($poster === '') $poster = basename($src, '.mp4') . '-poster.jpg';
    $hasPoster = is_file(dirname(__DIR__) . '/assets/img/' . $poster);
    ob_start(); ?>
    <figure class="video">
        <div class="video__frame" data-video data-src="<?= e(asset('video/' . $src)) ?>">
            <?php if ($hasPoster): ?><img src="<?= e(img($poster)) ?>" alt="<?= e($caption) ?>" loading="lazy"><?php endif; ?>
            <button class="video__play" type="button" aria-label="Přehrát video: <?= e($caption) ?>"><span></span></button>
        </div>
        <?php if ($caption): ?><figcaption><?= e($caption) ?></figcaption><?php endif; ?>
    </figure>
    <?php
    return (string) ob_get_clean();
}

/** Porovnání základní a rozšířené pedikúry. Texty se mění v adminu. */
function pedicure_compare(bool $full = true): void
{
    $rows = [['nails', 'sparkle'], ['skin', 'foot'], ['oil', 'drop'], ['end', 'heart']]; ?>
    <div class="pvs<?= $full ? ' reveal' : ' pvs--mini' ?>">
        <?php if ($full): ?>
            <div class="pvs__head">
                <h2><?= em(t('vs.title')) ?></h2>
                <p><?= e(t('vs.sub')) ?></p>
            </div>
        <?php endif; ?>
        <div class="pvs__cols">
            <?php foreach (['a' => 'foot', 'b' => 'sparkle'] as $k => $ic): ?>
                <div class="pvs__col">
                    <span class="pvs__seal"><?= icon($ic, 38) ?></span>
                    <h3><?= e(t("vs.{$k}_name")) ?></h3>
                    <p class="pvs__lead"><?= e(t("vs.{$k}_lead")) ?></p>
                    <ul>
                        <?php foreach ($rows as [$row, $ri]): ?>
                            <li><span class="pvs__ico"><?= icon($ri, 22) ?></span><span><?= e(t("vs.{$k}_{$row}")) ?></span></li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="pvs__for">
                        <?= icon('heart', 24) ?>
                        <strong>Vhodné pro</strong>
                        <p><?= e(t("vs.{$k}_for")) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <?php if ($full): ?>
            <div class="pvs__trio">
                <?php foreach ([1 => 'sparkle', 2 => 'shield', 3 => 'heart'] as $n => $ic): ?>
                    <div><span class="pvs__ico"><?= icon($ic, 24) ?></span><strong><?= e(t("vs.t$n")) ?></strong><small><?= e(t("vs.t{$n}_txt")) ?></small></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
<?php }

/** Hlavička podstránky s fotkou na pozadí (cesta v assets/img). */
function page_head(string $label, string $title, string $lead = '', string $bg = 'priestory/priestor.jpg'): void
{ ?>
    <header class="page-head">
        <img class="page-head__bg" src="<?= e(img($bg)) ?>" alt="" fetchpriority="high" decoding="async">
        <div class="wrap">
            <nav class="crumbs" aria-label="Drobečková navigace">
                <a href="<?= e(url('')) ?>">Úvod</a><span aria-hidden="true">/</span><span><?= e($label) ?></span>
            </nav>
            <h1><?= em($title) ?></h1>
            <?php if ($lead): ?><p class="lead"><?= e($lead) ?></p><?php endif; ?>
        </div>
    </header>
<?php }

/** Karty služeb. */
function service_cards(array $services, array $exclude = []): void
{
    $services = array_diff_key($services, array_flip($exclude)); ?>
    <div class="cards">
        <?php $i = 0; foreach ($services as $slug => $s): $i++; ?>
            <a class="card reveal" href="<?= e(url('sluzby/' . $slug)) ?>">
                <div class="card__media">
                    <img src="<?= e(img($s['hero'])) ?>" alt="<?= e($s['title']) ?>" loading="lazy">
                </div>
                <div class="card__body">
                    <div><h3><?= e($s['title']) ?></h3><p><?= e($s['short']) ?></p></div>
                    <span class="card__arrow"><?= icon('arrow', 20) ?></span>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php }

/** Logo Google („G"). */
function google_logo(int $size = 24): string
{
    return '<svg class="g-logo" width="' . $size . '" height="' . $size . '" viewBox="0 0 48 48" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.54 0 6.71 1.22 9.21 3.6l6.85-6.85C35.9 2.38 30.47 0 24 0 14.62 0 6.51 5.38 2.56 13.22l7.98 6.19C12.43 13.72 17.74 9.5 24 9.5z"/><path fill="#4285F4" d="M46.98 24.55c0-1.57-.15-3.09-.38-4.55H24v9.02h12.94c-.58 2.96-2.26 5.48-4.78 7.18l7.73 6c4.51-4.18 7.09-10.36 7.09-17.65z"/><path fill="#FBBC05" d="M10.53 28.59c-.48-1.45-.76-2.99-.76-4.59s.27-3.14.76-4.59l-7.98-6.19C.92 16.46 0 20.12 0 24c0 3.88.92 7.54 2.56 10.78l7.97-6.19z"/><path fill="#34A853" d="M24 48c6.48 0 11.93-2.13 15.89-5.81l-7.73-6c-2.15 1.45-4.92 2.3-8.16 2.3-6.26 0-11.57-4.22-13.47-9.91l-7.98 6.19C6.51 42.62 14.62 48 24 48z"/></svg>';
}

/** Hvězdičky (pět, z nich $n plných). */
function stars(int $n = 5): string
{
    $out = '<span class="stars" role="img" aria-label="' . $n . ' z 5 hvězdiček">';
    for ($i = 1; $i <= 5; $i++) {
        $out .= '<svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"' . ($i > $n ? ' class="off"' : '') . '><path d="M12 2.6l2.9 6.1 6.7.9-4.9 4.6 1.2 6.6L12 17.6 6.1 20.8l1.2-6.6L2.4 9.6l6.7-.9z"/></svg>';
    }
    return $out . '</span>';
}

/** Slider s recenzemi z Googlu. */
function reviews_slider(array $reviews): void
{
    if (!$reviews) { return; }
    $avg = round(array_sum(array_column($reviews, 'stars')) / count($reviews), 1); ?>
    <div class="reviews" data-reviews>
        <div class="reviews__top reveal">
            <div class="reviews__badge">
                <?= google_logo(34) ?>
                <div>
                    <strong><?= e(number_format($avg, 1, ',', '')) ?></strong> <?= stars((int) round($avg)) ?>
                    <small>Hodnocení na Googlu</small>
                </div>
            </div>
            <div class="reviews__nav">
                <button type="button" data-prev aria-label="Předchozí recenze"><?= icon('arrow', 18) ?></button>
                <button type="button" data-next aria-label="Další recenze"><?= icon('arrow', 18) ?></button>
            </div>
        </div>
        <div class="reviews__track" tabindex="0" aria-label="Recenze klientek">
            <?php foreach ($reviews as $r): ?>
                <figure class="review">
                    <div class="review__head">
                        <span class="review__avatar" aria-hidden="true"><?= e(mb_strtoupper(mb_substr($r['name'], 0, 1))) ?></span>
                        <div><strong><?= e($r['name']) ?></strong><small><?= e($r['when']) ?></small></div>
                        <?= google_logo(20) ?>
                    </div>
                    <?= stars((int) $r['stars']) ?>
                    <blockquote><?= e($r['text']) ?></blockquote>
                </figure>
            <?php endforeach; ?>
        </div>
        <?php if (GOOGLE_REVIEWS): ?>
            <p class="reviews__more"><a class="link" href="<?= e(GOOGLE_REVIEWS) ?>" target="_blank" rel="noopener"><span>Napsat recenzi na Googlu</span><?= icon('arrow', 18) ?></a></p>
        <?php endif; ?>
    </div>
<?php }
