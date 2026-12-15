<?php
/**
 * Úložiště webu.
 *  - data/content.json    … obsah upravený v adminu (texty, ceník, služby, galerie, nastavení)
 *  - data/private.json    … hesla k e-mailu a SMS bráně
 *  - data/app.sqlite      … rezervace, poukazy, zprávy
 * Složka data/ je z webu zablokovaná (.htaccess) a není v gitu.
 */

function data_dir(): string
{
    static $dir = null;
    if ($dir === null) {
        $dir = rtrim(getenv('JANA_DATA') ?: dirname(__DIR__) . '/data', '/\\');
        if (!is_dir($dir)) @mkdir($dir, 0755, true);
        if (!is_file($dir . '/.htaccess')) @file_put_contents($dir . '/.htaccess', "Require all denied\n");
    }
    return $dir;
}

function json_read(string $file): array
{
    $path = data_dir() . '/' . $file;
    if (!is_file($path)) return [];
    $d = json_decode((string) file_get_contents($path), true);
    return is_array($d) ? $d : [];
}

function json_write(string $file, array $data): bool
{
    $path = data_dir() . '/' . $file;
    $tmp  = $path . '.' . bin2hex(random_bytes(4)) . '.tmp';
    $json = json_encode($data, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
    if ($json === false || file_put_contents($tmp, $json, LOCK_EX) === false) return false;
    if (@rename($tmp, $path)) return true;
    $ok = @copy($tmp, $path);
    @unlink($tmp);
    return $ok;
}

/** Obsah upravený v adminu: sekce => hodnota. */
function content_all(bool $fresh = false): array
{
    static $c = null;
    if ($c === null || $fresh) $c = json_read('content.json');
    return $c;
}

function content(string $key, mixed $default = null): mixed
{
    return content_all()[$key] ?? $default;
}

/** Uloží jednu sekci obsahu (předchozí stav se zálohuje). Hodnota null = návrat k původnímu obsahu. */
function content_save(string $key, mixed $value): bool
{
    $all  = content_all(true);
    $path = data_dir() . '/content.json';
    if (is_file($path)) {
        $bdir = data_dir() . '/backups';
        if (!is_dir($bdir)) @mkdir($bdir, 0755);
        @copy($path, $bdir . '/content-' . date('Ymd-His') . '-' . bin2hex(random_bytes(2)) . '.json');
        $old = glob($bdir . '/content-*.json') ?: [];
        sort($old);
        foreach (array_slice($old, 0, max(0, count($old) - 40)) as $f) @unlink($f);
    }
    if ($value === null) unset($all[$key]); else $all[$key] = $value;
    $ok = json_write('content.json', $all);
    content_all(true);
    return $ok;
}

function private_get(): array
{
    return json_read('private.json');
}

function private_save(array $patch): bool
{
    return json_write('private.json', array_replace(private_get(), $patch));
}

function db(): PDO
{
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO('sqlite:' . data_dir() . '/app.sqlite', null, null, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo->exec('PRAGMA busy_timeout = 5000');
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS bookings (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            token      TEXT NOT NULL UNIQUE,
            status     TEXT NOT NULL,               -- ceka, potvrzeno, zruseno, hotovo, neprisla, blokace
            source     TEXT NOT NULL DEFAULT 'web', -- web, admin
            day        TEXT NOT NULL,               -- YYYY-MM-DD
            start_min  INTEGER NOT NULL,            -- minuty od půlnoci
            duration   INTEGER NOT NULL,
            services   TEXT NOT NULL DEFAULT '[]',
            price      INTEGER NOT NULL DEFAULT 0,
            price_from INTEGER NOT NULL DEFAULT 0,
            name       TEXT NOT NULL DEFAULT '',
            phone      TEXT NOT NULL DEFAULT '',
            email      TEXT NOT NULL DEFAULT '',
            note       TEXT NOT NULL DEFAULT '',
            admin_note TEXT NOT NULL DEFAULT '',
            created_at TEXT NOT NULL
        );
        CREATE INDEX IF NOT EXISTS bookings_day ON bookings (day, status);
        CREATE TABLE IF NOT EXISTS vouchers (
            id          INTEGER PRIMARY KEY AUTOINCREMENT,
            code        TEXT NOT NULL UNIQUE,
            token       TEXT NOT NULL UNIQUE,
            status      TEXT NOT NULL,              -- nezaplaceno, zaplaceno, uplatneno, zruseno
            amount      INTEGER NOT NULL,
            recipient   TEXT NOT NULL DEFAULT '',
            sender      TEXT NOT NULL DEFAULT '',
            message     TEXT NOT NULL DEFAULT '',
            theme       TEXT NOT NULL DEFAULT 'dark',
            buyer_name  TEXT NOT NULL DEFAULT '',
            buyer_email TEXT NOT NULL DEFAULT '',
            buyer_phone TEXT NOT NULL DEFAULT '',
            valid_until TEXT NOT NULL,
            created_at  TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS messages (
            id         INTEGER PRIMARY KEY AUTOINCREMENT,
            name       TEXT NOT NULL,
            contact    TEXT NOT NULL,
            body       TEXT NOT NULL,
            is_read    INTEGER NOT NULL DEFAULT 0,
            created_at TEXT NOT NULL
        );
        CREATE TABLE IF NOT EXISTS hits (
            bucket TEXT NOT NULL,
            at     INTEGER NOT NULL
        );
        CREATE INDEX IF NOT EXISTS hits_bucket ON hits (bucket, at);
    ");
    return $pdo;
}
