<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fields = [
        'name', 'tagline_id', 'tagline_en', 'logo_url', 'address', 'phone', 'email',
        'about_id', 'about_en', 'maps_embed_url', 'hero_image_url',
        'hero_title_id', 'hero_title_en', 'hero_subtitle_id', 'hero_subtitle_en',
        'whatsapp_message_id', 'whatsapp_message_en',
        // Homepage section texts
        'home_portfolio_title_id', 'home_portfolio_title_en',
        'home_portfolio_subtitle_id', 'home_portfolio_subtitle_en',
        'home_services_title_id', 'home_services_title_en',
        'home_services_subtitle_id', 'home_services_subtitle_en',
        'home_about_title_id', 'home_about_title_en',
        'home_testimonials_title_id', 'home_testimonials_title_en',
        'home_testimonials_subtitle_id', 'home_testimonials_subtitle_en',
        'home_view_all_btn_id', 'home_view_all_btn_en',
        'home_more_about_btn_id', 'home_more_about_btn_en',
        'home_explore_btn_id', 'home_explore_btn_en',
        'home_portfolio_btn_id', 'home_portfolio_btn_en',
        'home_chat_product_btn_id', 'home_chat_product_btn_en',
        // CTA
        'cta_title_id', 'cta_title_en',
        'cta_subtitle_id', 'cta_subtitle_en',
        'cta_button_id', 'cta_button_en',
        // Footer
        'footer_copyright_id', 'footer_copyright_en',
        'footer_services_title_id', 'footer_services_title_en',
        'footer_company_title_id', 'footer_company_title_en',
        // UI Labels
        'ui_contact_consultant_id', 'ui_contact_consultant_en',
        'ui_view_details_id', 'ui_view_details_en',
        'ui_learn_more_id', 'ui_learn_more_en',
        'ui_footer_copyright_id', 'ui_footer_copyright_en',
        'ui_footer_services_id', 'ui_footer_services_en',
        'ui_footer_company_id', 'ui_footer_company_en',
        // Footer colors
        'footer_bg_color', 'footer_text_color', 'footer_accent_color',
    ];
    $stmt = $db->prepare("INSERT INTO company_profile (`key`, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value=VALUES(value)");
    foreach ($fields as $field) {
        $stmt->execute([$field, $_POST[$field] ?? '']);
    }
    $success = 'Company profile berhasil disimpan!';
}

