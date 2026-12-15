<?php
/**
 * SMS přes TopSMS (https://www.topsms.cz). Zapíná se v adminu (SMS), ve výchozím stavu vypnuto.
 */
require_once __DIR__ . '/config.php';

const SMS_TEMPLATES = [
    'confirmed' => ['Termín potvrzen', 'Pedikura JANA: termin {datum} v {cas} je potvrzeny. Tel. {telefon}'],
    'moved'     => ['Termín přesunut', 'Pedikura JANA: novy termin {datum} v {cas}. Tel. {telefon}'],
    'cancelled' => ['Termín zrušen', 'Pedikura JANA: termin {datum} v {cas} je zruseny. Tel. {telefon}'],
];

function sms_settings(): array
{
    return array_replace(['enabled' => false, 'client_id' => '', 'secret' => '', 'sender' => '', 'texts' => []], (array) (private_get()['sms'] ?? []));
}

/** Číslo v mezinárodním tvaru (+420…, +421…), nebo null. */
function sms_normalize_phone(string $phone): ?string
{
    $p = preg_replace('/[\s().\/-]+/', '', trim($phone)) ?? '';
    if (str_starts_with($p, '00')) $p = '+' . substr($p, 2);
    if (!str_starts_with($p, '+')) {
        if (preg_match('/^[2-9]\d{8}$/', $p)) $p = '+420' . $p;
        elseif (preg_match('/^0(9\d{8})$/', $p, $m)) $p = '+421' . $m[1];
        elseif (preg_match('/^42[01]\d{9}$/', $p)) $p = '+' . $p;
        else return null;
    }
    return preg_match('/^\+\d{9,14}$/', $p) ? $p : null;
}

/** @return array{0:bool,1:string} [úspěch, popis chyby] */
function sms_send(string $phone, string $text): array
{
    $c = sms_settings();
    if ($c['client_id'] === '' || $c['secret'] === '') return [false, 'Nejsou vyplněné přístupové údaje k TopSMS.'];
    $to = sms_normalize_phone($phone);
    if ($to === null) return [false, 'Telefonní číslo se nepodařilo přečíst.'];
    $body = ['to' => $to, 'text' => $text];
    if ($c['sender'] !== '') $body['from'] = $c['sender'];
    $ch = curl_init('https://www.topsms.cz/api/sms/send');
    curl_setopt_array($ch, [
        CURLOPT_POST           => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 15,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json', 'Authorization: Bearer ' . $c['client_id'] . ':' . $c['secret']],
        CURLOPT_POSTFIELDS     => json_encode($body, JSON_UNESCAPED_UNICODE),
    ]);
    $out  = curl_exec($ch);
    $code = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $err  = curl_error($ch);
    if ($code >= 200 && $code < 300) return [true, ''];
    $j   = is_string($out) ? json_decode($out, true) : null;
    $msg = is_array($j) && !empty($j['error']) ? (is_string($j['error']) ? $j['error'] : json_encode($j['error'], JSON_UNESCAPED_UNICODE)) : ($err ?: "HTTP $code");
    error_log('SMS: ' . $msg);
    return [false, $msg];
}

/** Automatická SMS k rezervaci. Když jsou SMS vypnuté, nic se neděje. */
function sms_booking(string $kind, array $b): void
{
    $c = sms_settings();
    if (!$c['enabled'] || $b['phone'] === '') return;
    $tpl = ($c['texts'][$kind] ?? '') !== '' ? $c['texts'][$kind] : SMS_TEMPLATES[$kind][1];
    sms_send($b['phone'], strtr($tpl, [
        '{datum}'   => date('j.n.', strtotime($b['day'])),
        '{cas}'     => sprintf('%d:%02d', intdiv((int) $b['start_min'], 60), $b['start_min'] % 60),
        '{telefon}' => PHONE_LINK,
    ]));
}
