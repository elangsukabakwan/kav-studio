<?php

declare(strict_types=1);

require __DIR__ . '/../app/bootstrap.php';
require KAV_APP . '/contact.php';
start_session();

$websiteTypeOptions = [];
foreach ($services as $slug => $service) {
    $websiteTypeOptions[$slug] = $service['title'];
}
$websiteTypeOptions['belum-tahu'] = 'Belum tahu / masih bingung';

$formData = [
    'full_name' => '',
    'business_name' => '',
    'website_type' => '',
    'needs' => '',
    'budget_estimate' => '',
    'additional_info' => '',
];
$errors = [];
$formStartedAt = time();

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $postString = static fn (string $key): string => is_string($_POST[$key] ?? null) ? $_POST[$key] : '';

    $formData['full_name'] = normalize_single_line($postString('full_name'));
    $formData['business_name'] = normalize_single_line($postString('business_name'));
    $formData['website_type'] = normalize_single_line($postString('website_type'));
    $formData['needs'] = normalize_multiline($postString('needs'));
    $formData['budget_estimate'] = normalize_single_line($postString('budget_estimate'));
    $formData['additional_info'] = normalize_multiline($postString('additional_info'));

    $postedStartedAt = (int) $postString('form_started_at');
    $postedToken = $postString('csrf_token');
    $honeypot = trim($postString('company_site'));

    if ($honeypot !== '') {
        $errors['_form'] = 'Pesan tidak dapat diproses. Silakan gunakan tombol WhatsApp di samping formulir.';
    } elseif (!hash_equals(csrf_token(), $postedToken)) {
        $errors['_form'] = 'Sesi formulir sudah berakhir. Muat ulang halaman ini, lalu coba kirim lagi.';
    } elseif ($postedStartedAt <= 0 || (time() - $postedStartedAt) < (int) config('contact.min_fill_seconds', 2)) {
        $errors['_form'] = 'Pengiriman terasa terlalu cepat. Periksa kembali isian Anda, lalu kirim ulang.';
    } else {
        if ($formData['full_name'] === '') {
            $errors['full_name'] = 'Nama lengkap perlu diisi.';
        } elseif (mb_strlen($formData['full_name'], 'UTF-8') < 2) {
            $errors['full_name'] = 'Nama terlalu pendek.';
        } elseif (mb_strlen($formData['full_name'], 'UTF-8') > 70) {
            $errors['full_name'] = 'Nama maksimal 70 karakter.';
        }

        if ($formData['business_name'] === '') {
            $errors['business_name'] = 'Nama bisnis perlu diisi.';
        } elseif (mb_strlen($formData['business_name'], 'UTF-8') < 2) {
            $errors['business_name'] = 'Nama bisnis terlalu pendek.';
        } elseif (mb_strlen($formData['business_name'], 'UTF-8') > 90) {
            $errors['business_name'] = 'Nama bisnis maksimal 90 karakter.';
        }

        if ($formData['website_type'] === '' || !array_key_exists($formData['website_type'], $websiteTypeOptions)) {
            $errors['website_type'] = 'Pilih jenis website yang Anda butuhkan.';
            $formData['website_type'] = '';
        }

        if ($formData['needs'] === '') {
            $errors['needs'] = 'Gambaran kebutuhan perlu diisi.';
        } elseif (mb_strlen($formData['needs'], 'UTF-8') < 10) {
            $errors['needs'] = 'Tambahkan sedikit detail agar KAV bisa memahami kebutuhan Anda (minimal 10 karakter).';
        } elseif (mb_strlen($formData['needs'], 'UTF-8') > 600) {
            $errors['needs'] = 'Gambaran kebutuhan maksimal 600 karakter.';
        }

        if (mb_strlen($formData['budget_estimate'], 'UTF-8') > 100) {
            $errors['budget_estimate'] = 'Estimasi anggaran maksimal 100 karakter.';
        }

        if (mb_strlen($formData['additional_info'], 'UTF-8') > 400) {
            $errors['additional_info'] = 'Informasi tambahan maksimal 400 karakter.';
        }
    }

    if ($errors === []) {
        $lastSubmission = (int) ($_SESSION['last_consultation_at'] ?? 0);
        if ($lastSubmission > 0 && (time() - $lastSubmission) < (int) config('contact.rate_limit_seconds', 60)) {
            $errors['_form'] = 'Formulir baru saja dikirim. Tunggu sebentar sebelum mengirim lagi, atau lanjutkan lewat WhatsApp.';
        } else {
            $ipHash = client_ip_hash();
            if ($ipHash !== null) {
                try {
                    $stmt = db()->prepare('SELECT COUNT(*) FROM consultation_leads WHERE ip_hash = :ip_hash AND created_at >= (NOW() - INTERVAL 10 MINUTE)');
                    $stmt->execute(['ip_hash' => $ipHash]);
                    if ((int) $stmt->fetchColumn() >= (int) config('contact.max_submissions_per_10_minutes', 3)) {
                        $errors['_form'] = 'Batas pengiriman formulir tercapai untuk sementara. Silakan gunakan tombol WhatsApp.';
                    }
                } catch (Throwable $e) {
                    app_log('Gagal memeriksa batas pengiriman: ' . $e->getMessage());
                }
            }
        }
    }

    if ($errors === []) {
        $lead = [
            'full_name' => $formData['full_name'],
            'business_name' => $formData['business_name'],
            'website_type' => $formData['website_type'],
            'needs' => $formData['needs'],
            'budget_estimate' => $formData['budget_estimate'],
            'additional_info' => $formData['additional_info'],
        ];

        try {
            $stmt = db()->prepare('INSERT INTO consultation_leads (full_name, business_name, website_type, needs, budget_estimate, additional_info, ip_hash) VALUES (:full_name, :business_name, :website_type, :needs, :budget_estimate, :additional_info, :ip_hash)');
            $stmt->execute([
                'full_name' => $lead['full_name'],
                'business_name' => $lead['business_name'],
                'website_type' => $lead['website_type'],
                'needs' => $lead['needs'],
                'budget_estimate' => $lead['budget_estimate'] !== '' ? $lead['budget_estimate'] : null,
                'additional_info' => $lead['additional_info'] !== '' ? $lead['additional_info'] : null,
                'ip_hash' => $ipHash,
            ]);
        } catch (Throwable $e) {
            app_log('Gagal menyimpan lead konsultasi: ' . $e->getMessage());
            $errors['_form'] = 'Maaf, formulir belum dapat diproses saat ini. Silakan coba lagi atau gunakan tombol WhatsApp.';
        }

        if ($errors === []) {
            $_SESSION['last_consultation_at'] = time();
            regenerate_csrf_token();

            $messageLead = $lead;
            $messageLead['website_type_label'] = $websiteTypeOptions[$lead['website_type']];
            redirect(whatsapp_url(whatsapp_message_from_lead($messageLead)), 303);
        }
    }

    $formStartedAt = time();
    http_response_code(422);
}

