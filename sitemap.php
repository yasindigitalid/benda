<?php
/**
 * Dynamic sitemap. Served at /sitemap.xml via .htaccess.
 * lastmod follows the most recent change to the page or its content file.
 */
declare(strict_types=1);

require_once __DIR__ . '/config/config.php';

$files = [__DIR__ . '/index.php', __DIR__ . '/config/data.php'];
$files = array_merge($files, glob(__DIR__ . '/includes/sections/*.php') ?: []);
$lastmod = date('Y-m-d', max(array_map('filemtime', $files)));

$urls = [
    ['loc' => SITE_URL . '/', 'changefreq' => 'monthly', 'priority' => '1.0'],
];

header('Content-Type: application/xml; charset=utf-8');
header('X-Content-Type-Options: nosniff');

echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as $u): ?>
  <url>
    <loc><?= htmlspecialchars($u['loc'], ENT_XML1) ?></loc>
    <lastmod><?= $lastmod ?></lastmod>
    <changefreq><?= $u['changefreq'] ?></changefreq>
    <priority><?= $u['priority'] ?></priority>
  </url>
<?php endforeach; ?>
</urlset>
