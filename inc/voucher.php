<?php
/**
 * Dárkové poukazy: unikátní kód, uložení, e-maily.
 */
require_once __DIR__ . '/data.php';
require_once __DIR__ . '/mail.php';

const VOUCHER_STATUS = [
    'nezaplaceno' => 'Nezaplacený',
    'zaplaceno'   => 'Zaplacený',
    'uplatneno'   => 'Uplatněný',
    'zruseno'     => 'Zrušený',
];
const VOUCHER_THEMES = ['dark' => 'Tmavý', 'sand' => 'Písková', 'pearl' => 'Perlová'];

function voucher_settings(): array
{
    return array_replace([
        'amounts'      => [500, 750, 950, 1000, 1500],
        'default'      => 950,
        'auto_send'    => true,
        'valid_months' => 12,
        'payment'      => 'Poukaz uhradíte v salonu nebo po domluvě. V případě dotazů mi zavolejte.',
    ], (array) content('vouchers', []));
}

function voucher_money(int $n): string
{
    return number_format($n, 0, ',', ' ') . ' Kč';
}

/** Vytvoří poukaz s unikátním kódem (bez zaměnitelných znaků 0/O, 1/I). */
function voucher_create(array $f): array
{
    $abc = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
    $f = array_replace([
        'status' => 'nezaplaceno', 'recipient' => '', 'sender' => '', 'message' => '', 'theme' => 'dark',
        'buyer_name' => '', 'buyer_email' => '', 'buyer_phone' => '',
        'valid_until' => date('Y-m-d', strtotime('+' . (int) voucher_settings()['valid_months'] . ' months')),
        'created_at' => date('Y-m-d H:i:s'),
    ], $f);
    for ($try = 0; $try < 20; $try++) {
        $raw = '';
        for ($i = 0; $i < 8; $i++) $raw .= $abc[random_int(0, 31)];
        $row = $f + ['code' => 'JANA-' . substr($raw, 0, 4) . '-' . substr($raw, 4), 'token' => bin2hex(random_bytes(20))];
        $cols = array_keys($row);
        try {
            db()->prepare('INSERT INTO vouchers (' . implode(',', $cols) . ') VALUES (:' . implode(',:', $cols) . ')')->execute($row);
            return voucher_get((int) db()->lastInsertId());
        } catch (PDOException $ex) {
            if (!str_contains($ex->getMessage(), 'UNIQUE')) throw $ex;
        }
    }
    throw new RuntimeException('Nepodařilo se vytvořit kód poukazu.');
}

function voucher_get(int $id): ?array
{
    $q = db()->prepare('SELECT * FROM vouchers WHERE id = ?');
    $q->execute([$id]);
    return $q->fetch() ?: null;
}

function voucher_by_token(string $token): ?array
{
    $q = db()->prepare('SELECT * FROM vouchers WHERE token = ?');
    $q->execute([$token]);
    return $q->fetch() ?: null;
}

function voucher_url(array $v): string
{
    return site_url() . '/poukaz?t=' . $v['token'];
}

function voucher_rows(array $v, bool $forAdmin = false): array
{
    $rows = [
        'Kód poukazu' => $v['code'],
        'Hodnota'     => voucher_money((int) $v['amount']),
        'Pro koho'    => $v['recipient'],
        'Od koho'     => $v['sender'],
        'Věnování'    => $v['message'],
        'Platí do'    => date('j. n. Y', strtotime($v['valid_until'])),
    ];
    if ($forAdmin) $rows += ['Kupující' => $v['buyer_name'], 'E-mail' => $v['buyer_email'], 'Telefon' => $v['buyer_phone'], 'Stav' => VOUCHER_STATUS[$v['status']]];
    return $rows;
}

function voucher_vars(array $v): array
{
    return ['jmeno' => $v['buyer_name'], 'kod' => $v['code'], 'castka' => voucher_money((int) $v['amount']), 'platba' => voucher_settings()['payment']];
}

/** Pošle kupujícímu hotový poukaz (odkaz na zobrazení, stažení a tisk). */
function voucher_send(array $v): bool
{
    $vars = voucher_vars($v);
    if ($v['status'] !== 'nezaplaceno') $vars['platba'] = '';
    return send_template('voucher_client', $v['buyer_email'], $vars, voucher_rows($v), ['Otevřít a stáhnout poukaz', voucher_url($v)]);
}
