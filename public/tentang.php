<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$pageTitle = 'Tentang KAV Studio — Visi, Misi, dan Prinsip';
$pageDescription = 'Kenali KAV Studio, layanan pembuatan website untuk UMKM dan bisnis lokal, beserta visi, misi, dan prinsip yang menjadi dasar cara kami bekerja.';
$pageSlug = 'tentang';
$bodyClass = 'page-about';
$consultUrl = whatsapp_url_for_service();

require KAV_APP . '/views/header.php';
?>
<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title">Membuat website yang benar-benar berguna untuk bisnis Anda.</h1>
        <p class="page-hero__lead">KAV Studio adalah jasa pembuatan dan pengembangan website yang berfokus pada UMKM dan bisnis lokal. Kami percaya website yang baik bukan sekadar terlihat modern, tetapi mudah dipakai dan membantu bisnisnya bergerak.</p>
    </div>
</section>

<section class="section section--flush-top" aria-labelledby="profil-title">
    <div class="container about-story">
        <div class="about-story__main" data-reveal>
            <h2 class="section-title" id="profil-title">Studio yang fokus pada kebutuhan nyata.</h2>
            <p>KAV Studio membantu bisnis kuliner, fashion, retail, dan usaha lokal memiliki kehadiran online yang jelas dan meyakinkan. Kami ingin pemilik bisnis bisa tampil lebih profesional tanpa harus melewati proses yang rumit.</p>
            <p>Setiap solusi disusun agar mudah digunakan, terjangkau, dan sesuai dengan tujuan bisnis. Mulai dari company profile, katalog produk, landing page, hingga website dengan fitur yang dirancang khusus.</p>
        </div>
        <aside class="about-aside" data-reveal>
            <p class="about-aside__text">Fokus kami sederhana: website yang tepat guna untuk bisnis yang sedang bertumbuh.</p>
            <p class="about-aside__note">Untuk UMKM kuliner, fashion, retail, dan usaha lokal.</p>
        </aside>
    </div>
</section>

<section class="section section--flush-top" aria-label="Ilustrasi suasana kerja">
    <div class="container">
        <div class="about-media">
            <figure class="about-media__main" data-reveal>
                <img class="parallax-media" src="<?= e(asset('img/tentang-tim.webp')) ?>" alt="Sekelompok orang bekerja bersama dengan laptop di meja panjang." width="1400" height="900" loading="lazy" decoding="async" data-parallax="0.65" data-parallax-scope=".about-media">
                <figcaption class="about-media__caption">Ilustrasi suasana kerja dan kolaborasi.</figcaption>
            </figure>
            <figure class="about-media__small" data-reveal>
                <img class="parallax-media" src="<?= e(asset('img/tentang-laptop.webp')) ?>" alt="Laptop menampilkan grafik data di atas meja kerja." width="800" height="600" loading="lazy" decoding="async" data-parallax="0.95" data-parallax-scope=".about-media">
            </figure>
        </div>
    </div>
</section>

<section class="section section--wash" aria-labelledby="visi-title">
    <div class="container vm-layout">
        <article class="vision-panel" data-reveal>
            <h2 class="vm-title" id="visi-title">Visi</h2>
            <p class="vision-panel__text">Membangun bisnis jasa website yang stabil, menguntungkan, dan memiliki reputasi baik.</p>
        </article>
        <div class="mission" data-reveal>
            <h2 class="vm-title">Misi</h2>
            <ul class="mission-list">
                <li><?= icon('check') ?><span>Membantu UMKM dan bisnis lokal meningkatkan profesionalitas serta memperluas jangkauan pasar melalui website.</span></li>
                <li><?= icon('check') ?><span>Menghadirkan solusi yang mudah digunakan, terjangkau, dan sesuai kebutuhan pelanggan.</span></li>
                <li><?= icon('check') ?><span>Menjaga kualitas tanpa mengorbankan keterjangkauan.</span></li>
                <li><?= icon('check') ?><span>Membangun hubungan jangka panjang yang saling menguntungkan dengan pelanggan.</span></li>
            </ul>
        </div>
    </div>
</section>

<section class="section" aria-labelledby="prinsip-title">
    <div class="container">
        <div class="section-head" data-reveal>
            <h2 class="section-title" id="prinsip-title">Prinsip yang kami pegang.</h2>
            <p class="section-lead">Empat nilai ini menjadi dasar cara KAV Studio merancang, membangun, dan berkomunikasi dengan setiap pemilik bisnis.</p>
        </div>
        <div class="value-grid" data-reveal>
            <article class="value-item">
                <h3 class="value-item__title">Profesional</h3>
                <p class="value-item__text">Pekerjaan dilakukan dengan struktur yang rapi dan hasil yang bisa diandalkan.</p>
            </article>
            <article class="value-item">
                <h3 class="value-item__title">Terpercaya</h3>
                <p class="value-item__text">Lingkup kerja dan harga dijelaskan dengan jujur sejak awal.</p>
            </article>
            <article class="value-item">
                <h3 class="value-item__title">Terjangkau</h3>
                <p class="value-item__text">Solusi disesuaikan dengan skala bisnis, tanpa memaksakan fitur yang tidak perlu.</p>
            </article>
            <article class="value-item">
                <h3 class="value-item__title">Mudah digunakan</h3>
                <p class="value-item__text">Website dirancang agar nyaman dipakai pemilik bisnis maupun pelanggannya.</p>
            </article>
        </div>
    </div>
</section>

<section class="section section--flush-top" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-band" data-reveal>
            <span class="cta-band__orb" aria-hidden="true"></span>
            <div class="cta-band__content">
                <h2 class="cta-band__title" id="cta-title">Mari mulai dari cerita bisnis Anda.</h2>
                <p class="cta-band__text">Ceritakan kebutuhan dan kisaran anggaran Anda. KAV Studio akan membantu menentukan lingkup yang paling masuk akal.</p>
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
