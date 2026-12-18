<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

http_response_code(404);

$pageTitle = 'Halaman tidak ditemukan — KAV Studio';
$pageDescription = 'Halaman yang Anda cari tidak tersedia. Kembali ke beranda KAV Studio atau hubungi kami melalui WhatsApp.';
$pageSlug = '';
$pageRobots = 'noindex, follow';
$bodyClass = 'page-error';
$consultUrl = whatsapp_url_for_service();

require KAV_APP . '/views/header.php';
?>
<section class="error-page">
    <div class="container error-page__inner">
        <p class="error-page__code" aria-hidden="true">404</p>
        <h1 class="error-page__title">Halaman ini belum ada.</h1>
        <p class="error-page__lead">Tautan mungkin salah, atau halaman sudah dipindahkan. Kembali ke beranda untuk melihat layanan KAV Studio, atau langsung hubungi kami.</p>
        <div class="error-page__actions">
            <a class="btn btn--primary" href="index.php">Kembali ke beranda</a>
            <a class="btn btn--ghost" href="<?= e($consultUrl) ?>" target="_blank" rel="noopener noreferrer">
                <?= icon('whatsapp') ?>
                <span>Konsultasi via WhatsApp</span>
            </a>
        </div>
    </div>
</section>
<?php require KAV_APP . '/views/footer.php'; ?>
