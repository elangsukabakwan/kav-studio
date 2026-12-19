<?php

declare(strict_types=1);

return [
    'app' => [
        'name' => 'KAV Studio',
        'base_url' => 'https://domainanda.id',
        'force_https' => true,
        'debug' => false,
        'timezone' => 'Asia/Jakarta',
        'ip_hash_salt' => 'ganti-dengan-string-acak-panjang',
    ],
    'whatsapp' => [
        'number' => '6281313664642',
    ],
    'social' => [
        'tiktok' => 'https://www.tiktok.com/@kav.web',
        'instagram' => 'https://www.instagram.com/kavstudio.web',
    ],
    'database' => [
        'host' => 'localhost',
        'port' => 3306,
        'name' => 'nama_database',
        'user' => 'pengguna_database',
        'password' => 'kata-sandi-database',
        'charset' => 'utf8mb4',
    ],
    'contact' => [
        'rate_limit_seconds' => 60,
        'max_submissions_per_10_minutes' => 3,
        'min_fill_seconds' => 2,
    ],
];
