<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';

$websiteTypeOptions = [];
foreach ($services as $slug => $service) {
    $websiteTypeOptions[$slug] = $service['title'];
}
$websiteTypeOptions['belum-tahu'] = 'Belum tahu / masih bingung';

$consultUrl = whatsapp_url_for_service();
$socialLinks = social_links();

$pageTitle = 'Konsultasi Website via WhatsApp — KAV Studio';
$pageDescription = 'Konsultasikan kebutuhan website bisnis Anda bersama KAV Studio. Isi formulir singkat atau langsung hubungi WhatsApp resmi KAV Studio.';
$pageSlug = 'kontak';
$bodyClass = 'page-contact';

require KAV_APP . '/views/header.php';
?>
<section class="page-hero">
    <div class="container">
        <h1 class="page-hero__title">Ceritakan bisnis Anda. Kami bantu tentukan website yang pas.</h1>
        <p class="page-hero__lead">Isi formulir singkat, lalu pesan Anda akan diteruskan ke WhatsApp KAV Studio. Anda bisa memeriksa dan menyesuaikan pesannya sebelum mengirim.</p>
    </div>
</section>

<section class="section section--wash contact-section" aria-label="Konsultasi KAV Studio">
    <div class="container contact-layout">
        <aside class="contact-aside" aria-label="Kontak langsung" data-reveal>
            <div class="contact-card">
                <h2 class="contact-card__title">Lebih suka langsung chat?</h2>
                <p class="contact-card__text">Buka WhatsApp dan sapa kami dengan cerita singkat tentang bisnis Anda. Kami bantu membaca kebutuhan dan langkah berikutnya.</p>
                <a class="btn btn--dark btn--wide" href="<?= e($consultUrl) ?>" target="_blank" rel="noopener noreferrer">
                    <?= icon('whatsapp') ?>
                    <span>Buka WhatsApp</span>
                </a>
                <p class="contact-card__hint">Pesan otomatis berisi kolom nama, nama bisnis, jenis website, gambaran kebutuhan, estimasi anggaran, dan informasi tambahan.</p>
            </div>
            <div class="contact-tips">
                <h2 class="contact-tips__title">Agar obrolan lebih cepat</h2>
                <ul class="check-list check-list--compact">
                    <li><?= icon('check') ?><span>Gambaran singkat bisnis Anda</span></li>
                    <li><?= icon('check') ?><span>Jenis website yang diinginkan</span></li>
                    <li><?= icon('check') ?><span>Fitur atau contoh yang Anda sukai</span></li>
                    <li><?= icon('check') ?><span>Kisaran anggaran, bila sudah ada</span></li>
                </ul>
            </div>
<?php if ($socialLinks !== []) : ?>
            <div class="contact-tips contact-social">
                <h2 class="contact-tips__title">Lihat aktivitas KAV Studio</h2>
                <ul class="social-links social-links--stack" aria-label="Media sosial KAV Studio">
<?php foreach ($socialLinks as $social) : ?>
                    <li>
                        <a class="social-link" href="<?= e($social['url']) ?>" target="_blank" rel="noopener noreferrer">
                            <?= icon($social['name']) ?>
                            <span class="social-link__label"><?= e($social['label']) ?></span>
                            <span class="social-link__handle"><?= e($social['handle']) ?></span>
                            <?= icon('arrow-up-right', 'social-link__arrow') ?>
                        </a>
                    </li>
<?php endforeach; ?>
                </ul>
            </div>
