<?php
defined('ASSET_VER') || exit;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int) post('id', 10);
    if (post('akce', 20) === 'smazat') {
        db()->prepare('DELETE FROM messages WHERE id = ?')->execute([$id]);
        go('p=zpravy', 'Zpráva byla smazána.');
    }
    db()->prepare('UPDATE messages SET is_read = 1 - is_read WHERE id = ?')->execute([$id]);
    go('p=zpravy');
}
$list = db()->query('SELECT * FROM messages ORDER BY id DESC LIMIT 300')->fetchAll();
?>
<?php if (!$list): ?><div class="card"><p class="muted">Zatím vám nikdo nenapsal.</p></div><?php endif; ?>
<?php foreach ($list as $m): $mail = filter_var($m['contact'], FILTER_VALIDATE_EMAIL); ?>
    <div class="card">
        <strong><?= e($m['name']) ?></strong><?php if (!$m['is_read']): ?><span class="pill">nová</span><?php endif; ?>
        <p class="muted"><?= e($m['contact']) ?> · <?= date('j. n. Y H:i', strtotime($m['created_at'])) ?></p>
        <p><?= nl2br(e($m['body'])) ?></p>
        <div class="acts">
            <a class="b b--sm b--main" href="<?= e($mail ? 'mailto:' . $m['contact'] : 'tel:' . preg_replace('/[^+0-9]/', '', $m['contact'])) ?>"><?= $mail ? 'Odpovědět e-mailem' : 'Zavolat' ?></a>
            <form method="post"><?= csrf() ?><input type="hidden" name="id" value="<?= (int) $m['id'] ?>"><button class="b b--sm"><?= $m['is_read'] ? 'Označit jako nepřečtenou' : 'Označit jako přečtenou' ?></button></form>
            <form method="post"><?= csrf() ?><input type="hidden" name="akce" value="smazat"><input type="hidden" name="id" value="<?= (int) $m['id'] ?>"><button class="b b--sm b--bad" data-confirm="Smazat tuto zprávu?">Smazat</button></form>
        </div>
    </div>
<?php endforeach; ?>
