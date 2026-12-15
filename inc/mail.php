<?php
/**
 * E-maily webu: šablony s logem, odesílání přes SMTP (nastavuje se v adminu) nebo funkcí mail().
 */
require_once __DIR__ . '/config.php';

/** id => [název v adminu, komu chodí, předmět, text]. Zástupné značky se doplní samy. */
const MAIL_TEMPLATES = [
    'booking_client_confirmed' => ['Rezervace potvrzena', 'klientce', 'Váš termín je rezervovaný: {datum} v {cas}',
        "Dobrý den, {jmeno},\n\nděkuji za rezervaci. Váš termín je potvrzený, těším se na vás.\n\nKdyby se vám to nehodilo, dejte mi prosím vědět co nejdříve na {telefon} nebo termín zrušte tlačítkem níže.\n\nS pozdravem,\nJana"],
    'booking_client_pending'   => ['Rezervace čeká na potvrzení', 'klientce', 'Přijala jsem vaši rezervaci: {datum} v {cas}',
        "Dobrý den, {jmeno},\n\nděkuji za rezervaci. Termín je pro vás předběžně držený, ještě vám ho potvrdím e-mailem nebo telefonicky.\n\nS pozdravem,\nJana"],
    'booking_client_moved'     => ['Termín přesunut', 'klientce', 'Změna termínu: {datum} v {cas}',
        "Dobrý den, {jmeno},\n\nváš termín byl změněn. Nové údaje najdete níže. Pokud vám nevyhovuje, ozvěte se prosím na {telefon}.\n\nS pozdravem,\nJana"],
    'booking_client_cancelled' => ['Rezervace zrušena', 'klientce', 'Zrušená rezervace: {datum} v {cas}',
        "Dobrý den, {jmeno},\n\nrezervace níže byla zrušena. Nový termín si můžete kdykoli vybrat na webu nebo mi zavolat na {telefon}.\n\nS pozdravem,\nJana"],
    'booking_admin_new'        => ['Nová rezervace', 'vám', 'Nová rezervace: {jmeno}, {datum} v {cas}',
        "Přišla nová rezervace z webu."],
    'booking_admin_cancelled'  => ['Klientka zrušila termín', 'vám', 'Zrušený termín: {jmeno}, {datum} v {cas}',
        "Klientka zrušila svůj termín přes odkaz v e-mailu. Čas je znovu volný."],
    'voucher_client'           => ['Dárkový poukaz', 'kupující', 'Váš dárkový poukaz {kod}',
        "Dobrý den, {jmeno},\n\nděkuji za objednávku dárkového poukazu. Tlačítkem níže poukaz otevřete, stáhnete jako PDF nebo obrázek a můžete ho i vytisknout.\n\n{platba}\n\nS pozdravem,\nJana"],
    'voucher_client_pending'   => ['Objednávka poukazu (čeká na platbu)', 'kupující', 'Objednávka dárkového poukazu {kod}',
        "Dobrý den, {jmeno},\n\nděkuji za objednávku dárkového poukazu. Jakmile přijmu platbu, pošlu vám poukaz na tento e-mail.\n\n{platba}\n\nS pozdravem,\nJana"],
    'voucher_admin_new'        => ['Nová objednávka poukazu', 'vám', 'Nový poukaz {kod} na {castka}',
        "Přišla nová objednávka dárkového poukazu."],
    'contact_admin'            => ['Zpráva z kontaktního formuláře', 'vám', 'Zpráva z webu: {jmeno}',
        "Někdo vám napsal přes kontaktní formulář."],
    'contact_client'           => ['Potvrzení zprávy', 'pisateli (pokud uvedl e-mail)', 'Vaše zpráva dorazila',
        "Dobrý den,\n\nděkuji za zprávu, ozvu se vám co nejdříve. Pokud to spěchá, zavolejte na {telefon}.\n\nS pozdravem,\nJana"],
];

function mail_settings(): array
{
    return array_replace([
        'notify_to' => 'rezervacie@pedikurajana.com', 'from' => 'rezervacie@pedikurajana.com', 'host' => '', 'port' => 465, 'user' => '', 'pass' => '',
    ], (array) (private_get()['mail'] ?? []));
}

function mail_template(string $id): array
{
    $own = content('mails', [])[$id] ?? [];
    return [
        ($own['subject'] ?? '') !== '' ? $own['subject'] : MAIL_TEMPLATES[$id][2],
        ($own['body'] ?? '') !== '' ? $own['body'] : MAIL_TEMPLATES[$id][3],
    ];
}

