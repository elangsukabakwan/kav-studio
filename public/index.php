<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$pageTitle = 'KAV Studio — Jasa Pembuatan Website untuk UMKM dan Bisnis Lokal';
$pageDescription = 'KAV Studio membantu UMKM kuliner, fashion, retail, dan usaha lokal tampil lebih profesional melalui website yang rapi, mudah digunakan, dan sesuai kebutuhan.';
$pageSlug = 'beranda';
$bodyClass = 'page-home';
$consultUrl = whatsapp_url_for_service();
$siteHost = parse_url(site_base_url(), PHP_URL_HOST);
if (!is_string($siteHost) || $siteHost === '') {
    $siteHost = 'kavstudio.web';
}

require KAV_APP . '/views/header.php';
?>
<section class="hero">
    <div class="container hero__grid">
        <div class="hero__copy">
            <h1 class="hero__title">
                <span class="hero__title-line"><span class="hero__title-inner">Website yang rapi.</span></span>
                <span class="hero__title-line"><span class="hero__title-inner">Bisnis yang terlihat siap.</span></span>
            </h1>
            <p class="hero__lead">KAV Studio merancang dan membangun website untuk UMKM kuliner, fashion, retail, dan usaha lokal. Tampil lebih profesional, lebih mudah dihubungi, dan lebih siap berkembang.</p>
            <div class="hero__actions">
                <a class="btn btn--primary" href="<?= e($consultUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= icon('whatsapp') ?>
                    <span>Konsultasi via WhatsApp</span>
                </a>
                <a class="btn btn--ghost" href="#layanan">Lihat layanan</a>
            </div>
            <p class="hero__note">
                <span class="hero__note-icon"><?= icon('check') ?></span>
                <span>Mulai dari cerita singkat tentang bisnis Anda.</span>
            </p>
        </div>
        <div class="hero-art" aria-hidden="true">
            <figure class="hero-art__photo">
                <img class="parallax-media" src="<?= e(asset('img/hero-coffee.webp')) ?>" alt="" width="560" height="760" decoding="async" data-parallax="0.6" data-parallax-scope=".hero">
            </figure>
            <div class="hero-art__panel">
                <div class="hero-art__window">
                    <div class="mock-bar">
                        <div class="mock-dots"><span></span><span></span><span></span></div>
                        <span class="mock-url"><?= e($siteHost) ?></span>
                    </div>
                    <div class="mock-screen">
                        <div class="mock-top">
                            <span class="mock-logo">KAV Studio</span>
                            <span class="mock-pill">Konsultasi</span>
                        </div>
                        <p class="mock-title">Website rapi.<br>Bisnis siap.</p>
                        <div class="mock-lines"><span></span><span></span></div>
                        <div class="mock-list">
                            <span>Company Profile</span>
                            <span>Katalog Produk</span>
                            <span>Reservasi</span>
                        </div>
                    </div>
                </div>
                <div class="hero-art__note">
                    <span class="hero-art__note-icon"><?= icon('whatsapp') ?></span>
                    <span class="hero-art__note-copy">
                        <strong>Terhubung ke WhatsApp</strong>
                        <span>Pengunjung bisa langsung bertanya.</span>
                    </span>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section examples" id="contoh" aria-labelledby="contoh-title">
    <div class="container">
        <div class="section-head" data-reveal>
            <h2 class="section-title" id="contoh-title">Lihat gambaran website yang bisa dibuat.</h2>
            <p class="section-lead">Konsep tampilan ilustratif untuk berbagai jenis bisnis, bukan portofolio klien. Warna, konten, dan susunannya bisa disesuaikan dengan kebutuhan Anda.</p>
        </div>
        <div class="showcase" data-carousel data-reveal tabindex="0" role="region" aria-roledescription="carousel" aria-label="Contoh konsep website">
            <div class="showcase__viewport" data-carousel-viewport>
                <div class="showcase__track" data-carousel-track>
                    <article class="showcase__slide" data-carousel-slide aria-roledescription="slide" aria-label="1 dari 4: Website Company Profile">
                        <div class="showcase__preview">
                            <div class="site-mock site-mock--profile" aria-hidden="true">
                                <div class="site-mock__bar">
                                    <span class="site-mock__dots"><span></span><span></span><span></span></span>
                                    <span class="site-mock__url">dapurrasa.example</span>
                                </div>
                                <div class="site-mock__screen">
                                    <div class="site-mock__nav">
                                        <span class="site-mock__brand">Dapur Rasa</span>
                                        <span class="site-mock__links"><i></i><i></i><i></i></span>
                                        <span class="site-mock__nav-btn">Pesan</span>
                                    </div>
                                    <div class="site-mock__hero site-mock__hero--profile">
                                        <div class="site-mock__copy">
                                            <span class="site-mock__eyebrow">Kuliner rumahan</span>
                                            <p class="site-mock__title">Masakan rumahan, siap diantar.</p>
                                            <span class="site-mock__lines"><i></i><i></i></span>
                                            <span class="site-mock__btn site-mock__btn--solid">Lihat menu</span>
                                        </div>
                                        <div class="site-mock__visual site-mock__visual--plate"></div>
                                    </div>
                                    <div class="site-mock__strip"><span>Menu favorit</span><span>Lokasi</span><span>Jam buka</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="showcase__info">
                            <span class="showcase__eyebrow">01 · Company Profile</span>
                            <h3 class="showcase__title">Tampil sebagai bisnis yang siap dipercaya.</h3>
                            <p class="showcase__text">Satu halaman untuk memperkenalkan profil, layanan, dan cara menghubungi bisnis Anda dengan alur yang mudah dipahami.</p>
                            <ul class="showcase__tags">
                                <li>Profil bisnis</li>
                                <li>Layanan</li>
                                <li>Kontak</li>
                            </ul>
                        </div>
                    </article>

                    <article class="showcase__slide" data-carousel-slide aria-roledescription="slide" aria-label="2 dari 4: Website Katalog Produk">
                        <div class="showcase__preview">
                            <div class="site-mock site-mock--catalog" aria-hidden="true">
                                <div class="site-mock__bar">
                                    <span class="site-mock__dots"><span></span><span></span><span></span></span>
                                    <span class="site-mock__url">arunika.example</span>
                                </div>
                                <div class="site-mock__screen">
                                    <div class="site-mock__nav">
                                        <span class="site-mock__brand">Arunika</span>
                                        <span class="site-mock__links"><i></i><i></i><i></i></span>
                                        <span class="site-mock__nav-btn">Keranjang</span>
                                    </div>
                                    <div class="site-mock__chips">
                                        <span class="is-active">Semua</span>
                                        <span>Terbaru</span>
                                        <span>Favorit</span>
                                    </div>
                                    <div class="site-mock__products">
                                        <div class="site-mock__product">
                                            <div class="site-mock__thumb site-mock__thumb--a"></div>
                                            <strong>Tas Kanvas</strong>
                                            <span class="site-mock__price"></span>
                                        </div>
                                        <div class="site-mock__product">
                                            <div class="site-mock__thumb site-mock__thumb--b"></div>
                                            <strong>Tote Harian</strong>
                                            <span class="site-mock__price"></span>
                                        </div>
                                        <div class="site-mock__product">
                                            <div class="site-mock__thumb site-mock__thumb--c"></div>
                                            <strong>Pouch Kecil</strong>
                                            <span class="site-mock__price"></span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="showcase__info">
                            <span class="showcase__eyebrow">02 · Katalog Produk</span>
                            <h3 class="showcase__title">Etalase rapi yang bikin produk mudah dilirik.</h3>
                            <p class="showcase__text">Produk tersusun jelas dengan kategori dan tombol tanya yang langsung terhubung ke WhatsApp.</p>
                            <ul class="showcase__tags">
                                <li>Kategori produk</li>
                                <li>Detail produk</li>
                                <li>Tombol tanya</li>
                            </ul>
                        </div>
                    </article>

                    <article class="showcase__slide" data-carousel-slide aria-roledescription="slide" aria-label="3 dari 4: Website Landing Page Promosi">
                        <div class="showcase__preview">
                            <div class="site-mock site-mock--promo" aria-hidden="true">
                                <div class="site-mock__bar">
                                    <span class="site-mock__dots"><span></span><span></span><span></span></span>
                                    <span class="site-mock__url">kelaspagi.example</span>
                                </div>
                                <div class="site-mock__screen">
                                    <div class="site-mock__nav">
                                        <span class="site-mock__brand">Kelas Pagi</span>
                                        <span class="site-mock__links"><i></i><i></i><i></i></span>
                                        <span class="site-mock__nav-btn">Daftar</span>
                                    </div>
                                    <div class="site-mock__hero site-mock__hero--promo">
                                        <div class="site-mock__copy">
                                            <span class="site-mock__eyebrow">Kelas online</span>
                                            <p class="site-mock__title">Belajar bikin konten, mulai minggu ini.</p>
                                            <span class="site-mock__lines"><i></i><i></i></span>
                                            <span class="site-mock__btn site-mock__btn--accent">Daftar via WhatsApp</span>
                                        </div>
                                        <div class="site-mock__promo-card">
                                            <span class="site-mock__promo-tag">Batch baru</span>
                                            <span class="site-mock__play"><?= icon('arrow-right') ?></span>
                                            <strong>Kelas Konten 101</strong>
                                        </div>
                                    </div>
                                    <div class="site-mock__strip site-mock__strip--dark"><span>4 sesi</span><span>Online</span><span>Untuk pemula</span></div>
                                </div>
                            </div>
                        </div>
                        <div class="showcase__info">
                            <span class="showcase__eyebrow">03 · Landing Page Promosi</span>
                            <h3 class="showcase__title">Satu halaman fokus untuk satu penawaran.</h3>
                            <p class="showcase__text">Dibuat untuk mengarahkan perhatian pengunjung ke satu ajakan, cocok untuk promo, kelas, atau peluncuran produk.</p>
                            <ul class="showcase__tags">
                                <li>Headline</li>
                                <li>Ajakan bertindak</li>
                                <li>Formulir singkat</li>
                            </ul>
                        </div>
                    </article>

                    <article class="showcase__slide" data-carousel-slide aria-roledescription="slide" aria-label="4 dari 4: Website Reservasi dan Pemesanan">
                        <div class="showcase__preview">
                            <div class="site-mock site-mock--booking" aria-hidden="true">
                                <div class="site-mock__bar">
                                    <span class="site-mock__dots"><span></span><span></span><span></span></span>
                                    <span class="site-mock__url">ruangtemu.example</span>
                                </div>
                                <div class="site-mock__screen">
                                    <div class="site-mock__nav">
                                        <span class="site-mock__brand">Ruang Temu</span>
                                        <span class="site-mock__links"><i></i><i></i><i></i></span>
                                        <span class="site-mock__nav-btn">Reservasi</span>
                                    </div>
                                    <div class="site-mock__hero site-mock__hero--booking">
                                        <div class="site-mock__copy">
                                            <span class="site-mock__eyebrow">Kafe &amp; ruang kerja</span>
                                            <p class="site-mock__title">Meja siap, tinggal pilih waktunya.</p>
                                            <span class="site-mock__lines"><i></i><i></i></span>
                                        </div>
                                        <div class="site-mock__book-card">
                                            <span class="site-mock__book-label">Pilih jadwal</span>
                                            <div class="site-mock__slots"><span class="is-active">Jum 12</span><span>Sab 13</span><span>Min 14</span></div>
                                            <div class="site-mock__slots"><span class="is-active">10.00</span><span>13.00</span><span>16.00</span></div>
                                            <span class="site-mock__book-btn">Konfirmasi via WhatsApp</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="showcase__info">
                            <span class="showcase__eyebrow">04 · Reservasi &amp; Pemesanan</span>
                            <h3 class="showcase__title">Pemesanan lebih tertata tanpa balas-balasan panjang.</h3>
                            <p class="showcase__text">Pelanggan memilih layanan, jadwal, atau paket lebih dahulu, lalu meneruskan pesanan ke WhatsApp.</p>
                            <ul class="showcase__tags">
                                <li>Pilih jadwal</li>
                                <li>Formulir pesanan</li>
                                <li>Konfirmasi WhatsApp</li>
                            </ul>
                        </div>
                    </article>
                </div>
            </div>
            <div class="showcase__bar">
                <p class="showcase__counter" aria-hidden="true"><span data-carousel-current>01</span><span class="showcase__counter-sep">/</span><span>04</span></p>
                <div class="showcase__dots" aria-label="Pilih contoh website">
                    <button class="showcase__dot is-active" type="button" data-carousel-dot="0" aria-label="Tampilkan contoh 1: Website Company Profile" aria-current="true"></button>
                    <button class="showcase__dot" type="button" data-carousel-dot="1" aria-label="Tampilkan contoh 2: Website Katalog Produk"></button>
                    <button class="showcase__dot" type="button" data-carousel-dot="2" aria-label="Tampilkan contoh 3: Website Landing Page Promosi"></button>
                    <button class="showcase__dot" type="button" data-carousel-dot="3" aria-label="Tampilkan contoh 4: Website Reservasi dan Pemesanan"></button>
                </div>
                <div class="showcase__actions">
                    <button class="showcase__toggle" type="button" data-carousel-toggle aria-label="Jeda rotasi otomatis" aria-pressed="false">
                        <svg class="icon showcase__icon-pause" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><rect x="7" y="5" width="3.5" height="14" rx="1"/><rect x="13.5" y="5" width="3.5" height="14" rx="1"/></svg>
                        <svg class="icon showcase__icon-play" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M8 5.5v13l11-6.5z"/></svg>
                    </button>
                    <button class="showcase__arrow showcase__arrow--prev" type="button" data-carousel-prev aria-label="Contoh sebelumnya"><?= icon('arrow-right') ?></button>
                    <button class="showcase__arrow" type="button" data-carousel-next aria-label="Contoh berikutnya"><?= icon('arrow-right') ?></button>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section gallery" aria-labelledby="bisnis-title">
    <div class="container">
        <div class="section-head" data-reveal>
            <h2 class="section-title" id="bisnis-title">Dibuat untuk bisnis yang tumbuh dari hal nyata.</h2>
            <p class="section-lead">Dari dapur rumahan sampai toko luring, website membantu calon pelanggan memahami apa yang Anda tawarkan sebelum menghubungi.</p>
        </div>
        <div class="gallery-grid">
            <span class="gallery__orb" aria-hidden="true" data-parallax="1.3" data-parallax-scope=".gallery"></span>
            <figure class="gallery-shot gallery-shot--main" data-reveal>
                <img class="parallax-media" src="<?= e(asset('img/bisnis-kuliner.webp')) ?>" alt="Tiga piring masakan rumahan disajikan di atas meja kayu." width="1000" height="860" loading="lazy" decoding="async" data-parallax="0.75" data-parallax-scope=".gallery-grid">
                <figcaption class="gallery-shot__tag">Kuliner</figcaption>
            </figure>
            <figure class="gallery-shot" data-reveal>
                <img class="parallax-media" src="<?= e(asset('img/bisnis-fashion.webp')) ?>" alt="Deretan pakaian warna netral tergantung di rak toko fashion." width="900" height="600" loading="lazy" decoding="async" data-parallax="0.5" data-parallax-scope=".gallery-grid">
                <figcaption class="gallery-shot__tag">Fashion</figcaption>
            </figure>
            <figure class="gallery-shot" data-reveal>
                <img class="parallax-media" src="<?= e(asset('img/bisnis-retail.webp')) ?>" alt="Pemilik toko melayani pembayaran pelanggan di meja kasir." width="900" height="600" loading="lazy" decoding="async" data-parallax="0.9" data-parallax-scope=".gallery-grid">
                <figcaption class="gallery-shot__tag">Retail</figcaption>
            </figure>
        </div>
    </div>
