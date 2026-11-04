# JANA – Přístrojová pedikúra (web)

PHP + HTML + JS + SCSS, bez databáze. Běží na běžném Apache hostingu (WebSupport).

## Nasazení na WebSupport
Nahrajte přes FTP do kořene webu (`web/`):
`*.php, .htaccess, inc/, assets/`

**Nenahrávejte**: složku `img/` (původní velké fotky), `node_modules/`, `package.json`, `README.md`, `assets/scss/`, `data/` (vytvoří se samo).

Hezké URL (`/cenik`, `/sluzby/gel-lak`) zajišťuje `.htaccess` (mod_rewrite je na WebSupportu zapnutý).

## Rezervační formulář
V `inc/config.php` nastavte `RESERVATION_EMAIL` na e-mail, kam mají chodit rezervace
(nejlépe adresa na vaší doméně). Každá rezervace se navíc ukládá do `data/rezervace.log`
(složka je chráněná `.htaccess`). Pokud e-mail nenastavíte, rezervace se ukládají jen do souboru.

## Úpravy
- Texty služeb a ceník: `inc/data.php`
- Telefon, adresa, sociální sítě: `inc/config.php`
- Galerie: stačí přidat JPG do `assets/img/<složka>/` (a zmenšeninu do `assets/img/thumbs/<složka>/`)
- Barvy a písma: `assets/scss/_variables.scss`

## SCSS
```
npm install
npm run build   # assets/css/main.css
npm run watch
```
Zkompilované `assets/css/main.css` je už hotové a nahrává se na hosting.
