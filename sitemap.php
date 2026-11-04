<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/inc/data.php';

header('Content-Type: application/xml; charset=utf-8');

$paths = ['', 'sluzby', 'galerie', 'promeny', 'rezervace', 'cenik', 'darkove-poukazy', 'o-mne', 'kontakt', 'ochrana-osobnich-udaju', 'cookies'];
foreach (array_keys($services) as $slug) {
    $paths[] = 'sluzby/' . $slug;
}

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($paths as $p): ?>
    <url><loc><?= e(site_url() . '/' . $p) ?></loc></url>
<?php endforeach; ?>
</urlset>