</section>

<section class="section" id="layanan" aria-labelledby="layanan-title">
    <div class="container">
        <div class="section-head" data-reveal>
            <h2 class="section-title" id="layanan-title">Layanan yang bisa menjadi titik awal.</h2>
            <p class="section-lead">Pilih yang paling dekat dengan kebutuhan bisnis Anda. Setiap layanan dapat disesuaikan dengan tujuan, konten, dan fitur yang benar-benar dipakai.</p>
        </div>
        <div class="service-list" data-reveal>
<?php foreach ($services as $slug => $service) : ?>
            <a class="service-row" href="layanan.php#<?= e($slug) ?>">
                <h3 class="service-row__title"><?= e($service['title']) ?></h3>
                <p class="service-row__summary"><?= e($service['summary']) ?></p>
                <span class="service-row__arrow"><?= icon('arrow-up-right') ?></span>
            </a>
<?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section--wash" aria-labelledby="alasan-title">
    <div class="container why-layout">
        <div class="why-intro" data-reveal>
            <h2 class="section-title" id="alasan-title">Dibangun untuk dipakai, bukan sekadar diluncurkan.</h2>
            <p class="section-lead">Setiap bisnis punya kebutuhan berbeda. KAV memulai dari tujuan Anda, lalu menyusun website yang paling masuk akal untuk mencapainya.</p>
        </div>
        <ul class="why-list" data-reveal>
            <li class="why-item">
                <span class="why-item__icon"><?= icon('check') ?></span>
                <div class="why-item__body">
                    <h3 class="why-item__title">Sesuai kebutuhan</h3>
                    <p class="why-item__text">Fitur mengikuti tujuan bisnis, bukan sekadar daftar panjang yang tidak terpakai.</p>
                </div>
            </li>
            <li class="why-item">
                <span class="why-item__icon"><?= icon('check') ?></span>
                <div class="why-item__body">
                    <h3 class="why-item__title">Ramah untuk pemilik usaha</h3>
                    <p class="why-item__text">Anda tidak perlu paham teknis untuk memulai, memberi masukan, atau menggunakan website.</p>
                </div>
            </li>
            <li class="why-item">
                <span class="why-item__icon"><?= icon('check') ?></span>
                <div class="why-item__body">
                    <h3 class="why-item__title">Harga sesuai lingkup</h3>
                    <p class="why-item__text">Lingkup pekerjaan dijelaskan dengan bahasa yang mudah, lalu harga disesuaikan dengan kebutuhan.</p>
                </div>
            </li>
            <li class="why-item">
                <span class="why-item__icon"><?= icon('check') ?></span>
                <div class="why-item__body">
                    <h3 class="why-item__title">Siap tumbuh bersama bisnis</h3>
                    <p class="why-item__text">Struktur dibuat rapi agar mudah dikembangkan saat produk, layanan, atau kebutuhan bertambah.</p>
                </div>
            </li>
        </ul>
    </div>
</section>

<section class="section section--flush-top" aria-labelledby="cta-title">
    <div class="container">
        <div class="cta-band" data-reveal>
            <span class="cta-band__orb" aria-hidden="true"></span>
            <div class="cta-band__content">
                <h2 class="cta-band__title" id="cta-title">Punya gambaran website untuk bisnis Anda?</h2>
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
