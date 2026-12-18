<?php

declare(strict_types=1);

$GLOBALS['config'] = require __DIR__ . '/../config/config.php';
require __DIR__ . '/../app/helpers.php';

header('Content-Type: text/plain; charset=utf-8');

echo "User-agent: *\n";
echo "Allow: /\n";

$baseUrl = site_base_url();
if ($baseUrl !== '') {
    echo "\nSitemap: " . $baseUrl . "/sitemap.php\n";
}
