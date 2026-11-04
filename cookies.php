<?php
$page = [
    'title' => 'Zásady cookies',
    'desc'  => 'Jaké cookies web JANA – Přístrojová pedikúra používá, k čemu slouží a jak je můžete nastavit nebo odmítnout.',
    'nav'   => '',
    'path'  => 'cookies',
];
require __DIR__ . '/inc/header.php';

page_head('Cookies', 'Zásady *cookies*', 'Co jsou cookies, které používáme a jak své volby změnit.');
?>

<section class="block">
    <div class="wrap legal reveal">
        <h2>Co jsou cookies</h2>
        <p>Cookies jsou malé textové soubory, které si web ukládá ve vašem prohlížeči. Slouží například k tomu, aby formulář fungoval správně a aby si web pamatoval vaše nastavení.</p>

        <h2>Jaké cookies používáme</h2>
        <div class="legal__table" role="region" aria-label="Přehled cookies" tabindex="0">
            <table>
                <thead>
                    <tr><th>Název</th><th>Kategorie</th><th>Účel</th><th>Platnost</th></tr>
                </thead>
                <tbody>
                    <tr><td data-label="Název"><code>PHPSESSID</code></td><td data-label="Kategorie">Nezbytné</td><td data-label="Účel">Ochrana rezervačního a kontaktního formuláře před zneužitím a zobrazení potvrzení po odeslání.</td><td data-label="Platnost">Do zavření prohlížeče</td></tr>
                    <tr><td data-label="Název"><code>jana_consent</code></td><td data-label="Kategorie">Nezbytné</td><td data-label="Účel">Uchování vaší volby v cookie liště.</td><td data-label="Platnost">6 měsíců</td></tr>
                    <tr><td data-label="Název">Google Maps (třetí strana)</td><td data-label="Kategorie">Externí obsah</td><td data-label="Účel">Mapa na stránce Kontakt se načítá hned po otevření stránky. Cookies si nastavuje provozovatel mapy, viz <a href="https://policies.google.com/technologies/cookies" target="_blank" rel="noopener">zásady Google</a>.</td><td data-label="Platnost">Dle poskytovatele</td></tr>
                </tbody>
            </table>
        </div>
        <p>Analytické ani reklamní cookies nepoužíváme.</p>

        <h2>Jak změnit nastavení</h2>
        <p>Informace o cookies si můžete kdykoli znovu zobrazit tlačítkem <button class="legal__link" type="button" data-cc="customize">Nastavení cookies</button>, které je také v patičce webu a jako malá ikona v levém dolním rohu. Cookies lze také smazat nebo zablokovat v nastavení vašeho prohlížeče, v tom případě ale nemusí některé části webu fungovat.</p>

        <h2>Další informace</h2>
        <p>Jak nakládáme s osobními údaji, najdete v <a href="<?= e(url('ochrana-osobnich-udaju')) ?>">zásadách ochrany osobních údajů</a>.</p>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
