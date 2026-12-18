<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$pageTitle = 'Layanan Pembuatan Website — KAV Studio';
$pageDescription = 'Layanan KAV Studio: website company profile, katalog produk, landing page promosi, website custom, serta reservasi dan pemesanan untuk UMKM dan bisnis lokal.';
$pageSlug = 'layanan';
$bodyClass = 'page-services';
$consultUrl = whatsapp_url_for_service();

require KAV_APP . '/views/header.php';
?>
<section class="page-hero page-hero--wash">
    <div class="container">
        <h1 class="page-hero__title">Lima layanan untuk kebutuhan website yang berbeda.</h1>
        <p class="page-hero__lead">Dari profil bisnis hingga sistem reservasi, setiap layanan disusun mengikuti kebutuhan. Pilih yang paling dekat, atau ceritakan kebutuhan Anda agar kami bantu menentukan arahnya.</p>
        <nav class="anchor-nav" aria-label="Daftar layanan">
            <ul class="anchor-nav__list">
<?php foreach ($services as $slug => $service) : ?>
                <li><a class="anchor-nav__link" href="#<?= e($slug) ?>"><?= e($service['title']) ?></a></li>
<?php endforeach; ?>
            </ul>
        </nav>
    </div>
</section>

<section class="section services-page" aria-label="Rincian layanan">
    <div class="container">
<?php foreach ($services as $slug => $service) : ?>
        <article class="service-block" id="<?= e($slug) ?>" aria-labelledby="<?= e($slug) ?>-title" data-reveal>
            <div class="service-block__head">
                <h2 class="service-block__title" id="<?= e($slug) ?>-title"><?= e($service['title']) ?></h2>
                <p class="service-block__summary"><?= e($service['summary']) ?></p>
            </div>
            <div class="service-block__grid">
                <div class="service-block__copy">
                    <p><?= e($service['description']) ?></p>
                    <p class="service-block__for"><strong>Cocok untuk</strong><?= e($service['for']) ?></p>
                </div>
                <div class="service-block__lists">
                    <div class="service-block__list-group">
                        <h3 class="list-title">Fitur yang dapat mencakup</h3>
                        <ul class="check-list">
<?php foreach ($service['features'] as $feature) : ?>
                            <li><?= icon('check') ?><span><?= e($feature) ?></span></li>
<?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="service-block__list-group">
                        <h3 class="list-title">Manfaat</h3>
                        <ul class="check-list">
<?php foreach ($service['benefits'] as $benefit) : ?>
                            <li><?= icon('check') ?><span><?= e($benefit) ?></span></li>
<?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="service-block__actions">
                <a class="btn btn--primary" href="<?= e(whatsapp_url_for_service($service['title'])) ?>" target="_blank" rel="noopener noreferrer">
                    <?= icon('whatsapp') ?>
                    <span>Konsultasi via WhatsApp</span>
                </a>
                <a class="link-arrow" href="harga.php#paket-<?= e($slug) ?>">Lihat informasi paket <?= icon('arrow-right') ?></a>
            </div>
        </article>
<?php endforeach; ?>
    </div>
</section>

<section class="section section--flush-top" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-band" data-reveal>
            <span class="cta-band__orb" aria-hidden="true"></span>
            <div class="cta-band__content">
                <h2 class="cta-band__title" id="cta-title">Belum yakin layanan mana yang pas?</h2>
                <p class="cta-band__text">Ceritakan kondisi bisnis dan kebutuhan Anda. KAV Studio akan membantu memilih layanan yang paling masuk akal, tanpa memaksakan fitur yang tidak perlu.</p>
            </div>
            <div class="cta-band__actions">
                <a class="btn btn--dark" href="<?= e($consultUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= icon('whatsapp') ?>
                    <span>Konsultasi via WhatsApp</span>
                </a>
                <a class="link-arrow" href="kontak.php#form-konsultasi">Isi formulir konsultasi <?= icon('arrow-right') ?></a>
            </div>
        </div>
    </div>
</section>
<?php require KAV_APP . '/views/footer.php'; ?>
