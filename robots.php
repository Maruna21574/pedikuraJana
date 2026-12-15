<?php
require_once __DIR__ . '/inc/config.php';
header('Content-Type: text/plain; charset=utf-8');
?>User-agent: *
Allow: /
Disallow: /inc/
Disallow: /admin/
Disallow: /data/
Disallow: /poukaz
Disallow: /moje-rezervace

Sitemap: <?= site_url() ?>/sitemap.xml
