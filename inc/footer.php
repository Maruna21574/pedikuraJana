</main>

<?php if (empty($page['nocta'])): ?>
<section class="cta">
    <div class="wrap">
        <div class="cta__box reveal">
            <div>
                <h2><?= e(t('cta.title')) ?></h2>
                <p><?= e(t('cta.text')) ?></p>
            </div>
            <div class="cta__actions">
                <a class="btn btn--light" href="<?= e(url('rezervace')) ?>"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></a>
                <a class="btn btn--ghost" href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone', 18) ?><span><?= e(PHONE) ?></span></a>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<footer class="ft">
    <div class="wrap">
        <div class="ft__top">
            <div class="ft__brand">
                <a href="<?= e(url('')) ?>" class="ft__logo" aria-label="<?= e(SITE_NAME) ?>">
                    <img src="<?= e(img('logo/logo.jpg')) ?>" alt="JANA – Přístrojová pedikúra" width="72" height="72" loading="lazy">
                </a>
                <p class="ft__claim"><?= em(t('footer.claim')) ?></p>
            </div>

            <div class="ft__contact">
                <a class="ft__pill" href="tel:<?= e(PHONE_LINK) ?>">
                    <span class="ft__ico"><?= icon('phone', 22) ?></span>
                    <span><small>Zavolejte</small><strong><?= e(PHONE) ?></strong></span>
                </a>
                <a class="ft__pill" href="https://www.google.com/maps/search/?api=1&query=<?= rawurlencode(MAP_QUERY) ?>" target="_blank" rel="noopener">
                    <span class="ft__ico"><?= icon('pin', 22) ?></span>
                    <span><small>Navštivte salon</small><strong><?= e(ADDRESS_1) ?>, <?= e(ADDRESS_2) ?></strong></span>
                </a>
            </div>
        </div>

        <div class="ft__links">
            <nav class="ft__group" aria-label="Služby">
                <h3>Služby</h3>
                <ul>
                    <?php foreach ($services as $slug => $s): ?>
                        <li><a href="<?= e(url('sluzby/' . $slug)) ?>"><?= e($s['title']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </nav>
            <nav class="ft__group" aria-label="Informace">
                <h3>Informace</h3>
                <ul>
                    <li><a href="<?= e(url('galerie')) ?>">Galerie</a></li>
                    <li><a href="<?= e(url('promeny')) ?>">Proměny</a></li>
                    <li><a href="<?= e(url('cenik')) ?>">Ceník</a></li>
                    <li><a href="<?= e(url('darkove-poukazy')) ?>">Dárkové poukazy</a></li>
                </ul>
            </nav>
            <nav class="ft__group" aria-label="Salon">
                <h3>Salon</h3>
                <ul>
                    <li><a href="<?= e(url('o-mne')) ?>">O mně</a></li>
                    <li><a href="<?= e(url('rezervace')) ?>">Rezervace</a></li>
                    <li><a href="<?= e(url('kontakt')) ?>">Kontakt</a></li>
                </ul>
                <div class="ft__social">
                    <a href="<?= e(INSTAGRAM) ?>" target="_blank" rel="noopener" aria-label="Instagram"><?= icon('insta', 20) ?></a>
                    <a href="<?= e(FACEBOOK) ?>" target="_blank" rel="noopener" aria-label="Facebook"><?= icon('fb', 20) ?></a>
                </div>
            </nav>
        </div>

        <div class="ft__bottom">
            <span>© <?= date('Y') ?> <?= e(SITE_NAME) ?></span>
            <nav class="ft__legal" aria-label="Právní informace">
                <a href="<?= e(url('ochrana-osobnich-udaju')) ?>">Ochrana osobních údajů (GDPR)</a>
                <a href="<?= e(url('cookies')) ?>">Cookies</a>
                <button type="button" data-cc="customize">Nastavení cookies</button>
            </nav>
            <a class="ft__top-link" href="#top">Zpět nahoru <?= icon('arrow', 16) ?></a>
        </div>
    </div>
</footer>

<?php if (!in_array($page['path'] ?? '', ['rezervace', 'poukaz', 'moje-rezervace'], true)): ?>
<div class="mbar">
    <a class="mbar__call" href="tel:<?= e(PHONE_LINK) ?>"><?= icon('phone', 20) ?><span>Zavolat</span></a>
    <a class="mbar__book" href="<?= e(url('rezervace')) ?>"><span>Rezervovat termín</span><?= icon('arrow', 18) ?></a>
</div>
<?php endif; ?>

<?php require __DIR__ . '/cookies.php'; ?>

<div class="lightbox" id="lightbox" hidden role="dialog" aria-modal="true" aria-label="Zvětšená fotografie">
    <button class="lightbox__close" type="button" aria-label="Zavřít">×</button>
    <button class="lightbox__nav lightbox__nav--prev" type="button" aria-label="Předchozí">‹</button>
    <img class="lightbox__img" src="" alt="">
    <button class="lightbox__nav lightbox__nav--next" type="button" aria-label="Další">›</button>
</div>

<script src="<?= e(asset('js/main.js?v=' . ASSET_VER)) ?>" defer></script>
</body>
</html>
