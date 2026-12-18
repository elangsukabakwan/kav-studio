<?php

declare(strict_types=1);

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/helpers.php';

$baseUrl = site_base_url();

if ($baseUrl === '') {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Sitemap belum aktif. Atur base_url di config/config.php.';
    exit;
}

$pages = [
    '' => '1.0',
    'tentang.php' => '0.8',
    'layanan.php' => '0.9',
    'harga.php' => '0.8',
    'kontak.php' => '0.9',
];

header('Content-Type: application/xml; charset=utf-8');

echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($pages as $path => $priority) {
    $location = $baseUrl . '/' . $path;
    echo '  <url>' . "\n";
    echo '    <loc>' . htmlspecialchars($location, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>' . "\n";
    echo '    <changefreq>monthly</changefreq>' . "\n";
    echo '    <priority>' . htmlspecialchars($priority, ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</priority>' . "\n";
    echo '  </url>' . "\n";
}
echo '</urlset>' . "\n";
