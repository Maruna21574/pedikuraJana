# JANA – Přístrojová pedikúra (web)

PHP + HTML + JS. Web pro pedikurajana.com: online rezervace, dárkové poukazy, administrace.
Databáze se nezřizuje, údaje se ukládají do SQLite souboru ve složce `data/`.

## Požadavky na hosting
PHP 8.1+ s rozšířeními `pdo_sqlite`, `gd`, `mbstring`, `curl`, `fileinfo`; Apache s `.htaccess`.

## Nasazení
1. Nahrajte přes FTP do kořene webu: `*.php`, `.htaccess`, `admin/`, `assets/` (bez `assets/scss/`), `inc/`, `data/`.
   **Nenahrávejte**: `img/`, `node_modules/`, `package*.json`, `README.md`.
2. Ve složce `data/` musí být `.htaccess`, `admin.json` (přístup do adminu) a `private.json` (heslo k e-mailové schránce).
   `admin.json` a `private.json` **nejsou v gitu** (repozitář je veřejný), nahrají se jen přes FTP z počítače.
3. Zapisovatelné musí být: `data/`, `assets/img/uploads/`, `assets/img/thumbs/`, `assets/video/uploads/`.
4. Otevřete `https://pedikurajana.com/admin/` a:
   - **E-maily**: zkontrolujte schránku rezervacie@pedikurajana.com a pošlete zkušební e-mail,
   - **Otevírací doba**: nastavte skutečné hodiny,
   - **Ceník**: zkontrolujte délku jednotlivých služeb v minutách,
   - **Dárkové poukazy → Nastavení**: doplňte údaje k platbě a platnost.
5. Ověřte, že `https://pedikurajana.com/data/app.sqlite` vrací 403.

**Při dalších aktualizacích webu nepřepisujte na serveru složku `data/` ani složky `uploads/`** –
jsou v nich rezervace, poukazy, změny z adminu a nahrané fotky.

## Zapomenuté heslo
Na počítači s PHP spusťte a výsledný soubor nahrajte do `data/admin.json`:
```
php -r "echo json_encode(['user'=>'admin','hash'=>password_hash('NOVE-HESLO', PASSWORD_DEFAULT)]);" > admin.json
```

## Co je kde
- Obsah, ceny, služby, galerie, texty, SEO, e-maily, SMS: administrace `/admin/`
- Výchozí obsah: `inc/data.php`, `inc/texts.php`, `inc/gallery.php`, `inc/seo.php`
- Styly: `assets/css/main.css` + `assets/css/app.css` (rezervace, galerie, porovnání, poukaz).
  Pozor: `main.css` obsahuje ruční úpravy, které nejsou v `assets/scss/`. **Nespouštějte `npm run build`, přepsal by je.**