/** Adresu a telefon v už escapovaném textu obalí vlastním odkazem, jinak z nich poštovní aplikace udělá modré odkazy. */
function mail_links(string $html, string $color): string
{
    $a = static fn (string $href, string $label): string => '<a href="' . e($href) . '" style="color:' . $color . ';text-decoration:none">' . $label . '</a>';
    $addr = e(ADDRESS_1 . ', ' . ADDRESS_2);
    return strtr($html, [
        $addr    => $a('https://www.google.com/maps/search/?api=1&query=' . rawurlencode(ADDRESS_1 . ', ' . ADDRESS_2), $addr),
        e(PHONE) => $a('tel:' . PHONE_LINK, e(PHONE)),
    ]);
}

/** Celý HTML e-mail s logem v hlavičce a kontakty v patičce. */
function mail_html(string $text, array $rows, ?array $button): string
{
    $url = site_url();
    $body = '';
    foreach (preg_split('/\n\s*\n/', trim(str_replace("\r\n", "\n", $text))) ?: [] as $p) {
        if (trim($p) === '') continue;
        $body .= '<p style="margin:0 0 16px">' . nl2br(mail_links(e(trim($p)), '#3B3631'), false) . '</p>';
    }
    if ($rows) {
        $body .= '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:8px 0 22px;background:#FAF8F5;border:1px solid #EEE8DF;border-radius:14px">';
        $first = true;
        foreach ($rows as $label => $value) {
            if ((string) $value === '') continue;
            $b = $first ? '' : 'border-top:1px solid #EEE8DF;';
            $first = false;
            $body .= '<tr><td valign="top" style="' . $b . 'padding:11px 16px;width:34%;font-size:12px;letter-spacing:1px;text-transform:uppercase;color:#6B5D4D">' . e((string) $label)
                . '</td><td valign="top" style="' . $b . 'padding:11px 16px 11px 0;color:#3B3631">' . nl2br(mail_links(e((string) $value), '#3B3631'), false) . '</td></tr>';
        }
        $body .= '</table>';
    }
    if ($button) {
        $body .= '<p style="margin:6px 0 10px;text-align:center"><a href="' . e($button[1]) . '" style="display:inline-block;background:#3B3631;color:#ffffff;text-decoration:none;padding:13px 28px;border-radius:999px;font-size:13px;letter-spacing:1.5px;text-transform:uppercase">' . e($button[0]) . '</a></p>';
    }
    return '<!doctype html><html lang="cs"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"></head>'
        . '<body style="margin:0;padding:0;background:#F1ECE4">'
        . '<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="background:#F1ECE4"><tr><td align="center" style="padding:28px 12px">'
        . '<table role="presentation" width="580" cellpadding="0" cellspacing="0" style="width:100%;max-width:580px;background:#ffffff;border-radius:22px;overflow:hidden;font-family:Helvetica,Arial,sans-serif;color:#5F5850;font-size:16px;line-height:1.6">'
        . '<tr><td align="center" style="padding:30px 20px 8px"><a href="' . e($url . '/') . '"><img src="' . e($url . '/assets/img/logo/logo.jpg') . '" width="124" height="124" alt="JANA – Přístrojová pedikúra" style="display:block;border:0;border-radius:50%;color:#3B3631"></a></td></tr>'
        . '<tr><td align="center" style="padding:0 20px"><div style="width:64px;height:1px;background:#B8A590;margin:10px auto"></div></td></tr>'
        . '<tr><td style="padding:16px 32px 28px">' . $body . '</td></tr>'
        . '<tr><td align="center" style="padding:20px 28px;background:#4A443D;font-size:13px;line-height:1.7;color:#DDD0BF">'
        . '<strong style="color:#ffffff">JANA – Přístrojová pedikúra</strong><br>' . mail_links(e(ADDRESS_1 . ', ' . ADDRESS_2), '#DDD0BF') . '<br>'
        . '<a href="tel:' . e(PHONE_LINK) . '" style="color:#DDD0BF;text-decoration:none">' . e(PHONE) . '</a> · <a href="mailto:' . e(EMAIL) . '" style="color:#DDD0BF;text-decoration:none">' . e(EMAIL) . '</a>'
        . '</td></tr></table></td></tr></table></body></html>';
}

/**
 * Pošle e-mail podle šablony.
 * @param array<string,string> $vars   hodnoty značek bez závorek: ['jmeno' => 'Eva']
 * @param array<string,string> $rows   řádky přehledové tabulky
 * @param array{0:string,1:string}|null $button [text, odkaz]
 */
function send_template(string $id, string $to, array $vars, array $rows = [], ?array $button = null, string $replyTo = ''): bool
{
    if (!filter_var($to, FILTER_VALIDATE_EMAIL)) return false;
    [$subject, $text] = mail_template($id);
    $map = ['{telefon}' => PHONE];
    foreach ($vars as $k => $v) $map['{' . $k . '}'] = $v;
    return send_mail($to, strtr($subject, $map), strtr($text, $map), $rows, $button, $replyTo);
}

