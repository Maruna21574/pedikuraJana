<?php
/** Hotový dárkový poukaz: zobrazení, stažení (PDF / PNG) a tisk. Dostupné jen přes tajný odkaz. */
require_once __DIR__ . '/inc/voucher.php';
require_once __DIR__ . '/inc/components.php';

$token = is_string($_GET['t'] ?? null) ? $_GET['t'] : '';
$v = preg_match('/^[a-f0-9]{40}$/', $token) ? voucher_by_token($token) : null;
$visible = $v && $v['status'] !== 'zruseno' && ($v['status'] !== 'nezaplaceno' || voucher_settings()['auto_send']);

if (!$visible) http_response_code(404);
$page = ['title' => 'Dárkový poukaz', 'path' => 'poukaz', 'noindex' => true, 'nocta' => true];
require __DIR__ . '/inc/header.php';
page_head('Dárkový poukaz', 'Váš dárkový *poukaz*');
?>

<section class="block rz-block">
    <div class="wrap">
    <?php if (!$visible): ?>
        <div class="rz-done">
            <h2>Poukaz není k dispozici</h2>
            <p>Odkaz je neplatný, poukaz byl zrušen nebo ještě čeká na platbu. Kdyby něco, zavolejte na <a href="tel:<?= e(PHONE_LINK) ?>"><?= e(PHONE) ?></a>.</p>
        </div>
    <?php else:
        $data = [
            'code' => $v['code'], 'amount' => voucher_money((int) $v['amount']), 'recipient' => $v['recipient'],
            'sender' => $v['sender'], 'message' => $v['message'], 'theme' => $v['theme'],
            'valid' => date('j. n. Y', strtotime($v['valid_until'])),
            'phone' => PHONE, 'email' => EMAIL, 'address' => ADDRESS_1 . ', ' . ADDRESS_2,
            'logo' => img('logo/logo.jpg'), 'used' => $v['status'] === 'uplatneno',
        ]; ?>
        <div class="pk" data-pk="<?= e(json_encode($data, JSON_UNESCAPED_UNICODE)) ?>">
            <?php if (isset($_GET['novy'])): ?>
                <p class="pk__ok" role="status">Děkuji za objednávku! Poukaz je hotový a odkaz na něj jsem poslala i na <strong><?= e($v['buyer_email']) ?></strong>.</p>
            <?php endif; ?>
            <?php if ($v['status'] === 'uplatneno'): ?><p class="pk__ok">Tento poukaz už byl uplatněn.</p><?php endif; ?>
            <canvas class="pk__canvas" width="1600" height="2200" role="img" aria-label="Dárkový poukaz <?= e($v['code']) ?> na <?= e(voucher_money((int) $v['amount'])) ?>"></canvas>
            <div class="btn-row rz-center pk__actions">
                <button type="button" class="btn btn--solid" data-pk-pdf><span>Stáhnout PDF</span></button>
                <button type="button" class="btn btn--outline" data-pk-png><span>Stáhnout obrázek</span></button>
                <button type="button" class="btn btn--outline" data-pk-print><span>Vytisknout</span></button>
            </div>
            <dl class="rz-facts">
                <?php foreach (voucher_rows($v) as $k => $val): if ($val === '') continue; ?>
                    <div><dt><?= e($k) ?></dt><dd><?= nl2br(e($val)) ?></dd></div>
                <?php endforeach; ?>
            </dl>
        </div>
        <script src="<?= e(asset('js/poukaz.js?v=' . ASSET_VER)) ?>" defer></script>
    <?php endif; ?>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
