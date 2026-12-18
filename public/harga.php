<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$pageTitle = 'Paket dan Harga Jasa Website — KAV Studio';
$pageDescription = 'Informasi paket layanan website KAV Studio. Harga disesuaikan dengan jenis halaman, fitur, tingkat kerumitan desain, dan kebutuhan bisnis Anda.';
$pageSlug = 'harga';
$bodyClass = 'page-pricing';
$consultUrl = whatsapp_url_for_service();

require KAV_APP . '/views/header.php';
?>
<section class="page-hero">
    <div class="container pricing-hero">
        <div class="pricing-hero__copy">
            <h1 class="page-hero__title">Harga yang mengikuti kebutuhan bisnis Anda.</h1>
            <p class="page-hero__lead">KAV Studio tidak memakai satu harga untuk semua proyek. Setiap penawaran disusun dari lingkup, fitur, dan tingkat kerumitan yang benar-benar Anda butuhkan.</p>
        </div>
        <aside class="pricing-prep" aria-labelledby="prep-title">
            <h2 class="pricing-prep__title" id="prep-title">Agar penawaran lebih akurat, siapkan:</h2>
            <ul class="check-list check-list--compact">
                <li><?= icon('check') ?><span>Tujuan utama website</span></li>
                <li><?= icon('check') ?><span>Fitur atau halaman yang dibayangkan</span></li>
                <li><?= icon('check') ?><span>Contoh website yang Anda sukai</span></li>
                <li><?= icon('check') ?><span>Kisaran anggaran, bila sudah ada</span></li>
            </ul>
        </aside>
    </div>
</section>

<section class="section section--flush-top" aria-label="Daftar paket layanan">
    <div class="container">
        <div class="pricing-list">
<?php foreach ($services as $slug => $service) : ?>
            <article class="price-row" id="paket-<?= e($slug) ?>" aria-labelledby="paket-<?= e($slug) ?>-title" data-reveal>
                <div class="price-row__head">
                    <h2 class="price-row__title" id="paket-<?= e($slug) ?>-title"><?= e($service['title']) ?></h2>
                    <p class="price-row__summary"><?= e($service['summary']) ?></p>
                    <p class="price-row__price"><span>Harga</span><strong>Sesuai lingkup</strong></p>
                </div>
                <div class="price-row__body">
                    <h3 class="list-title">Fitur yang dapat termasuk</h3>
                    <ul class="check-list price-row__features">
<?php foreach ($service['features'] as $feature) : ?>
                        <li><?= icon('check') ?><span><?= e($feature) ?></span></li>
<?php endforeach; ?>
                    </ul>
                    <div class="price-row__actions">
                        <a class="btn btn--primary" href="<?= e(whatsapp_url_for_service($service['title'])) ?>" target="_blank" rel="noopener noreferrer">
                            <?= icon('whatsapp') ?>
                            <span>Konsultasi via WhatsApp</span>
                        </a>
                        <a class="link-arrow" href="layanan.php#<?= e($slug) ?>">Detail layanan <?= icon('arrow-right') ?></a>
                    </div>
                </div>
            </article>
<?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--wash" aria-labelledby="faktor-title">
    <div class="container pricing-factors">
        <div class="pricing-factors__intro" data-reveal>
            <h2 class="section-title" id="faktor-title">Harga disusun dari lingkup yang nyata.</h2>
            <p class="section-lead">Website katalog produk tidak sama kompleksnya dengan landing page satu halaman atau sistem reservasi. Karena itu, KAV menghitung penawaran berdasarkan faktor-faktor berikut.</p>
        </div>
        <ul class="factor-grid" data-reveal>
            <li class="factor-item"><?= icon('check') ?><span>Jenis dan jumlah halaman</span></li>
            <li class="factor-item"><?= icon('check') ?><span>Fitur yang dibutuhkan</span></li>
            <li class="factor-item"><?= icon('check') ?><span>Tingkat kerumitan desain</span></li>
            <li class="factor-item"><?= icon('check') ?><span>Konten dan aset yang perlu disiapkan</span></li>
            <li class="factor-item"><?= icon('check') ?><span>Integrasi dengan layanan lain</span></li>
            <li class="factor-item"><?= icon('check') ?><span>Kebutuhan pengembangan lanjutan</span></li>
        </ul>
    </div>
</section>

<section class="section section--flush-top" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-band" data-reveal>
            <span class="cta-band__orb" aria-hidden="true"></span>
            <div class="cta-band__content">
                <h2 class="cta-band__title" id="cta-title">Siap mendapatkan gambaran biaya?</h2>
                <p class="cta-band__text">Ceritakan kebutuhan Anda melalui formulir atau WhatsApp. KAV Studio akan membantu menyusun lingkup yang sesuai dengan prioritas dan anggaran.</p>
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
