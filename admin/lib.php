<?php
/**
 * Společné funkce administrace: přihlášení, CSRF, nahrávání souborů, prvky formulářů.
 */
require_once __DIR__ . '/../inc/booking.php';
require_once __DIR__ . '/../inc/voucher.php';
require_once __DIR__ . '/../inc/antispam.php';
require_once __DIR__ . '/../inc/gallery.php';
require_once __DIR__ . '/../inc/seo.php';
require_once __DIR__ . '/../inc/components.php';

session_boot();
header('X-Robots-Tag: noindex, nofollow');
header('Cache-Control: no-store');

function admin_account(): array
{
    return json_read('admin.json');
}

function admin_logged(): bool
{
    if (empty($_SESSION['admin']) || time() - ($_SESSION['admin_seen'] ?? 0) > 4 * 3600) return false;
    // změna hesla odhlásí ostatní přihlášená zařízení
    if (!hash_equals(hash('sha256', (string) (admin_account()['hash'] ?? '')), (string) $_SESSION['admin'])) return false;
    $_SESSION['admin_seen'] = time();
    return true;
}

function admin_sign_in(): void
{
    session_regenerate_id(true);
    $_SESSION['admin']      = hash('sha256', (string) admin_account()['hash']);
    $_SESSION['admin_seen'] = time();
    $_SESSION['csrf']       = bin2hex(random_bytes(16));
}

function csrf(): string
{
    $_SESSION['csrf'] ??= bin2hex(random_bytes(16));
    return '<input type="hidden" name="csrf" value="' . $_SESSION['csrf'] . '">';
}

function csrf_check(): void
{
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals((string) ($_SESSION['csrf'] ?? ''), $_POST['csrf'])) {
        http_response_code(400);
        exit('Platnost formuláře vypršela (nebo byl soubor příliš velký). Vraťte se zpět a zkuste to znovu.');
    }
}

function go(string $query, string $msg = '', bool $ok = true): never
{
    if ($msg !== '') $_SESSION['flash'] = [$ok, $msg];
    header('Location: ' . url('admin/') . ($query !== '' ? '?' . $query : ''));
    exit;
}

function post(string $k, int $max = 5000): string
{
    $v = $_POST[$k] ?? '';
    return is_string($v) ? mb_substr(trim(str_replace("\r\n", "\n", $v)), 0, $max) : '';
}

/** Nahrané soubory z pole formuláře (i multiple) jako seznam. */
function uploaded(string $field): array
{
    $f = $_FILES[$field] ?? null;
    if (!$f) return [];
    $out = [];
    foreach ((array) $f['name'] as $i => $name) {
        $err = ((array) $f['error'])[$i];
        if ($err === UPLOAD_ERR_NO_FILE) continue;
        if ($err !== UPLOAD_ERR_OK) throw new RuntimeException('Soubor „' . $name . '“ se nepodařilo nahrát (pravděpodobně je příliš velký).');
        $out[] = ['name' => $name, 'tmp' => ((array) $f['tmp_name'])[$i]];
    }
    return $out;
}

