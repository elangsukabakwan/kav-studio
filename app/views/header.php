<?php

declare(strict_types=1);

$pageTitle = $pageTitle ?? 'KAV Studio — Jasa Pembuatan Website untuk UMKM dan Bisnis Lokal';
$pageDescription = $pageDescription ?? 'KAV Studio membantu UMKM dan bisnis lokal tampil lebih profesional melalui website yang rapi, mudah digunakan, dan sesuai kebutuhan.';
$pageSlug = $pageSlug ?? '';
$bodyClass = $bodyClass ?? '';
$canonicalPath = $canonicalPath ?? '';
$pageRobots = $pageRobots ?? null;
$baseUrl = site_base_url();
$canonicalUrl = '';
if ($baseUrl !== '' && $pageSlug !== '') {
    $canonicalUrl = absolute_url($canonicalPath !== '' ? $canonicalPath : $pageSlug . '.php');
    if ($pageSlug === 'beranda') {
        $canonicalUrl = $baseUrl . '/';
    }
}
$isIndexable = $baseUrl !== '';
$robotsContent = $pageRobots ?? ($isIndexable ? 'index, follow' : 'noindex, nofollow');
$navItems = [
    'beranda' => ['label' => 'Beranda', 'href' => 'index.php'],
    'tentang' => ['label' => 'Tentang', 'href' => 'tentang.php'],
    'layanan' => ['label' => 'Layanan', 'href' => 'layanan.php'],
    'harga' => ['label' => 'Harga', 'href' => 'harga.php'],
    'kontak' => ['label' => 'Kontak', 'href' => 'kontak.php'],
];
$consultUrl = whatsapp_url_for_service();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="robots" content="<?= e($robotsContent) ?>">
    <meta name="theme-color" content="#9ED5F6">
    <meta name="color-scheme" content="light">
    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="KAV Studio">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
<?php if ($canonicalUrl !== '') : ?>
    <link rel="canonical" href="<?= e($canonicalUrl) ?>">
    <meta property="og:url" content="<?= e($canonicalUrl) ?>">
<?php endif; ?>
    <link rel="icon" type="image/png" sizes="64x64" href="<?= e(asset('img/favicon.png')) ?>">
    <link rel="apple-touch-icon" href="<?= e(asset('img/apple-touch-icon.png')) ?>">
    <link rel="preload" href="assets/fonts/archivo-variable-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/fonts/manrope-variable-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="<?= e(asset('css/tokens.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/base.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/layout.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/components.css')) ?>">
    <link rel="stylesheet" href="<?= e(asset('css/pages.css')) ?>">
    <script src="<?= e(asset('js/boot.js')) ?>"></script>
    <script src="<?= e(asset('js/vendor/gsap.min.js')) ?>" defer></script>
    <script src="<?= e(asset('js/vendor/ScrollTrigger.min.js')) ?>" defer></script>
    <script src="<?= e(asset('js/vendor/lenis.min.js')) ?>" defer></script>
    <script src="<?= e(asset('js/vendor/motion.min.js')) ?>" defer></script>
    <script src="<?= e(asset('js/main.js')) ?>" defer></script>
</head>
<body id="top" class="<?= e($bodyClass) ?>">
    <a class="skip-link" href="#konten">Lewati ke konten utama</a>
    <header class="site-header" data-header>
        <div class="container site-header__inner">
            <a class="brand" href="index.php" aria-label="KAV Studio, kembali ke beranda">
                <img class="brand__mark" src="<?= e(asset('img/logo-kav-ink.webp')) ?>" alt="KAV" width="1018" height="254">
                <span class="brand__studio">Studio</span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav" aria-label="Buka menu navigasi" data-nav-toggle>
                <span class="nav-toggle__open"><?= icon('menu') ?></span>
                <span class="nav-toggle__close"><?= icon('close') ?></span>
            </button>
            <nav class="site-nav" id="site-nav" aria-label="Navigasi utama" data-nav>
                <ul class="site-nav__list">
<?php foreach ($navItems as $slug => $item) : ?>
                    <li>
                        <a class="site-nav__link" href="<?= e($item['href']) ?>"<?= $pageSlug === $slug ? ' aria-current="page"' : '' ?>><?= e($item['label']) ?></a>
                    </li>
<?php endforeach; ?>
                </ul>
                <a class="btn btn--primary btn--small site-nav__cta" href="<?= e($consultUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= icon('whatsapp') ?>
                    <span>Konsultasi</span>
                </a>
            </nav>
        </div>
    </header>
    <div class="scroll-progress" aria-hidden="true"><span class="scroll-progress__bar" data-scroll-progress></span></div>
    <main id="konten" class="site-main">
