<?php

declare(strict_types=1);

$page = $argv[1] ?? '';
$allowed = ['index', 'tentang', 'layanan', 'harga', 'kontak', '404'];

if (!in_array($page, $allowed, true)) {
    fwrite(STDERR, "Halaman tidak dikenal: {$page}\n");
    exit(1);
}

$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['REQUEST_URI'] = $page === 'index' ? '/' : '/' . $page . '.html';
$_SERVER['HTTP_HOST'] = 'localhost';
$_SERVER['HTTPS'] = 'on';
$_SERVER['SERVER_PORT'] = '443';

require dirname(__DIR__) . '/public/' . $page . '.php';
