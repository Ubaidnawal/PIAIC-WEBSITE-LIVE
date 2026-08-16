<?php
/**
 * sitemap.php — dynamic XML sitemap for PVA Fast.
 * Uses the current request host, so URLs are always correct in any environment.
 * Reference: see robots.txt ("Sitemap:" line) and Google Search Console.
 */
require_once __DIR__ . '/seo.php';

header('Content-Type: application/xml; charset=utf-8');

$base = pva_base_url();
$pages = [
    '/' => '1.0', '/index.php' => '1.0',
    '/about.php' => '0.8', '/services.php' => '0.9', '/contact.php' => '0.8',
    '/complain.php' => '0.5',
    '/gmail.php' => '0.9', '/facebook.php' => '0.9', '/instagram.php' => '0.9',
    '/twitter.php' => '0.9', '/outlook.php' => '0.9', '/threads.php' => '0.9',
    '/tiktok.php' => '0.9',
    '/gmail_artical.php' => '0.6', '/facebook_artical.php' => '0.6',
    '/instagram_artical.php' => '0.6', '/tiktok_rtical.php' => '0.6',
    '/tiwitter_artical.php' => '0.6',
];

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => $priority) {
    $loc = $base . $path;
    echo "  <url><loc>" . htmlspecialchars($loc, ENT_XML1) . "</loc><priority>{$priority}</priority></url>\n";
}
echo '</urlset>';
