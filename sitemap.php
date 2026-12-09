<?php
/*
 * XML sitemap for search engines: the public pages and every published destination.
 * Submit its full address (e.g. https://your-site/sitemap.php) in Google Search Console.
 */

require_once __DIR__ . '/includes/security.php';
require_once __DIR__ . '/db_connect.php';

$urls = [
    ['start.php', null, '1.0'],
    ['destination.php', null, '0.9'],
    ['booknow.php', null, '0.6'],
    ['contact.php', null, '0.5'],
];

$result = $conn->query('SELECT slug, updated_at FROM destinations WHERE is_published = 1 ORDER BY sort_order, name');
foreach ($result as $row) {
    $urls[] = ['destination.php?slug=' . rawurlencode($row['slug']), $row['updated_at'], '0.8'];
}

header('Content-Type: application/xml; charset=UTF-8');
echo '<?xml version="1.0" encoding="UTF-8"?>', "\n";
?>
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
<?php foreach ($urls as [$path, $updated, $priority]): ?>
    <url>
        <loc><?= e(site_url($path)) ?></loc>
<?php if ($updated): ?>
        <lastmod><?= e(date('Y-m-d', strtotime($updated))) ?></lastmod>
<?php endif; ?>
        <priority><?= $priority ?></priority>
    </url>
<?php endforeach; ?>
</urlset>
