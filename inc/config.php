<?php
/**
 * Základní nastavení a pomocné funkce webu.
 */
const SITE_NAME   = 'JANA – Přístrojová pedikúra';
const SITE_SHORT  = 'Pedikúra JANA';
const PHONE       = '+420 736 247 851';
const PHONE_LINK  = '+420736247851';
const EMAIL       = 'info@pedikurajana.sk';
const ADDRESS_1   = 'Náměstí Míru 336';
const ADDRESS_2   = '436 01 Litvínov';
const FACEBOOK    = 'https://www.facebook.com/profile.php?id=61589177547520';
const INSTAGRAM   = 'https://www.instagram.com/pedikura.jana';
const GOOGLE_REVIEWS = ''; // odkaz na Google recenze salonu, např. https://g.page/r/.../review
const OPERATOR    = 'Jana Kešeláková';
/** IČO provozovatelky (zobrazí se v zásadách ochrany údajů, pokud je vyplněno). */
const COMPANY_ID  = '';
const MAP_QUERY   = 'Náměstí Míru 336, Litvínov';
/** Souřadnice salonu (zeměpisná šířka, délka) pro mapu. */
const MAP_LAT     = '50.5986945';
const MAP_LNG     = '13.6129561';
const ASSET_VER   = '86';

/** Adresář, ve kterém web běží (funguje v kořeni i v podsložce). */
function base(): string
{
    $dir = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/'));
    return rtrim($dir, '/');
}

/** Absolutní adresa webu bez koncového lomítka. */
function site_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return ($https ? 'https' : 'http') . '://' . $host . base();
}

/** Odkaz na stránku webu: url('cenik'), url('sluzby/gel-lak'). */
function url(string $path = ''): string
{
    return base() . '/' . ltrim($path, '/');
}

/** Odkaz na soubor v assets. */
function asset(string $path): string
{
    return base() . '/assets/' . ltrim($path, '/');
}

/** Odkaz na obrázek v assets/img. */
function img(string $path): string
{
    return asset('img/' . $path);
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/**
 * E-mail, na který chodí rezervace z formuláře.
 * Pokud je prázdný, rezervace se ukládají do souboru data/rezervace.log.
 */
const RESERVATION_EMAIL = '';