$consultUrl = whatsapp_url_for_service();
$socialLinks = social_links();
$needsDescribedBy = 'needs-hint needs-counter' . (isset($errors['needs']) ? ' needs-error' : '');
$budgetDescribedBy = 'budget-hint budget-counter' . (isset($errors['budget_estimate']) ? ' budget_estimate-error' : '');
$additionalDescribedBy = 'additional-hint additional-counter' . (isset($errors['additional_info']) ? ' additional_info-error' : '');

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
<?php if ($errors !== []) : ?>
            <div class="form-alert" id="form-errors" role="alert">
                <strong>Formulir belum terkirim</strong>
                <ul>
<?php foreach ($errors as $field => $message) : ?>
<?php if ($field === '_form') : ?>
                    <li><?= e($message) ?></li>
<?php else : ?>
                    <li><a href="#<?= e($field) ?>"><?= e($message) ?></a></li>
<?php endif; ?>
<?php endforeach; ?>
                </ul>
            </div>
<?php endif; ?>
            <form class="contact-form" action="kontak.php#form-konsultasi" method="post" novalidate>
                <?= csrf_field() ?>
                <input type="hidden" name="form_started_at" value="<?= e((string) $formStartedAt) ?>">
                <div class="hp-field" aria-hidden="true">
                    <label for="company_site">Kolom ini tidak perlu diisi</label>
                    <input type="text" id="company_site" name="company_site" tabindex="-1" autocomplete="off">
                </div>
                <div class="form-grid">
                    <div class="field<?= isset($errors['full_name']) ? ' field--error' : '' ?>">
                        <label class="field__label" for="full_name">Nama lengkap</label>
                        <input type="text" id="full_name" name="full_name" value="<?= e($formData['full_name']) ?>" maxlength="70" autocomplete="name" placeholder="Nama Anda" required<?= isset($errors['full_name']) ? ' aria-invalid="true" aria-describedby="full_name-error"' : '' ?>>
<?php if (isset($errors['full_name'])) : ?>
                        <p class="field__error" id="full_name-error"><?= e($errors['full_name']) ?></p>
<?php endif; ?>
                    </div>
                    <div class="field<?= isset($errors['business_name']) ? ' field--error' : '' ?>">
                        <label class="field__label" for="business_name">Nama bisnis</label>
                        <input type="text" id="business_name" name="business_name" value="<?= e($formData['business_name']) ?>" maxlength="90" autocomplete="organization" placeholder="Contoh: Dapur Rasa" required<?= isset($errors['business_name']) ? ' aria-invalid="true" aria-describedby="business_name-error"' : '' ?>>
<?php if (isset($errors['business_name'])) : ?>
                        <p class="field__error" id="business_name-error"><?= e($errors['business_name']) ?></p>
