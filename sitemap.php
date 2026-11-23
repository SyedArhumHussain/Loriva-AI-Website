<?php
/** Dynamic sitemap.xml (rewritten from /sitemap.xml). CUSTOMIZE: add new pages to $pages. */
declare(strict_types=1);
require __DIR__ . '/includes/config.php';

$pages = [
    ''             => ['weekly', '1.0'],
    'how-it-works' => ['monthly', '0.9'],
    'specialties'  => ['monthly', '0.8'],
    'technology'   => ['monthly', '0.8'],
    'security'     => ['monthly', '0.8'],
    'book-demo'    => ['monthly', '0.9'],
    'privacy'      => ['yearly', '0.3'],
    'terms'        => ['yearly', '0.3'],
];

header('Content-Type: application/xml; charset=utf-8');
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => [$freq, $priority]) {
    $file = __DIR__ . '/' . ($path === '' ? 'index' : $path) . '.php';
    $lastmod = is_file($file) ? date('Y-m-d', (int) filemtime($file)) : date('Y-m-d');
    printf("  <url><loc>%s</loc><lastmod>%s</lastmod><changefreq>%s</changefreq><priority>%s</priority></url>\n",
        e(absolute_url($path)), $lastmod, $freq, $priority);
}
echo '</urlset>' . "\n";
