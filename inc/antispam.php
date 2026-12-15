<?php
/**
 * Ochrana formulářů proti spamu, bez captchy:
 *  1. CSRF token v session
 *  2. skryté pole (honeypot), které vyplní jen robot
 *  3. minimální čas vyplňování
 *  4. limit počtu odeslání z jedné IP adresy
 *  5. odmítnutí zpráv plných odkazů
 */
require_once __DIR__ . '/store.php';

function session_boot(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) return;
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'secure' => $https, 'path' => '/']);
    session_start();
}

/** Skrytá pole do formuláře. */
function spam_fields(string $form): string
{
    session_boot();
    $_SESSION['form'][$form]['token'] ??= bin2hex(random_bytes(16));
    $_SESSION['form'][$form]['start'] ??= time();
    return '<input type="hidden" name="token" value="' . $_SESSION['form'][$form]['token'] . '">'
        . '<div class="hp" aria-hidden="true"><label>Web <input type="text" name="web" tabindex="-1" autocomplete="off"></label></div>';
}

function client_bucket(string $name): string
{
    return $name . ':' . substr(hash('sha256', $_SERVER['REMOTE_ADDR'] ?? ''), 0, 24);
}

function hits_count(string $bucket, int $window): int
{
    $q = db()->prepare('SELECT COUNT(*) FROM hits WHERE bucket = ? AND at > ?');
    $q->execute([$bucket, time() - $window]);
    return (int) $q->fetchColumn();
}

function hits_add(string $bucket): void
{
    db()->prepare('INSERT INTO hits (bucket, at) VALUES (?, ?)')->execute([$bucket, time()]);
    db()->prepare('DELETE FROM hits WHERE at < ?')->execute([time() - 86400]);
}

/**
 * Zkontroluje odeslaný formulář. Vrátí text chyby, nebo null, když je vše v pořádku.
 * @param string $freeText text, ve kterém se hlídají odkazy
 */
function spam_check(string $form, string $freeText = '', int $perHour = 5): ?string
{
    session_boot();
    $s = $_SESSION['form'][$form] ?? null;
    if (!$s || !is_string($_POST['token'] ?? null) || !hash_equals($s['token'], $_POST['token'])) {
        return 'Platnost formuláře vypršela. Zkuste to prosím znovu.';
    }
    if (($_POST['web'] ?? '') !== '' || time() - $s['start'] < 3) {
        return 'Odeslání se nezdařilo, zkuste to prosím za chvíli znovu.';
    }
    if (preg_match_all('~https?://|www\.|\[url|<a\s~i', $freeText) > 1) {
        return 'Zpráva obsahuje příliš mnoho odkazů. Odstraňte je prosím.';
    }
    if (hits_count(client_bucket($form), 3600) >= $perHour) {
        return 'Odeslali jste už několik formulářů. Zkuste to prosím později nebo zavolejte.';
    }
    return null;
}

/** Po úspěšném odeslání. */
function spam_done(string $form): void
{
    hits_add(client_bucket($form));
    unset($_SESSION['form'][$form]);
}
