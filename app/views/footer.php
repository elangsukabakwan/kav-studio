<?php

declare(strict_types=1);

$footerConsultUrl = whatsapp_url_for_service();
$socialLinks = social_links();
$year = date('Y');
?>
    </main>
    <footer class="site-footer">
        <div class="container">
            <div class="site-footer__top">
                <div class="site-footer__intro">
                    <a class="brand brand--footer" href="index.php" aria-label="KAV Studio, kembali ke beranda">
                        <img class="brand__mark" src="<?= e(asset('img/logo-kav-white.webp')) ?>" alt="KAV" width="1018" height="254">
                        <span class="brand__studio">Studio</span>
                    </a>
                    <p class="site-footer__tagline">Jasa pembuatan dan pengembangan website untuk UMKM dan bisnis lokal.</p>
<?php if ($socialLinks !== []) : ?>
                    <ul class="social-links site-footer__social" aria-label="Media sosial KAV Studio">
<?php foreach ($socialLinks as $social) : ?>
                        <li>
                            <a class="social-link" href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer">
                                <?= icon($social['name']) ?>
                                <span class="social-link__label"><?= e($social['label']) ?></span>
                            </a>
                        </li>
<?php endforeach; ?>
                    </ul>
<?php endif; ?>
                    <a class="footer-contact" href="<?= e($footerConsultUrl) ?>" target="_blank" rel="noopener noreferrer">
                        <span class="footer-contact__icon"><?= icon('whatsapp') ?></span>
                        <span class="footer-contact__text">
                            <span class="footer-contact__label">Konsultasi cepat</span>
                            <span class="footer-contact__cta">Buka chat WhatsApp <?= icon('arrow-right') ?></span>
                        </span>
                    </a>
                </div>
                <div class="site-footer__col">
                    <h2 class="site-footer__title">Halaman</h2>
                    <ul class="site-footer__links">
                        <li><a href="index.php">Beranda</a></li>
                        <li><a href="tentang.php">Tentang</a></li>
                        <li><a href="layanan.php">Layanan</a></li>
                        <li><a href="harga.php">Harga</a></li>
                        <li><a href="kontak.php">Kontak</a></li>
                    </ul>
                </div>
                <div class="site-footer__col">
                    <h2 class="site-footer__title">Layanan</h2>
                    <ul class="site-footer__links">
<?php foreach ($services as $slug => $service) : ?>
                        <li><a href="layanan.php#<?= e($slug) ?>"><?= e($service['title']) ?></a></li>
<?php endforeach; ?>
                    </ul>
                </div>
            </div>
            <div class="site-footer__bottom">
                <p>&copy; <?= e($year) ?> KAV Studio. Seluruh hak cipta dilindungi.</p>
                <a class="site-footer__top-link" href="#top">Kembali ke atas <?= icon('arrow-up') ?></a>
            </div>
        </div>
    </footer>
</body>
</html>
