<?php

declare(strict_types=1);

$root = dirname(__DIR__);
$config = require $root . '/config/config.php';

$argBaseUrl = $argv[1] ?? null;
$baseUrl = $argBaseUrl !== null && $argBaseUrl !== ''
    ? (string) $argBaseUrl
    : (getenv('KAV_BASE_URL') ?: (string) ($config['app']['base_url'] ?? ''));
$baseUrl = rtrim($baseUrl, '/');

if ($baseUrl === '' || preg_match('~^https?://[A-Za-z0-9.-]+(?::\d+)?$~', $baseUrl) !== 1) {
    fwrite(STDERR, "Base URL tidak valid. Set base_url di config/config.local.php atau jalankan: php tools/build.php https://domainanda.id\n");
    exit(1);
}

$host = parse_url($baseUrl, PHP_URL_HOST);
if (!is_string($host) || $host === '') {
    fwrite(STDERR, "Host tidak valid pada base URL.\n");
    exit(1);
}

$docs = $root . '/docs';

function remove_tree(string $path): void
{
    if (!file_exists($path)) {
        return;
    }

    if (is_file($path) || is_link($path)) {
        unlink($path);
        return;
    }

    $items = scandir($path);
    if ($items === false) {
        throw new RuntimeException("Tidak dapat membaca direktori: {$path}");
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }
        remove_tree($path . DIRECTORY_SEPARATOR . $item);
    }

    rmdir($path);
}

function copy_tree(string $source, string $destination): void
{
    if (!is_dir($destination) && !mkdir($destination, 0775, true) && !is_dir($destination)) {
        throw new RuntimeException("Tidak dapat membuat direktori: {$destination}");
    }

    $items = scandir($source);
    if ($items === false) {
        throw new RuntimeException("Tidak dapat membaca direktori: {$source}");
    }

    foreach ($items as $item) {
        if ($item === '.' || $item === '..') {
            continue;
        }

        $from = $source . DIRECTORY_SEPARATOR . $item;
        $to = $destination . DIRECTORY_SEPARATOR . $item;

        if (is_dir($from)) {
            copy_tree($from, $to);
        } elseif (!copy($from, $to)) {
            throw new RuntimeException("Gagal menyalin: {$from}");
        }
    }
}

function render_page(string $root, string $page): string
{
    $command = [PHP_BINARY, __DIR__ . '/render.php', $page];
    $descriptors = [
        0 => ['pipe', 'r'],
        1 => ['pipe', 'w'],
        2 => ['pipe', 'w'],
    ];

    $process = proc_open($command, $descriptors, $pipes, $root);
    if (!is_resource($process)) {
        throw new RuntimeException("Gagal menjalankan render untuk halaman: {$page}");
    }

    fclose($pipes[0]);
    $output = stream_get_contents($pipes[1]);
    $error = stream_get_contents($pipes[2]);
    fclose($pipes[1]);
    fclose($pipes[2]);
    $exitCode = proc_close($process);

    if ($exitCode !== 0) {
        throw new RuntimeException("Render {$page} gagal (exit {$exitCode}): {$error}");
    }

    if (trim((string) $error) !== '') {
        fwrite(STDERR, "Peringatan render {$page}: {$error}");
    }

    return (string) $output;
}

$pages = [
    'index' => ['file' => 'index.html', 'loc' => '/', 'priority' => '1.0'],
    'tentang' => ['file' => 'tentang.html', 'loc' => '/tentang', 'priority' => '0.8'],
    'layanan' => ['file' => 'layanan.html', 'loc' => '/layanan', 'priority' => '0.9'],
    'harga' => ['file' => 'harga.html', 'loc' => '/harga', 'priority' => '0.8'],
    'kontak' => ['file' => 'kontak.html', 'loc' => '/kontak', 'priority' => '0.9'],
    '404' => ['file' => '404.html', 'loc' => null, 'priority' => null],
];

function clean_static_urls(string $html): string
{
    $html = preg_replace_callback(
        '~/(index|tentang|layanan|harga|kontak)\.php(?=[?#"\']|$)~',
        static fn (array $match): string => $match[1] === 'index' ? '/' : '/' . $match[1],
        $html
    ) ?? $html;

    return preg_replace_callback(
        '~(?<![\w/.])(index|tentang|layanan|harga|kontak)\.php(?=[?#"\']|$)~',
        static fn (array $match): string => $match[1] === 'index' ? '/' : '/' . $match[1],
        $html
    ) ?? $html;
}

putenv('KAV_BASE_URL=' . $baseUrl);
putenv('KAV_FORCE_HTTPS=0');

try {
    remove_tree($docs);
    if (!mkdir($docs, 0775, true) && !is_dir($docs)) {
        throw new RuntimeException("Tidak dapat membuat folder output: {$docs}");
    }

    foreach ($pages as $page => $meta) {
        $html = render_page($root, (string) $page);
        $html = clean_static_urls($html);
        if (file_put_contents($docs . '/' . $meta['file'], $html) === false) {
            throw new RuntimeException("Gagal menulis file: {$meta['file']}");
        }
    }

    copy_tree($root . '/public/assets', $docs . '/assets');

    $sitemap = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $sitemap .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
    $lastmod = date('Y-m-d');
    foreach ($pages as $meta) {
        if ($meta['loc'] === null) {
            continue;
        }
        $location = $baseUrl . $meta['loc'];
        $sitemap .= "  <url>\n";
        $sitemap .= '    <loc>' . htmlspecialchars($location, ENT_XML1 | ENT_QUOTES, 'UTF-8') . "</loc>\n";
        $sitemap .= '    <lastmod>' . $lastmod . "</lastmod>\n";
        $sitemap .= "    <changefreq>monthly</changefreq>\n";
        $sitemap .= '    <priority>' . $meta['priority'] . "</priority>\n";
        $sitemap .= "  </url>\n";
    }
    $sitemap .= "</urlset>\n";
    file_put_contents($docs . '/sitemap.xml', $sitemap);

    $robots = "User-agent: *\nAllow: /\n\nSitemap: " . $baseUrl . "/sitemap.xml\n";
    file_put_contents($docs . '/robots.txt', $robots);
    file_put_contents($docs . '/CNAME', $host . "\n");
    file_put_contents($docs . '/.nojekyll', '');
} catch (Throwable $exception) {
    fwrite(STDERR, "Build gagal: " . $exception->getMessage() . "\n");
    exit(1);
}

echo "Build selesai: {$docs}\n";
echo "Base URL: {$baseUrl}\n";
echo "Domain CNAME: {$host}\n";