$rows = $db->query("SELECT `key`, value FROM company_profile")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Company Profile - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-4xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-extrabold text-gray-800 mb-6">⚙️ Company Profile</h1>
    <?php if ($success): ?>
    <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-6"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">Identitas Perusahaan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <?php
                $fields = [
                    ['name'=>'name',      'label'=>'Nama Perusahaan',   'type'=>'text'],
                    ['name'=>'address',   'label'=>'Alamat',            'type'=>'text'],
                    ['name'=>'phone',     'label'=>'Telepon / WA',      'type'=>'text'],
                    ['name'=>'email',     'label'=>'Email',             'type'=>'email'],
                ];
                foreach ($fields as $f): ?>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1"><?= $f['label'] ?></label>
                    <input type="<?= $f['type'] ?>" name="<?= $f['name'] ?>" value="<?= htmlspecialchars($rows[$f['name']] ?? '') ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <?php endforeach; ?>
                <!-- Logo upload -->
                <div class="md:col-span-2">
                <?php
                    $field_name  = 'logo_url';
                    $field_value = $rows['logo_url'] ?? '';
                    $folder      = 'logo';
                    $label       = 'Logo Perusahaan';
                    include __DIR__ . '/partials/image_upload.php';
                ?>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">Tagline</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tagline (Indonesia)</label>
                    <textarea name="tagline_id" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['tagline_id'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tagline (English)</label>
                    <textarea name="tagline_en" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['tagline_en'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">Hero Section (Homepage)</h2>
            <div class="mb-4">
                <?php
                    $field_name  = 'hero_image_url';
                    $field_value = $rows['hero_image_url'] ?? '/images/slider/mns.png';
                    $folder      = 'hero';
                    $label       = 'Foto Background Hero (URL atau upload)';
                    include __DIR__ . '/partials/image_upload.php';
                ?>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Hero Title (Indonesia) <span class="text-gray-400 font-normal">— bisa pakai HTML</span></label>
                    <textarea name="hero_title_id" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['hero_title_id'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Hero Title (English)</label>
                    <textarea name="hero_title_en" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['hero_title_en'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Hero Subtitle (Indonesia)</label>
                    <textarea name="hero_subtitle_id" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['hero_subtitle_id'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Hero Subtitle (English)</label>
                    <textarea name="hero_subtitle_en" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['hero_subtitle_en'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">Tentang Perusahaan</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Deskripsi (Indonesia)</label>
                    <textarea name="about_id" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['about_id'] ?? '') ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Deskripsi (English)</label>
                    <textarea name="about_en" rows="4" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['about_en'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">Teks Section Homepage</h2>
            <div class="space-y-4">
                <?php
                $homeFields = [
                    ['id'=>'home_portfolio_title_id',    'en'=>'home_portfolio_title_en',    'label'=>'Judul Section Portfolio'],
                    ['id'=>'home_portfolio_subtitle_id', 'en'=>'home_portfolio_subtitle_en', 'label'=>'Subjudul Section Portfolio'],
                    ['id'=>'home_services_title_id',     'en'=>'home_services_title_en',     'label'=>'Judul Section Layanan'],
                    ['id'=>'home_services_subtitle_id',  'en'=>'home_services_subtitle_en',  'label'=>'Subjudul Section Layanan'],
                    ['id'=>'home_about_title_id',        'en'=>'home_about_title_en',        'label'=>'Judul Section Tentang'],
                    ['id'=>'home_testimonials_title_id', 'en'=>'home_testimonials_title_en', 'label'=>'Judul Section Testimonial'],
                    ['id'=>'home_testimonials_subtitle_id','en'=>'home_testimonials_subtitle_en','label'=>'Subjudul Section Testimonial'],
                ];
                foreach ($homeFields as $hf): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1"><?= $hf['label'] ?> (Indonesia)</label>
                        <input type="text" name="<?= $hf['id'] ?>" value="<?= htmlspecialchars($rows[$hf['id']] ?? '') ?>"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1"><?= $hf['label'] ?> (English)</label>
                        <input type="text" name="<?= $hf['en'] ?>" value="<?= htmlspecialchars($rows[$hf['en']] ?? '') ?>"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">Teks Tombol & CTA Banner</h2>
            <div class="space-y-4">
                <?php
                $btnFields = [
                    ['id'=>'home_explore_btn_id',  'en'=>'home_explore_btn_en',  'label'=>'Tombol Jelajahi Layanan'],
                    ['id'=>'home_portfolio_btn_id', 'en'=>'home_portfolio_btn_en','label'=>'Tombol Lihat Portfolio'],
                    ['id'=>'home_view_all_btn_id',  'en'=>'home_view_all_btn_en', 'label'=>'Tombol Lihat Semua Proyek'],
                    ['id'=>'home_more_about_btn_id','en'=>'home_more_about_btn_en','label'=>'Tombol Selengkapnya'],
                    ['id'=>'home_chat_product_btn_id','en'=>'home_chat_product_btn_en','label'=>'Tombol "Tanya Produk" di Carousel'],
                    ['id'=>'cta_title_id',          'en'=>'cta_title_en',         'label'=>'CTA - Judul'],
                    ['id'=>'cta_subtitle_id',       'en'=>'cta_subtitle_en',      'label'=>'CTA - Subjudul'],
                    ['id'=>'cta_button_id',         'en'=>'cta_button_en',        'label'=>'CTA - Teks Tombol'],
                ];
                foreach ($btnFields as $bf): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1"><?= $bf['label'] ?> (ID)</label>
                        <input type="text" name="<?= $bf['id'] ?>" value="<?= htmlspecialchars($rows[$bf['id']] ?? '') ?>"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1"><?= $bf['label'] ?> (EN)</label>
                        <input type="text" name="<?= $bf['en'] ?>" value="<?= htmlspecialchars($rows[$bf['en']] ?? '') ?>"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">Teks Footer</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Teks Copyright (ID)</label>
                    <input type="text" name="footer_copyright_id" value="<?= htmlspecialchars($rows['footer_copyright_id'] ?? $rows['name'] ?? '') ?>"
                        placeholder="Nama perusahaan Anda"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Teks Copyright (EN)</label>
                    <input type="text" name="footer_copyright_en" value="<?= htmlspecialchars($rows['footer_copyright_en'] ?? $rows['name'] ?? '') ?>"
                        placeholder="Your company name"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Judul Kolom Layanan (ID)</label>
                    <input type="text" name="footer_services_title_id" value="<?= htmlspecialchars($rows['footer_services_title_id'] ?? 'Layanan') ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Judul Kolom Layanan (EN)</label>
                    <input type="text" name="footer_services_title_en" value="<?= htmlspecialchars($rows['footer_services_title_en'] ?? 'Services') ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Judul Kolom Perusahaan (ID)</label>
                    <input type="text" name="footer_company_title_id" value="<?= htmlspecialchars($rows['footer_company_title_id'] ?? 'Perusahaan') ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Judul Kolom Perusahaan (EN)</label>
                    <input type="text" name="footer_company_title_en" value="<?= htmlspecialchars($rows['footer_company_title_en'] ?? 'Company') ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-3">ℹ️ Konten lainnya (alamat, telepon, email, logo) diambil dari section Identitas Perusahaan di atas.</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">🔘 Label Tombol (Header & Footer)</h2>
            <p class="text-sm text-gray-500 mb-4">Teks tombol yang muncul di Header dan Footer website</p>
            <div class="space-y-4">
                <?php
                $uiFields = [
                    ['id'=>'ui_contact_consultant_id', 'en'=>'ui_contact_consultant_en', 'label'=>'Tombol "Hubungi Konsultan" (Header & Footer)', 'default_id'=>'Hubungi Konsultan', 'default_en'=>'Contact Consultant'],
                    ['id'=>'ui_view_details_id',       'en'=>'ui_view_details_en',       'label'=>'Tombol "Lihat Detail" (Card Layanan)',        'default_id'=>'Lihat Detail',       'default_en'=>'View Details'],
                    ['id'=>'ui_learn_more_id',         'en'=>'ui_learn_more_en',         'label'=>'Tombol "Pelajari Lebih Lanjut"',             'default_id'=>'Pelajari Lebih Lanjut','default_en'=>'Learn More'],
                    ['id'=>'ui_footer_copyright_id',   'en'=>'ui_footer_copyright_en',   'label'=>'Teks Copyright Footer',                      'default_id'=>'',   'default_en'=>''],
                    ['id'=>'ui_footer_services_id',    'en'=>'ui_footer_services_en',    'label'=>'Judul Kolom Layanan di Footer',              'default_id'=>'Layanan',            'default_en'=>'Services'],
                    ['id'=>'ui_footer_company_id',     'en'=>'ui_footer_company_en',     'label'=>'Judul Kolom Perusahaan di Footer',           'default_id'=>'Perusahaan',         'default_en'=>'Company'],
                ];
                foreach ($uiFields as $uf): ?>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1"><?= $uf['label'] ?> (Indonesia)</label>
                        <input type="text" name="<?= $uf['id'] ?>"
                            value="<?= htmlspecialchars($rows[$uf['id']] ?? $uf['default_id']) ?>"
                            placeholder="<?= htmlspecialchars($uf['default_id']) ?>"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1"><?= $uf['label'] ?> (English)</label>
                        <input type="text" name="<?= $uf['en'] ?>"
                            value="<?= htmlspecialchars($rows[$uf['en']] ?? $uf['default_en']) ?>"
                            placeholder="<?= htmlspecialchars($uf['default_en']) ?>"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6">
            <h2 class="font-bold text-gray-700 text-lg mb-4 pb-2 border-b">🎨 Warna Footer</h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-2">Background Footer</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="footer_bg_color" value="<?= htmlspecialchars($rows['footer_bg_color'] ?? '#111827') ?>"
                            class="w-12 h-10 rounded-lg border border-gray-300 cursor-pointer p-0.5">
                        <input type="text" id="footer_bg_color_text" value="<?= htmlspecialchars($rows['footer_bg_color'] ?? '#111827') ?>"
                            oninput="document.querySelector('[name=footer_bg_color]').value=this.value"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-2">Warna Teks</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="footer_text_color" value="<?= htmlspecialchars($rows['footer_text_color'] ?? '#9ca3af') ?>"
                            class="w-12 h-10 rounded-lg border border-gray-300 cursor-pointer p-0.5">
                        <input type="text" value="<?= htmlspecialchars($rows['footer_text_color'] ?? '#9ca3af') ?>"
                            oninput="document.querySelector('[name=footer_text_color]').value=this.value"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-2">Warna Aksen (icon, tombol)</label>
                    <div class="flex items-center gap-3">
                        <input type="color" name="footer_accent_color" value="<?= htmlspecialchars($rows['footer_accent_color'] ?? '#ef4444') ?>"
                            class="w-12 h-10 rounded-lg border border-gray-300 cursor-pointer p-0.5">
                        <input type="text" value="<?= htmlspecialchars($rows['footer_accent_color'] ?? '#ef4444') ?>"
                            oninput="document.querySelector('[name=footer_accent_color]').value=this.value"
                            class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                </div>
            </div>
            <!-- Preview -->
            <div id="footer_preview" class="mt-4 rounded-xl p-4 text-sm" style="background: <?= htmlspecialchars($rows['footer_bg_color'] ?? '#111827') ?>; color: <?= htmlspecialchars($rows['footer_text_color'] ?? '#9ca3af') ?>">
                <p class="font-bold" style="color: white">Preview Footer</p>
                <p class="mt-1">Nama Perusahaan &bull; Alamat &bull; Telepon</p>
                <span class="inline-block mt-2 px-3 py-1 text-xs rounded font-bold text-white" style="background: <?= htmlspecialchars($rows['footer_accent_color'] ?? '#ef4444') ?>">Hubungi Kami</span>
            </div>
        </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Pesan WA Default (Indonesia)</label>
                    <input type="text" name="whatsapp_message_id" value="<?= htmlspecialchars($rows['whatsapp_message_id'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Pesan WA Default (English)</label>
                    <input type="text" name="whatsapp_message_en" value="<?= htmlspecialchars($rows['whatsapp_message_en'] ?? '') ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Google Maps Embed URL</label>
                    <textarea name="maps_embed_url" rows="3" placeholder="https://www.google.com/maps/embed?pb=..." class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($rows['maps_embed_url'] ?? '') ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">
                        Cara mendapatkan URL: Google Maps → cari lokasi → Share → Embed a map → copy URL dari src="<strong>...</strong>"<br>
                        URL harus diawali dengan: <code class="bg-gray-100 px-1 rounded">https://www.google.com/maps/embed?pb=</code>
                    </p>
                    <?php if (!empty($rows['maps_embed_url'])): ?>
                    <div class="mt-2 p-2 bg-gray-50 rounded-lg">
                        <p class="text-xs text-gray-500 mb-1">Preview:</p>
                        <?php if (strpos($rows['maps_embed_url'], 'google.com/maps') !== false): ?>
                        <iframe src="<?= htmlspecialchars($rows['maps_embed_url']) ?>" width="100%" height="200" style="border:0" loading="lazy"></iframe>
                        <?php else: ?>
                        <p class="text-xs text-red-500">⚠ URL tidak valid. Harus berisi google.com/maps</p>
                        <?php endif; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition text-lg">
            💾 Simpan Perubahan
        </button>
    </form>
</div>
</body>
</html>