<?php endif; ?>
        </aside>

        <div class="form-panel" id="form-konsultasi" data-reveal>
            <h2 class="form-panel__title">Formulir konsultasi</h2>
            <p class="form-panel__lead">Kolom bertanda opsional boleh dikosongkan. Data hanya digunakan untuk membalas kebutuhan Anda.</p>
            <div class="form-alert" id="form-errors" role="alert" hidden>
                <strong>Formulir belum terkirim</strong>
                <ul></ul>
            </div>
            <form class="contact-form" id="contact-form" data-whatsapp-number="<?= e(whatsapp_number()) ?>" novalidate>
                <div class="form-grid">
                    <div class="field">
                        <label class="field__label" for="full_name">Nama lengkap</label>
                        <input type="text" id="full_name" name="full_name" maxlength="70" autocomplete="name" placeholder="Nama Anda" aria-describedby="full_name-error" required>
                        <p class="field__error" id="full_name-error" hidden></p>
                    </div>
                    <div class="field">
                        <label class="field__label" for="business_name">Nama bisnis</label>
                        <input type="text" id="business_name" name="business_name" maxlength="90" autocomplete="organization" placeholder="Contoh: Dapur Rasa" aria-describedby="business_name-error" required>
                        <p class="field__error" id="business_name-error" hidden></p>
                    </div>
                    <div class="field">
                        <label class="field__label" for="website_type">Jenis website yang dibutuhkan</label>
                        <select id="website_type" name="website_type" aria-describedby="website_type-error" required>
                            <option value="" disabled selected>Pilih jenis website</option>
<?php foreach ($websiteTypeOptions as $value => $label) : ?>
                            <option value="<?= e($value) ?>"><?= e($label) ?></option>
<?php endforeach; ?>
                        </select>
                        <p class="field__error" id="website_type-error" hidden></p>
                    </div>
                    <div class="field">
                        <label class="field__label" for="budget_estimate">Estimasi anggaran <span class="field__optional">Opsional</span></label>
                        <input type="text" id="budget_estimate" name="budget_estimate" maxlength="100" placeholder="Belum tahu juga boleh" aria-describedby="budget-hint budget-counter budget_estimate-error">
                        <div class="field__meta">
                            <p class="field__hint" id="budget-hint">Tulis kisaran yang Anda bayangkan, bila sudah ada.</p>
                            <span class="field__counter" id="budget-counter" data-counter-for="budget_estimate">0 / 100</span>
                        </div>
                        <p class="field__error" id="budget_estimate-error" hidden></p>
                    </div>
                    <div class="field field--full">
                        <label class="field__label" for="needs">Gambaran kebutuhan</label>
                        <textarea id="needs" name="needs" maxlength="600" placeholder="Misalnya: website profil bisnis dengan halaman layanan, galeri, dan tombol WhatsApp." aria-describedby="needs-hint needs-counter needs-error" required></textarea>
                        <div class="field__meta">
                            <p class="field__hint" id="needs-hint">Ceritakan tujuan, fitur, atau halaman yang Anda bayangkan.</p>
                            <span class="field__counter" id="needs-counter" data-counter-for="needs">0 / 600</span>
                        </div>
                        <p class="field__error" id="needs-error" hidden></p>
                    </div>
                    <div class="field field--full">
                        <label class="field__label" for="additional_info">Informasi tambahan <span class="field__optional">Opsional</span></label>
                        <textarea id="additional_info" name="additional_info" maxlength="400" placeholder="Tautan referensi, tenggat, atau hal lain yang perlu kami tahu." aria-describedby="additional-hint additional-counter additional_info-error"></textarea>
                        <div class="field__meta">
                            <p class="field__hint" id="additional-hint">Boleh dikosongkan jika tidak ada.</p>
                            <span class="field__counter" id="additional-counter" data-counter-for="additional_info">0 / 400</span>
                        </div>
                        <p class="field__error" id="additional_info-error" hidden></p>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn--primary btn--wide" type="submit">
                        <?= icon('whatsapp') ?>
                        <span>Lanjutkan ke WhatsApp</span>
                    </button>
                    <p class="form-actions__note">Anda akan diarahkan ke WhatsApp dengan pesan yang sudah terisi. Pesan belum terkirim sebelum Anda menekan tombol kirim di WhatsApp.</p>
                    <noscript>
                        <p class="form-actions__note">Formulir interaktif membutuhkan JavaScript. <a class="link-arrow" href="<?= e($consultUrl) ?>" target="_blank" rel="noopener noreferrer">Konsultasi via WhatsApp <?= icon('arrow-right') ?></a></p>
                    </noscript>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require KAV_APP . '/views/footer.php'; ?>
