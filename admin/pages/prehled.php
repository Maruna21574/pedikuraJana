<?php
defined('ASSET_VER') || exit;
$today = date('Y-m-d');
$count = static function (string $sql, array $args = []): int {
    $q = db()->prepare($sql);
    $q->execute($args);
    return (int) $q->fetchColumn();
};
$next = db()->prepare("SELECT * FROM bookings WHERE day >= ? AND status IN ('ceka','potvrzeno') ORDER BY day, start_min LIMIT 8");
$next->execute([$today]);
$next = $next->fetchAll();
$mail = mail_settings();
?>
<div class="stats">
    <a class="stat" href="?p=rezervace"><b><?= $count("SELECT COUNT(*) FROM bookings WHERE day = ? AND status IN ('ceka','potvrzeno')", [$today]) ?></b><span>termínů dnes</span></a>
    <a class="stat" href="?p=rezervace&amp;f=ceka"><b><?= $count("SELECT COUNT(*) FROM bookings WHERE status = 'ceka'") ?></b><span>čeká na potvrzení</span></a>
    <a class="stat" href="?p=poukazy"><b><?= $count("SELECT COUNT(*) FROM vouchers WHERE status = 'nezaplaceno'") ?></b><span>nezaplacených poukazů</span></a>
    <a class="stat" href="?p=zpravy"><b><?= $count('SELECT COUNT(*) FROM messages WHERE is_read = 0') ?></b><span>nepřečtených zpráv</span></a>
</div>

<?php if ($mail['pass'] === ''): ?>
    <div class="flash flash--bad">E-mailová schránka ještě není připojená, e-maily klientkám nemusí odcházet. <a href="?p=emaily">Nastavit e-maily</a></div>
<?php endif; ?>
<?php if (!content('booking')): ?>
    <div class="flash flash--bad">Zkontrolujte si otevírací dobu. Zatím je nastavené pondělí až pátek 9:00–17:00 a podle toho web nabízí termíny. <a href="?p=doba">Nastavit otevírací dobu</a></div>
<?php endif; ?>

<h2 class="sect">Co chcete udělat?</h2>
<div class="tiles">
    <?php foreach ([
        ['p=rezervace&nova=1', 'Objednat klientku', 'Volala vám nebo přišla osobně'],
        ['p=doba', 'Nastavit dovolenou', 'Zavřít dny nebo změnit hodiny'],
        ['p=cenik', 'Změnit cenu', 'Ceny a délky služeb'],
        ['p=galerie&nova=1', 'Přidat fotky', 'Před a po, salon, videa'],
        ['p=poukazy', 'Poukazy', 'Zaplacené a uplatněné'],
        ['p=texty', 'Upravit texty na webu', 'Nadpisy, texty, velké fotky'],
    ] as [$href, $title, $desc]): ?>
        <a class="tile" href="?<?= e($href) ?>"><strong><?= e($title) ?></strong><small><?= e($desc) ?></small></a>
    <?php endforeach; ?>
</div>

<div class="card">
    <h2>Nejbližší termíny</h2>
    <?php if (!$next): ?><p class="muted">Zatím nemáte žádné objednané termíny.</p><?php endif; ?>
    <?php $last = ''; foreach ($next as $b): ?>
        <?php if ($b['day'] !== $last): $last = $b['day']; ?><h3 class="dayhead"><?= e(booking_date_label($last)) ?></h3><?php endif; ?>
        <div class="bk bk--<?= e($b['status']) ?>">
            <div class="bk__time"><b><?= min_to_hm((int) $b['start_min']) ?></b><small><?= (int) $b['duration'] ?> min</small></div>
            <div class="bk__body">
                <strong><?= e($b['name']) ?></strong><span class="pill"><?= e(STATUS_LABELS[$b['status']]) ?></span>
                <p><?= e(implode(', ', json_decode($b['services'], true) ?: [])) ?></p>
                <div class="acts">
                    <a class="b b--sm" href="?p=rezervace&amp;id=<?= (int) $b['id'] ?>">Otevřít</a>
                    <?php if ($b['phone'] !== ''): ?><a class="b b--sm" href="tel:<?= e(preg_replace('/[^+0-9]/', '', $b['phone'])) ?>">Zavolat</a><?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