function send_mail(string $to, string $subject, string $text, array $rows = [], ?array $button = null, string $replyTo = ''): bool
{
    $cfg   = mail_settings();
    $clean = static fn (string $v): string => trim(str_replace(["\r", "\n"], ' ', $v));
    $to    = $clean($to);
    $from  = $clean($cfg['from'] ?: EMAIL);

    $plain = $text . "\n";
    foreach ($rows as $k => $v) if ((string) $v !== '') $plain .= "\n$k: $v";
    if ($button) $plain .= "\n\n{$button[0]}: {$button[1]}";
    $plain .= "\n\n--\n" . SITE_NAME . "\n" . ADDRESS_1 . ', ' . ADDRESS_2 . "\n" . PHONE;

    $b    = 'jana-' . bin2hex(random_bytes(12));
    $part = static fn (string $mime, string $data): string => "--$b\r\nContent-Type: $mime; charset=UTF-8\r\nContent-Transfer-Encoding: base64\r\n\r\n" . chunk_split(base64_encode($data));
    $body = $part('text/plain', $plain) . $part('text/html', mail_html($text, $rows, $button)) . "--$b--\r\n";

    $subj = '=?UTF-8?B?' . base64_encode($clean($subject)) . '?=';
    $headers = [
        'From'         => '=?UTF-8?B?' . base64_encode(SITE_NAME) . '?= <' . $from . '>',
        'MIME-Version' => '1.0',
        'Content-Type' => 'multipart/alternative; boundary="' . $b . '"',
    ];
    if ($replyTo !== '' && filter_var($replyTo, FILTER_VALIDATE_EMAIL)) $headers['Reply-To'] = $replyTo;

    // Zkušební provoz: e-maily se místo odeslání uloží do složky.
    if ($dir = getenv('JANA_MAIL_DIR')) {
        return file_put_contents($dir . '/' . microtime(true) . '-' . preg_replace('/[^a-z0-9@.]/i', '_', $to) . '.html',
            "<!-- To: $to | Subject: " . e($subject) . " -->\n" . mail_html($text, $rows, $button)) !== false;
    }

    try {
        if ($cfg['host'] !== '' && $cfg['user'] !== '' && $cfg['pass'] !== '') {
            smtp_send($cfg, $from, $to, $subj, $body, $headers);
            return true;
        }
        return @mail($to, $subj, $body, $headers);
    } catch (Throwable $ex) {
        error_log('E-mail: ' . $ex->getMessage());
        $GLOBALS['mail_error'] = $ex->getMessage();
        return false;
    }
}

function smtp_send(array $cfg, string $from, string $to, string $subject, string $body, array $headers): void
{
    $domain = substr((string) strrchr($from, '@'), 1) ?: 'localhost';
    $data = 'Date: ' . date(DATE_RFC2822) . "\r\nMessage-ID: <" . bin2hex(random_bytes(16)) . "@$domain>\r\nTo: $to\r\nSubject: $subject\r\n";
    foreach ($headers as $k => $v) $data .= "$k: $v\r\n";
    $data .= "\r\n" . $body;

    $host = (string) $cfg['host'];
    $port = (int) $cfg['port'];
    $s = @fsockopen(($port === 465 ? 'ssl://' : '') . $host, $port, $errno, $error, 10);
    if (!$s) throw new RuntimeException("server $host:$port neodpovídá ($error)");
    stream_set_timeout($s, 10);

    $talk = static function (?string $cmd, int $expect, string $what) use ($s): string {
        if ($cmd !== null) fwrite($s, $cmd . "\r\n");
        $reply = '';
        while (($line = fgets($s, 1024)) !== false) {
            $reply .= $line;
            if (substr($line, 3, 1) !== '-') break;
        }
        if ((int) substr($reply, 0, 3) !== $expect) throw new RuntimeException("$what: " . trim($reply));
        return $reply;
    };

    try {
        $talk(null, 220, 'spojení');
        $ehlo = $talk("EHLO $domain", 250, 'EHLO');
        if ($port !== 465 && !in_array($host, ['127.0.0.1', 'localhost'], true)) {
            if (!str_contains($ehlo, 'STARTTLS')) throw new RuntimeException('server nenabízí šifrování');
            $talk('STARTTLS', 220, 'STARTTLS');
            if (!stream_socket_enable_crypto($s, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) throw new RuntimeException('šifrování selhalo');
            $talk("EHLO $domain", 250, 'EHLO');
        }
        $talk('AUTH LOGIN', 334, 'přihlášení');
        $talk(base64_encode((string) $cfg['user']), 334, 'přihlášení');
        $talk(base64_encode((string) $cfg['pass']), 235, 'nesprávné jméno nebo heslo');
        $talk("MAIL FROM:<$from>", 250, 'odesílatel');
        $talk("RCPT TO:<$to>", 250, 'příjemce');
        $talk('DATA', 354, 'DATA');
        $talk(rtrim($data) . "\r\n.", 250, 'zpráva');
        fwrite($s, "QUIT\r\n");
    } finally {
        fclose($s);
    }
}
