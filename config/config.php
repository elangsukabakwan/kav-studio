<?php

declare(strict_types=1);

$config = [
    'app' => [
        'name' => 'KAV Studio',
        'base_url' => getenv('KAV_BASE_URL') ?: '',
        'force_https' => getenv('KAV_FORCE_HTTPS') === '1',
        'debug' => getenv('KAV_DEBUG') === '1',
        'timezone' => 'Asia/Jakarta',
        'ip_hash_salt' => getenv('KAV_IP_HASH_SALT') ?: '',
    ],
    'whatsapp' => [
        'number' => '6288216220710',
    ],
    'social' => [
        'tiktok' => 'https://www.tiktok.com/@kav.web',
        'instagram' => 'https://www.instagram.com/kavstudio.web',
    ],
    'database' => [
        'host' => getenv('KAV_DB_HOST') ?: '127.0.0.1',
        'port' => (int) (getenv('KAV_DB_PORT') ?: 3306),
        'name' => getenv('KAV_DB_NAME') ?: '',
        'user' => getenv('KAV_DB_USER') ?: '',
        'password' => getenv('KAV_DB_PASSWORD') ?: '',
        'charset' => 'utf8mb4',
    ],
    'contact' => [
        'rate_limit_seconds' => 60,
        'max_submissions_per_10_minutes' => 3,
        'min_fill_seconds' => 2,
    ],
];

$localFile = __DIR__ . '/config.local.php';
if (is_file($localFile)) {
    $local = require $localFile;
    if (is_array($local)) {
        $config = array_replace_recursive($config, $local);
    }
}

return $config;
