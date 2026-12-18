<?php

declare(strict_types=1);

define('KAV_ROOT', dirname(__DIR__));
define('KAV_APP', KAV_ROOT . '/app');
define('KAV_PUBLIC', KAV_ROOT . '/public');

$config = require KAV_ROOT . '/config/config.php';
$GLOBALS['config'] = $config;

require_once KAV_APP . '/helpers.php';

date_default_timezone_set((string) config('app.timezone', 'Asia/Jakarta'));

error_reporting(E_ALL);
ini_set('log_errors', '1');
ini_set('error_log', KAV_ROOT . '/storage/logs/php-error.log');
ini_set('display_errors', !empty($config['app']['debug']) ? '1' : '0');

if (PHP_SAPI !== 'cli' && !empty($config['app']['force_https']) && !is_https_request()) {
    $host = (string) ($_SERVER['HTTP_HOST'] ?? '');
    if (preg_match('/^[A-Za-z0-9.\-:\[\]]+$/', $host) === 1) {
        header('Location: https://' . $host . (string) ($_SERVER['REQUEST_URI'] ?? '/'), true, 301);
        exit;
    }
}

send_security_headers();

$services = require KAV_APP . '/data/services.php';
$whatsapp = $config['whatsapp'];