<?php endif; ?>
                    </div>
                    <div class="field<?= isset($errors['website_type']) ? ' field--error' : '' ?>">
                        <label class="field__label" for="website_type">Jenis website yang dibutuhkan</label>
                        <select id="website_type" name="website_type" required<?= isset($errors['website_type']) ? ' aria-invalid="true" aria-describedby="website_type-error"' : '' ?>>
                            <option value="" disabled<?= $formData['website_type'] === '' ? ' selected' : '' ?>>Pilih jenis website</option>
<?php foreach ($websiteTypeOptions as $value => $label) : ?>
                            <option value="<?= e($value) ?>"<?= $formData['website_type'] === $value ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach; ?>
                        </select>
<?php if (isset($errors['website_type'])) : ?>
                        <p class="field__error" id="website_type-error"><?= e($errors['website_type']) ?></p>
<?php endif; ?>
                    </div>
                    <div class="field<?= isset($errors['budget_estimate']) ? ' field--error' : '' ?>">
                        <label class="field__label" for="budget_estimate">Estimasi anggaran <span class="field__optional">Opsional</span></label>
                        <input type="text" id="budget_estimate" name="budget_estimate" value="<?= e($formData['budget_estimate']) ?>" maxlength="100" placeholder="Belum tahu juga boleh" aria-describedby="<?= e($budgetDescribedBy) ?>"<?= isset($errors['budget_estimate']) ? ' aria-invalid="true"' : '' ?>>
                        <div class="field__meta">
                            <p class="field__hint" id="budget-hint">Tulis kisaran yang Anda bayangkan, bila sudah ada.</p>
                            <span class="field__counter" id="budget-counter" data-counter-for="budget_estimate"><?= e((string) mb_strlen($formData['budget_estimate'], 'UTF-8')) ?> / 100</span>
                        </div>
<?php if (isset($errors['budget_estimate'])) : ?>
                        <p class="field__error" id="budget_estimate-error"><?= e($errors['budget_estimate']) ?></p>
<?php endif; ?>
                    </div>
                    <div class="field field--full<?= isset($errors['needs']) ? ' field--error' : '' ?>">
                        <label class="field__label" for="needs">Gambaran kebutuhan</label>
                        <textarea id="needs" name="needs" maxlength="600" placeholder="Misalnya: website profil bisnis dengan halaman layanan, galeri, dan tombol WhatsApp." aria-describedby="<?= e($needsDescribedBy) ?>" required<?= isset($errors['needs']) ? ' aria-invalid="true"' : '' ?>><?= e($formData['needs']) ?></textarea>
                        <div class="field__meta">
                            <p class="field__hint" id="needs-hint">Ceritakan tujuan, fitur, atau halaman yang Anda bayangkan.</p>
                            <span class="field__counter" id="needs-counter" data-counter-for="needs"><?= e((string) mb_strlen($formData['needs'], 'UTF-8')) ?> / 600</span>
                        </div>
<?php if (isset($errors['needs'])) : ?>
                        <p class="field__error" id="needs-error"><?= e($errors['needs']) ?></p>
<?php endif; ?>
                    </div>
                    <div class="field field--full<?= isset($errors['additional_info']) ? ' field--error' : '' ?>">
                        <label class="field__label" for="additional_info">Informasi tambahan <span class="field__optional">Opsional</span></label>
                        <textarea id="additional_info" name="additional_info" maxlength="400" placeholder="Tautan referensi, tenggat, atau hal lain yang perlu kami tahu." aria-describedby="<?= e($additionalDescribedBy) ?>"<?= isset($errors['additional_info']) ? ' aria-invalid="true"' : '' ?>><?= e($formData['additional_info']) ?></textarea>
                        <div class="field__meta">
                            <p class="field__hint" id="additional-hint">Boleh dikosongkan jika tidak ada.</p>
                            <span class="field__counter" id="additional-counter" data-counter-for="additional_info"><?= e((string) mb_strlen($formData['additional_info'], 'UTF-8')) ?> / 400</span>
                        </div>
<?php if (isset($errors['additional_info'])) : ?>
                        <p class="field__error" id="additional_info-error"><?= e($errors['additional_info']) ?></p>
<?php endif; ?>
                    </div>
                </div>
                <div class="form-actions">
                    <button class="btn btn--primary btn--wide" type="submit">
                        <?= icon('whatsapp') ?>
                        <span>Lanjutkan ke WhatsApp</span>
                    </button>
                    <p class="form-actions__note">Anda akan diarahkan ke WhatsApp dengan pesan yang sudah terisi. Pesan belum terkirim sebelum Anda menekan tombol kirim di WhatsApp.</p>
                </div>
            </form>
        </div>
    </div>
</section>
<?php require KAV_APP . '/views/footer.php'; ?>
