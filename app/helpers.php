<?php

declare(strict_types=1);

function config(string $key, mixed $default = null): mixed
{
    $value = $GLOBALS['config'] ?? [];
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $default;
        }
        $value = $value[$segment];
    }

    return $value;
}

function e(mixed $value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function icon(string $name, string $class = ''): string
{
    $classes = trim('icon ' . $class);
    $strokeOpen = '<svg class="' . e($classes) . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">';
    $fillOpen = '<svg class="' . e($classes) . '" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false">';

    $paths = [
        'arrow-right' => '<path d="M5 12h14M13 6l6 6-6 6"/>',
        'arrow-up-right' => '<path d="M7 17 17 7M8 7h9v9"/>',
        'arrow-up' => '<path d="M12 19V5M6 11l6-6 6 6"/>',
        'check' => '<path d="m5 12.5 4.2 4.2L19 7"/>',
        'menu' => '<path d="M4 7h16M4 12h16M4 17h16"/>',
        'close' => '<path d="M6 6l12 12M18 6 6 18"/>',
    ];

    if ($name === 'whatsapp') {
        return $fillOpen . '<path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>' . '</svg>';
    }

    $brandOpen = '<svg class="' . e($classes) . '" viewBox="0 0 448 512" fill="currentColor" aria-hidden="true" focusable="false">';
    $brandPaths = [
        'tiktok' => '<path d="M448,209.91a210.06,210.06,0,0,1-122.77-39.25V349.38A162.55,162.55,0,1,1,185,188.31V278.2a74.62,74.62,0,1,0,52.23,71.18V0l88,0a121.18,121.18,0,0,0,1.86,22.17h0A122.18,122.18,0,0,0,381,102.39a121.43,121.43,0,0,0,67,20.14Z"/>',
        'instagram' => '<path d="M224.1 141c-63.6 0-114.9 51.3-114.9 114.9s51.3 114.9 114.9 114.9S339 319.5 339 255.9 287.7 141 224.1 141zm0 189.6c-41.1 0-74.7-33.5-74.7-74.7s33.5-74.7 74.7-74.7 74.7 33.5 74.7 74.7-33.6 74.7-74.7 74.7zm146.4-194.3c0 14.9-12 26.8-26.8 26.8-14.9 0-26.8-12-26.8-26.8s12-26.8 26.8-26.8 26.8 12 26.8 26.8zm76.1 27.2c-1.7-35.9-9.9-67.7-36.2-93.9-26.2-26.2-58-34.4-93.9-36.2-37-2.1-147.9-2.1-184.9 0-35.8 1.7-67.6 9.9-93.9 36.1s-34.4 58-36.2 93.9c-2.1 37-2.1 147.9 0 184.9 1.7 35.9 9.9 67.7 36.2 93.9s58 34.4 93.9 36.2c37 2.1 147.9 2.1 184.9 0 35.9-1.7 67.7-9.9 93.9-36.2 26.2-26.2 34.4-58 36.2-93.9 2.1-37 2.1-147.8 0-184.8zM398.8 388c-7.8 19.6-22.9 34.7-42.6 42.6-29.5 11.7-99.5 9-132.1 9s-102.7 2.6-132.1-9c-19.6-7.8-34.7-22.9-42.6-42.6-11.7-29.5-9-99.5-9-132.1s-2.6-102.7 9-132.1c7.8-19.6 22.9-34.7 42.6-42.6 29.5-11.7 99.5-9 132.1-9s102.7-2.6 132.1 9c19.6 7.8 34.7 22.9 42.6 42.6 11.7 29.5 9 99.5 9 132.1s2.7 102.7-9 132.1z"/>',
    ];

    if (isset($brandPaths[$name])) {
        return $brandOpen . $brandPaths[$name] . '</svg>';
    }

    if (!isset($paths[$name])) {
        return '';
    }

    return $strokeOpen . $paths[$name] . '</svg>';
}

function social_links(): array
{
    $links = [];
    $definitions = [
        'tiktok' => [
            'label' => 'TikTok',
            'handle' => '@kav.web',
        ],
        'instagram' => [
            'label' => 'Instagram',
            'handle' => '@kavstudio.web',
        ],
    ];

    foreach ($definitions as $key => $definition) {
        $url = trim((string) config('social.' . $key, ''));
        if ($url === '') {
            continue;
        }
        $links[] = [
            'name' => $key,
            'label' => $definition['label'],
            'handle' => $definition['handle'],
            'url' => $url,
        ];
    }

    return $links;
}

function asset(string $path): string
{
    $relative = 'assets/' . ltrim($path, '/');
    $file = KAV_PUBLIC . '/' . $relative;
    $version = is_file($file) ? filemtime($file) : false;

    return $version !== false ? $relative . '?v=' . $version : $relative;
}

function site_base_url(): string
{
    return rtrim((string) config('app.base_url', ''), '/');
}

function absolute_url(string $path = ''): string
{
    $base = site_base_url();
    if ($base === '') {
        return '';
    }

    return $base . '/' . ltrim($path, '/');
}

function is_https_request(): bool
{
    if (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') {
        return true;
    }

    return ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https';
}

function send_security_headers(): void
{
    if (PHP_SAPI === 'cli' || headers_sent()) {
        return;
    }

    header('X-Content-Type-Options: nosniff');
    header('X-Frame-Options: DENY');
    header('Referrer-Policy: strict-origin-when-cross-origin');
    header('Permissions-Policy: camera=(), microphone=(), geolocation=()');
    header("Content-Security-Policy: default-src 'self'; base-uri 'self'; form-action 'self'; frame-src 'none'; frame-ancestors 'none'; object-src 'none'; img-src 'self' data:; style-src 'self'; script-src 'self'; font-src 'self'");
    if (is_https_request()) {
        header('Strict-Transport-Security: max-age=31536000');
    }
}

function redirect(string $url, int $status = 303): never
{
    header('Location: ' . $url, true, $status);
    exit;
}

function whatsapp_number(): string
{
    return preg_replace('/\D+/', '', (string) config('whatsapp.number', '')) ?? '';
}

function whatsapp_url(?string $message = null): string
{
    $url = 'https://wa.me/' . whatsapp_number();
    if ($message !== null && $message !== '') {
        $url .= '?text=' . rawurlencode($message);
    }

    return $url;
}

function whatsapp_message_template(?string $websiteType = null): string
{
    $lines = [
        'Halo KAV Studio, saya ingin konsultasi.',
        '',
        'Nama: ',
        'Nama bisnis: ',
        'Jenis website: ' . ($websiteType ?? ''),
        'Gambaran kebutuhan: ',
        'Estimasi anggaran: ',
        'Informasi tambahan: ',
    ];

    return implode("\n", $lines);
}

function whatsapp_url_for_service(?string $websiteType = null): string
{
    return whatsapp_url(whatsapp_message_template($websiteType));
}

function whatsapp_message_from_lead(array $lead): string
{
    $budget = trim((string) ($lead['budget_estimate'] ?? ''));
    $additional = trim((string) ($lead['additional_info'] ?? ''));

    $lines = [
        'Halo KAV Studio, saya ingin konsultasi.',
        '',
        'Nama: ' . trim((string) $lead['full_name']),
        'Nama bisnis: ' . trim((string) $lead['business_name']),
        'Jenis website: ' . trim((string) $lead['website_type_label']),
        'Gambaran kebutuhan: ' . trim((string) $lead['needs']),
        'Estimasi anggaran: ' . ($budget !== '' ? $budget : 'Belum ditentukan'),
        'Informasi tambahan: ' . ($additional !== '' ? $additional : '-'),
    ];

    return implode("\n", $lines);
}

function start_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_name('KAVSESSID');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => is_https_request(),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

function csrf_token(): string
{
    start_session();
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function regenerate_csrf_token(): void
{
    start_session();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function client_ip_hash(): ?string
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    if (!filter_var($ip, FILTER_VALIDATE_IP)) {
        return null;
    }

    return hash('sha256', $ip . '|' . (string) config('app.ip_hash_salt', ''));
}

function app_log(string $message): void
{
    error_log('[KAV] ' . $message);
}