/** Uloží fotku (překóduje ji na JPG, otočí podle EXIF, vytvoří zmenšeninu). Vrátí cestu v assets/img. */
function save_photo(array $file): string
{
    @ini_set('memory_limit', '512M'); // fotka z telefonu má po rozbalení i přes 200 MB
    $raw = is_uploaded_file($file['tmp']) ? (string) file_get_contents($file['tmp']) : '';
    $im  = $raw !== '' ? @imagecreatefromstring($raw) : false;
    if (!$im) throw new RuntimeException('Soubor „' . $file['name'] . '“ není fotka ve formátu JPG, PNG nebo WebP.');
    $o = function_exists('exif_read_data') ? (int) (@exif_read_data($file['tmp'])['Orientation'] ?? 1) : 1;
    $angle = [3 => 180, 6 => -90, 8 => 90][$o] ?? 0;
    if ($angle) $im = imagerotate($im, $angle, 0);

    $root = dirname(__DIR__) . '/assets/img/';
    $rel  = 'uploads/' . date('Ym') . '-' . bin2hex(random_bytes(6)) . '.jpg';
    foreach ([[$rel, 1600], ['thumbs/' . $rel, 640]] as [$path, $max]) {
        $dir = dirname($root . $path);
        if (!is_dir($dir) && !@mkdir($dir, 0755, true)) throw new RuntimeException('Nelze zapisovat do složky assets/img/uploads.');
        $w = imagesx($im);
        $h = imagesy($im);
        $s = min(1, $max / max($w, $h));
        $dst = imagecreatetruecolor((int) ($w * $s), (int) ($h * $s));
        imagefill($dst, 0, 0, imagecolorallocate($dst, 255, 255, 255));
        imagecopyresampled($dst, $im, 0, 0, 0, 0, imagesx($dst), imagesy($dst), $w, $h);
        if (!imagejpeg($dst, $root . $path, 84)) throw new RuntimeException('Fotku se nepodařilo uložit.');
    }
    return $rel;
}

/** Uloží video MP4. Vrátí cestu v assets/video. */
function save_video(array $file): string
{
    $mime = is_uploaded_file($file['tmp']) ? (string) (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp']) : '';
    if (!in_array($mime, ['video/mp4', 'video/quicktime', 'video/x-m4v'], true)) {
        throw new RuntimeException('Soubor „' . $file['name'] . '“ není video ve formátu MP4.');
    }
    $rel = 'uploads/' . date('Ym') . '-' . bin2hex(random_bytes(6)) . '.mp4';
    if (!move_uploaded_file($file['tmp'], dirname(__DIR__) . '/assets/video/' . $rel)) throw new RuntimeException('Video se nepodařilo uložit.');
    return $rel;
}

/** Uloží úvodní obrázek videa, který vytvořil prohlížeč (data URL). */
function save_poster(string $dataUrl): string
{
    if (!preg_match('#^data:image/jpeg;base64,([A-Za-z0-9+/=]+)$#', $dataUrl, $m)) return '';
    $im = @imagecreatefromstring((string) base64_decode($m[1]));
    if (!$im) return '';
    $rel = 'uploads/' . date('Ym') . '-' . bin2hex(random_bytes(6)) . '-poster.jpg';
    return imagejpeg($im, dirname(__DIR__) . '/assets/img/' . $rel, 82) ? $rel : '';
}

/** Výběr jedné fotky: náhled současné + nahrání nové. */
function photo_field(string $name, string $label, string $current): string
{
    $h = '<div class="f"><label>' . e($label) . '</label><div class="pick">';
    if ($current !== '') $h .= '<img src="' . e(thumb($current)) . '" alt="">';
    return $h . '<input type="file" name="' . e($name) . '" accept="image/jpeg,image/png,image/webp"></div></div>';
}

/** Sada fotek: současné s možností odebrat + nahrání dalších. */
function photos_field(string $name, string $label, array $current): string
{
    $h = '<div class="f"><label>' . e($label) . '</label>';
    if ($current) {
        $h .= '<div class="thumbs">';
        foreach ($current as $p) {
            $h .= '<label class="th"><img src="' . e(thumb($p)) . '" alt=""><input type="checkbox" name="' . e($name) . '_del[]" value="' . e($p) . '"><span>Odebrat</span></label>';
        }
        $h .= '</div>';
    }
    return $h . '<input type="file" name="' . e($name) . '[]" accept="image/jpeg,image/png,image/webp" multiple><small>Můžete vybrat více fotek najednou.</small></div>';
}

/** Výsledný seznam fotek po odebrání a nahrání. */
function photos_value(string $name, array $current): array
{
    $del  = (array) ($_POST[$name . '_del'] ?? []);
    $keep = array_values(array_filter($current, static fn ($p) => !in_array($p, $del, true)));
    foreach (uploaded($name) as $f) $keep[] = save_photo($f);
    return $keep;
}

function czk(int $n): string
{
    return number_format($n, 0, ',', ' ') . ' Kč';
}
