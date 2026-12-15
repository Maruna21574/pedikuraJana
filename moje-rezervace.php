<?php
/** Stránka z odkazu v e-mailu: klientka si zobrazí nebo zruší svůj termín. */
require_once __DIR__ . '/inc/booking.php';
require_once __DIR__ . '/inc/components.php';

$token = is_string($_GET['t'] ?? null) ? $_GET['t'] : '';
$b = preg_match('/^[a-f0-9]{40}$/', $token) ? booking_by_token($token) : null;
$active = $b && in_array($b['status'], ['ceka', 'potvrzeno'], true)
    && strtotime($b['day'] . ' ' . min_to_hm((int) $b['start_min'])) > time();

if ($active && $_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['akce'] ?? '') === 'zrusit') {
    $q = db()->prepare("UPDATE bookings SET status = 'zruseno' WHERE id = ? AND status IN ('ceka','potvrzeno')");
    $q->execute([$b['id']]);
    if ($q->rowCount()) booking_notify(booking_get((int) $b['id']), 'client_cancelled');
    header('Location: ' . url('moje-rezervace') . '?t=' . $token);
    exit;
}

if (!$b) http_response_code(404);
$page = ['title' => 'Moje rezervace', 'path' => 'moje-rezervace', 'noindex' => true, 'nocta' => true];
require __DIR__ . '/inc/header.php';
page_head('Rezervace', 'Moje *rezervace*');
?>

<section class="block rz-block">
    <div class="wrap">
        <div class="rz-done">
        <?php if (!$b): ?>
            <h2>Rezervaci jsem nenašla</h2>
            <p>Odkaz je neplatný. Pokud si nejste jistá svým termínem, zavolejte na <a href="tel:<?= e(PHONE_LINK) ?>"><?= e(PHONE) ?></a>.</p>
        <?php else: ?>
            <p class="rz-badge rz-badge--<?= e($b['status']) ?>"><?= e(STATUS_LABELS[$b['status']] ?? $b['status']) ?></p>
            <h2><?= e($b['name']) ?></h2>
            <dl class="rz-facts">
                <?php foreach (booking_rows($b) as $k => $v): ?>
                    <div><dt><?= e($k) ?></dt><dd><?= nl2br(e($v)) ?></dd></div>
                <?php endforeach; ?>
            </dl>
            <?php if ($active): ?>
                <form method="post" onsubmit="return confirm('Opravdu chcete termín zrušit?')">
                    <input type="hidden" name="akce" value="zrusit">
                    <div class="btn-row rz-center"><button class="btn btn--outline" type="submit"><span>Zrušit termín</span></button></div>
                </form>
            <?php else: ?>
                <div class="btn-row rz-center"><a class="btn btn--solid" href="<?= e(url('rezervace')) ?>"><span>Vybrat nový termín</span></a></div>
            <?php endif; ?>
        <?php endif; ?>
        </div>
    </div>
</section>

<?php require __DIR__ . '/inc/footer.php'; ?>
