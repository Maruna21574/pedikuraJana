<?php
/**
 * Základní nastavení a pomocné funkce webu.
 * Kontaktní údaje se mění v adminu (Nastavení), níže jsou jen výchozí hodnoty.
 */
require_once __DIR__ . '/store.php';
date_default_timezone_set('Europe/Prague');

const SETTINGS_DEFAULTS = [
    'phone'          => '+420 736 247 851',
    'email'          => 'info@pedikurajana.com',
    'address_1'      => 'Náměstí Míru 336',
    'address_2'      => '436 01 Litvínov',
    'facebook'       => 'https://www.facebook.com/profile.php?id=61589177547520',
    'instagram'      => 'https://www.instagram.com/pedikura.jana',
    'google_reviews' => '',
    'operator'       => 'Jana Kešeláková',
    'company_id'     => '',
    'map_lat'        => '50.5986945',
    'map_lng'        => '13.6129561',
];

(static function (): void {
    $s = array_replace(SETTINGS_DEFAULTS, (array) content('settings', []));
    define('PHONE', $s['phone']);
    define('PHONE_LINK', preg_replace('/[^+0-9]/', '', $s['phone']));
    define('EMAIL', $s['email']);
    define('ADDRESS_1', $s['address_1']);
    define('ADDRESS_2', $s['address_2']);
    define('FACEBOOK', $s['facebook']);
    define('INSTAGRAM', $s['instagram']);
    define('GOOGLE_REVIEWS', $s['google_reviews']);
    define('OPERATOR', $s['operator']);
    define('COMPANY_ID', $s['company_id']);
    define('MAP_QUERY', $s['address_1'] . ', ' . $s['address_2']);
    define('MAP_LAT', $s['map_lat']);
    define('MAP_LNG', $s['map_lng']);
})();

const SITE_NAME  = 'JANA – Přístrojová pedikúra';
const SITE_SHORT = 'Pedikúra JANA';
const ASSET_VER  = '100';

/** Adresář, ve kterém web běží (funguje v kořeni i v podsložce). */
function base(): string
{
    $dir = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
    return preg_replace('#/admin$#', '', $dir);
}

/** Absolutní adresa webu bez koncového lomítka. */
function site_url(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    if (!preg_match('/^[a-z0-9.-]+(:\d+)?$/i', $host)) $host = 'pedikurajana.com';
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

/** Zmenšenina obrázku, pokud existuje. */
function thumb(string $path): string
{
    return img(is_file(dirname(__DIR__) . '/assets/img/thumbs/' . $path) ? 'thumbs/' . $path : $path);
}

function e(?string $s): string
{
    return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8');
}

/** Očistí vstup od značek a řídicích znaků. */
function clean(string $v, int $max): string
{
    $v = trim(strip_tags($v));
    $v = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/u', '', $v) ?? '';
    return mb_substr($v, 0, $max);
}
