<?php
$page = [
    'title' => 'Ochrana osobních údajů',
    'desc'  => 'Zásady ochrany osobních údajů (GDPR) webu JANA – Přístrojová pedikúra: jaké údaje zpracováváme, proč, jak dlouho a jaká máte práva.',
    'nav'   => '',
    'path'  => 'ochrana-osobnich-udaju',
];
require __DIR__ . '/inc/header.php';

page_head('Ochrana osobních údajů', 'Ochrana *osobních údajů*', 'Zásady zpracování osobních údajů podle nařízení GDPR. Poslední aktualizace: ' . date('j. n. Y', filemtime(__FILE__)) . '.');
?>

<section class="block">
    <div class="wrap legal reveal">
        <h2>1. Správce údajů</h2>
        <p>Správcem osobních údajů je <strong><?= e(OPERATOR) ?></strong>, provozovatelka salonu <?= e(SITE_NAME) ?>, <?= e(ADDRESS_1) ?>, <?= e(ADDRESS_2) ?><?php if (COMPANY_ID !== ''): ?>, IČO <?= e(COMPANY_ID) ?><?php endif; ?>.
        Kontakt: telefon <a href="tel:<?= e(PHONE_LINK) ?>"><?= e(PHONE) ?></a>, e-mail <a href="mailto:<?= e(EMAIL) ?>"><?= e(EMAIL) ?></a>.</p>

        <h2>2. Jaké údaje zpracováváme a proč</h2>
        <ul>
            <li><strong>Rezervační formulář:</strong> jméno, telefon, e-mail, vybrané služby, den a čas termínu, poznámka. Účel: vyřízení rezervace, zaslání potvrzení e-mailem, případně SMS. Právní základ: souhlas a přijetí kroků před uzavřením smlouvy (čl. 6 odst. 1 písm. a) a b) GDPR).</li>
            <li><strong>Kontaktní formulář:</strong> jméno, e-mail nebo telefon a text zprávy. Účel: odpověď na váš dotaz. Právní základ: souhlas (čl. 6 odst. 1 písm. a) GDPR).</li>
            <li><strong>Objednávka dárkového poukazu:</strong> jméno, e-mail, telefon (nepovinný) kupujícího a text poukazu. Účel: vystavení, zaslání a uplatnění poukazu. Právní základ: plnění smlouvy (čl. 6 odst. 1 písm. b) GDPR).</li>
            <li><strong>Telefonická a písemná komunikace:</strong> údaje, které mi sami sdělíte. Účel: domluva a zajištění služby.</li>
            <li><strong>Provozní údaje serveru:</strong> IP adresa a čas přístupu v logu hostingu. Účel: bezpečnost a provoz webu (oprávněný zájem, čl. 6 odst. 1 písm. f) GDPR).</li>
        </ul>
        <p>Údaje o zdravotním stavu nesbírám přes web. Pokud mi je v poznámce sami uvedete, použiji je pouze pro přípravu ošetření.</p>

        <h2>3. Jak dlouho údaje uchováváme</h2>
        <p>Rezervace a zprávy z formulářů uchovávám nejdéle <strong>12 měsíců</strong> od odeslání, poté je mažu. Údaje potřebné pro účetnictví a plnění zákonných povinností uchovávám po dobu, kterou stanoví právní předpisy.</p>

        <h2>4. Komu údaje předáváme</h2>
        <p>Údaje nepředávám třetím stranám za marketingovým účelem. K jejich zpracování mohou mít přístup pouze poskytovatelé webhostingu, e-mailu a při zasílání SMS provozovatel SMS brány, kteří jsou mými zpracovateli. Na stránce Kontakt se zobrazuje mapa Google Maps. Při jejím načtení se vaše IP adresa předá provozovateli mapy (Google), viz <a href="<?= e(url('cookies')) ?>">zásady cookies</a>.</p>

        <h2>5. Vaše práva</h2>
        <p>Máte právo na přístup ke svým údajům, jejich opravu nebo výmaz, omezení zpracování, přenositelnost a právo vznést námitku. Udělený souhlas můžete kdykoli odvolat, a to bez vlivu na zákonnost zpracování před jeho odvoláním. Stačí mě kontaktovat na výše uvedených kontaktech.</p>
        <p>Pokud se domníváte, že s údaji nakládám v rozporu s právními předpisy, můžete podat stížnost u <a href="https://www.uoou.cz" target="_blank" rel="noopener">Úřadu pro ochranu osobních údajů</a> (www.uoou.cz).</p>

        <h2>6. Cookies</h2>
        <p>Informace o používání cookies najdete v samostatných <a href="<?= e(url('cookies')) ?>">zásadách cookies</a>. Informace o cookies si můžete kdykoli znovu zobrazit tlačítkem <button class="legal__link" type="button" data-cc="customize">Nastavení cookies</button>.</p>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
