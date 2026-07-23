<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$success = '';
$activeTab = $_GET['tab'] ?? 'global';

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $type = $_POST['_type'] ?? '';

    if ($type === 'global') {
        // Update site-wide settings
        $globalFields = [
            'seo_site_url', 'seo_site_name_id', 'seo_site_name_en',
            'seo_google_analytics', 'seo_google_verification', 'seo_twitter_handle',
        ];
        $stmt = $db->prepare("INSERT INTO company_profile (`key`, value) VALUES (?, ?) ON DUPLICATE KEY UPDATE value=VALUES(value)");
        foreach ($globalFields as $field) {
            $stmt->execute([$field, $_POST[$field] ?? '']);
        }
        $success = 'Pengaturan global SEO berhasil disimpan!';

    } elseif ($type === 'page') {
        $pageKey = $_POST['page_key'] ?? '';
        if ($pageKey) {
            $stmt = $db->prepare("INSERT INTO seo_settings (page_key, page_label, title_id, title_en, description_id, description_en, keywords_id, keywords_en, og_image)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)
                ON DUPLICATE KEY UPDATE
                    title_id=VALUES(title_id), title_en=VALUES(title_en),
                    description_id=VALUES(description_id), description_en=VALUES(description_en),
                    keywords_id=VALUES(keywords_id), keywords_en=VALUES(keywords_en),
                    og_image=VALUES(og_image)");
            $stmt->execute([
                $pageKey,
                $_POST['page_label']    ?? $pageKey,
                $_POST['title_id']      ?? '',
                $_POST['title_en']      ?? '',
                $_POST['description_id']?? '',
                $_POST['description_en']?? '',
                $_POST['keywords_id']   ?? '',
                $_POST['keywords_en']   ?? '',
                $_POST['og_image']      ?? '',
            ]);
            $success = 'SEO halaman "' . htmlspecialchars($_POST['page_label'] ?? $pageKey) . '" berhasil disimpan!';
        }
        $activeTab = 'pages';
    }
}

// Load data
$globalRows = $db->query("SELECT `key`, value FROM company_profile WHERE `key` LIKE 'seo_%'")->fetchAll(PDO::FETCH_KEY_PAIR);
$seoPages   = $db->query("SELECT * FROM seo_settings ORDER BY id")->fetchAll();
$editPage   = null;
if (isset($_GET['edit'])) {
    $s = $db->prepare("SELECT * FROM seo_settings WHERE page_key=?");
    $s->execute([$_GET['edit']]);
    $editPage = $s->fetch();
    $activeTab = 'pages';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>SEO Settings - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>

<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">🔍 SEO Settings</h1>
        <p class="text-gray-500 mt-1">Kelola meta title, description, keywords, dan Open Graph per halaman</p>
    </div>

    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-6 flex items-center gap-2">
        <span>✅</span> <?= $success ?>
    </div>
    <?php endif; ?>

    <!-- Tabs -->
    <div class="flex gap-2 mb-6 border-b border-gray-200">
        <a href="?tab=global" class="px-4 py-2 font-semibold text-sm rounded-t-lg <?= $activeTab === 'global' ? 'bg-white border border-b-white text-gray-800 -mb-px' : 'text-gray-500 hover:text-gray-700' ?>">
            🌐 Global SEO
        </a>
        <a href="?tab=pages" class="px-4 py-2 font-semibold text-sm rounded-t-lg <?= $activeTab === 'pages' ? 'bg-white border border-b-white text-gray-800 -mb-px' : 'text-gray-500 hover:text-gray-700' ?>">
            📄 Per Halaman
        </a>
    </div>

    <!-- ── TAB: GLOBAL ───────────────────────────────────────── -->
    <?php if ($activeTab === 'global'): ?>
    <div class="bg-white rounded-xl shadow-sm p-6">
        <h2 class="font-bold text-gray-700 text-lg mb-5 pb-2 border-b">🌐 Pengaturan SEO Global</h2>
        <form method="POST" class="space-y-5">
            <input type="hidden" name="_type" value="global">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-600 mb-1">URL Website (tanpa trailing slash)</label>
                    <input type="url" name="seo_site_url" value="<?= htmlspecialchars($globalRows['seo_site_url'] ?? '') ?>"
                        placeholder="https://bintanglimasolutions.com"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                    <p class="text-xs text-gray-400 mt-1">Dipakai untuk canonical URL dan Open Graph</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Website (Indonesia)</label>
                    <input type="text" name="seo_site_name_id" value="<?= htmlspecialchars($globalRows['seo_site_name_id'] ?? '') ?>"
                        placeholder="Bintang Lima Solutions"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Website (English)</label>
                    <input type="text" name="seo_site_name_en" value="<?= htmlspecialchars($globalRows['seo_site_name_en'] ?? '') ?>"
                        placeholder="Bintang Lima Solutions"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
            </div>

            <div class="border-t pt-5">
                <h3 class="font-semibold text-gray-700 mb-4">📊 Analytics & Verification</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Google Analytics ID</label>
                        <input type="text" name="seo_google_analytics" value="<?= htmlspecialchars($globalRows['seo_google_analytics'] ?? '') ?>"
                            placeholder="G-XXXXXXXXXX atau UA-XXXXXXX"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                        <p class="text-xs text-gray-400 mt-1">Isi ini untuk track pengunjung secara otomatis</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Google Search Console Verification</label>
                        <input type="text" name="seo_google_verification" value="<?= htmlspecialchars($globalRows['seo_google_verification'] ?? '') ?>"
                            placeholder="xxxxxxxxxxxxxxxxxxxx"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                        <p class="text-xs text-gray-400 mt-1">Dari Google Search Console → Settings → Ownership verification</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Twitter / X Handle</label>
                        <input type="text" name="seo_twitter_handle" value="<?= htmlspecialchars($globalRows['seo_twitter_handle'] ?? '') ?>"
                            placeholder="@namausername"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-100 rounded-lg p-4 text-sm text-blue-700">
                <p class="font-semibold mb-1">💡 Tips SEO</p>
                <ul class="space-y-1 text-blue-600">
                    <li>• Daftarkan website ke <a href="https://search.google.com/search-console" target="_blank" class="underline">Google Search Console</a></li>
                    <li>• Submit sitemap: <code class="bg-blue-100 px-1 rounded">[URL website]/sitemap.xml</code></li>
                    <li>• Pastikan setiap halaman punya title &lt; 60 karakter dan description &lt; 160 karakter</li>
                </ul>
            </div>

            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition">
                💾 Simpan Pengaturan Global
            </button>
        </form>
    </div>

    <!-- ── TAB: PER HALAMAN ──────────────────────────────────── -->
    <?php else: ?>
    <div class="space-y-4">

        <?php if ($editPage): ?>
        <!-- Edit form -->
        <div class="bg-white rounded-xl shadow-sm p-6">
            <div class="flex items-center justify-between mb-5 pb-2 border-b">
                <h2 class="font-bold text-gray-700 text-lg">✏️ Edit SEO: <?= htmlspecialchars($editPage['page_label']) ?></h2>
                <a href="?tab=pages" class="text-sm text-gray-500 hover:text-gray-800">← Kembali</a>
            </div>
            <form method="POST" class="space-y-4">
                <input type="hidden" name="_type" value="page">
                <input type="hidden" name="page_key" value="<?= htmlspecialchars($editPage['page_key']) ?>">
                <input type="hidden" name="page_label" value="<?= htmlspecialchars($editPage['page_label']) ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">
                            Title (Indonesia)
                            <span class="text-gray-400 font-normal" id="title_id_count"><?= mb_strlen($editPage['title_id'] ?? '') ?>/60</span>
                        </label>
                        <input type="text" name="title_id" id="title_id_input" maxlength="70"
                            value="<?= htmlspecialchars($editPage['title_id'] ?? '') ?>"
                            oninput="updateCount('title_id_input','title_id_count',60)"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                        <p class="text-xs text-gray-400 mt-0.5">Idealnya 50-60 karakter</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">
                            Title (English)
                            <span class="text-gray-400 font-normal" id="title_en_count"><?= mb_strlen($editPage['title_en'] ?? '') ?>/60</span>
                        </label>
                        <input type="text" name="title_en" id="title_en_input" maxlength="70"
                            value="<?= htmlspecialchars($editPage['title_en'] ?? '') ?>"
                            oninput="updateCount('title_en_input','title_en_count',60)"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">
                            Description (Indonesia)
                            <span class="text-gray-400 font-normal" id="desc_id_count"><?= mb_strlen($editPage['description_id'] ?? '') ?>/160</span>
                        </label>
                        <textarea name="description_id" id="desc_id_input" rows="3" maxlength="200"
                            oninput="updateCount('desc_id_input','desc_id_count',160)"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($editPage['description_id'] ?? '') ?></textarea>
                        <p class="text-xs text-gray-400 mt-0.5">Idealnya 120-160 karakter</p>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">
                            Description (English)
                            <span class="text-gray-400 font-normal" id="desc_en_count"><?= mb_strlen($editPage['description_en'] ?? '') ?>/160</span>
                        </label>
                        <textarea name="description_en" id="desc_en_input" rows="3" maxlength="200"
                            oninput="updateCount('desc_en_input','desc_en_count',160)"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($editPage['description_en'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Keywords (Indonesia) — pisah dengan koma</label>
                        <textarea name="keywords_id" rows="2"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($editPage['keywords_id'] ?? '') ?></textarea>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-600 mb-1">Keywords (English)</label>
                        <textarea name="keywords_en" rows="2"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars($editPage['keywords_en'] ?? '') ?></textarea>
                    </div>
                    <div class="md:col-span-2">
                        <?php
                            $field_name  = 'og_image';
                            $field_value = $editPage['og_image'] ?? '';
                            $folder      = 'seo';
                            $label       = 'OG Image (gambar saat share ke WhatsApp/Facebook) — rasio 1200×630px';
                            include __DIR__ . '/partials/image_upload.php';
                        ?>
                    </div>
                </div>

                <!-- Preview SERP -->
                <div class="bg-gray-50 border border-gray-200 rounded-xl p-4">
                    <p class="text-xs font-semibold text-gray-500 mb-3 uppercase tracking-wide">Preview Google Search Result</p>
                    <div class="font-sans">
                        <p class="text-blue-700 text-lg font-medium leading-tight" id="serp_title"><?= htmlspecialchars($editPage['title_id'] ?? '') ?></p>
                        <p class="text-green-700 text-sm mt-0.5"><?= htmlspecialchars($globalRows['seo_site_url'] ?? 'https://bintanglimasolutions.com') ?></p>
                        <p class="text-gray-600 text-sm mt-1 leading-relaxed" id="serp_desc"><?= htmlspecialchars($editPage['description_id'] ?? '') ?></p>
                    </div>
                </div>

                <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition">
                    💾 Simpan SEO Halaman
                </button>
            </form>
        </div>

        <?php else: ?>
        <!-- Page list -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b bg-gray-50">
                <h2 class="font-bold text-gray-700">📄 SEO Per Halaman</h2>
                <p class="text-sm text-gray-500 mt-0.5">Klik Edit untuk mengubah title, description, dan keywords setiap halaman</p>
            </div>
            <table class="w-full">
                <thead>
                    <tr class="border-b bg-gray-50 text-xs font-semibold text-gray-500 uppercase tracking-wide">
                        <th class="px-4 py-3 text-left">Halaman</th>
                        <th class="px-4 py-3 text-left">Title (ID)</th>
                        <th class="px-4 py-3 text-left hidden md:table-cell">Description</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    <?php foreach ($seoPages as $p): ?>
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <p class="font-semibold text-gray-800 text-sm"><?= htmlspecialchars($p['page_label']) ?></p>
                            <p class="text-xs text-gray-400 font-mono"><?= htmlspecialchars($p['page_key']) ?></p>
                        </td>
                        <td class="px-4 py-3 max-w-xs">
                            <p class="text-sm text-gray-700 truncate"><?= htmlspecialchars($p['title_id'] ?? '-') ?></p>
                            <?php $tLen = mb_strlen($p['title_id'] ?? ''); ?>
                            <p class="text-xs <?= $tLen > 60 ? 'text-red-500' : ($tLen >= 50 ? 'text-green-600' : 'text-gray-400') ?>">
                                <?= $tLen ?> karakter <?= $tLen > 60 ? '⚠ terlalu panjang' : ($tLen >= 50 ? '✓ ideal' : '') ?>
                            </p>
                        </td>
                        <td class="px-4 py-3 max-w-xs hidden md:table-cell">
                            <p class="text-sm text-gray-500 truncate"><?= htmlspecialchars(substr($p['description_id'] ?? '-', 0, 80)) ?>...</p>
                            <?php $dLen = mb_strlen($p['description_id'] ?? ''); ?>
                            <p class="text-xs <?= $dLen > 160 ? 'text-red-500' : ($dLen >= 120 ? 'text-green-600' : 'text-gray-400') ?>">
                                <?= $dLen ?> karakter
                            </p>
                        </td>
                        <td class="px-4 py-3">
                            <?php
                            $tOk = mb_strlen($p['title_id'] ?? '') >= 30;
                            $dOk = mb_strlen($p['description_id'] ?? '') >= 80;
                            ?>
                            <?php if ($tOk && $dOk): ?>
                            <span class="bg-green-100 text-green-700 px-2 py-0.5 rounded-full text-xs font-semibold">✓ OK</span>
                            <?php else: ?>
                            <span class="bg-yellow-100 text-yellow-700 px-2 py-0.5 rounded-full text-xs font-semibold">⚠ Perlu diisi</span>
                            <?php endif; ?>
                        </td>
                        <td class="px-4 py-3">
                            <a href="?tab=pages&edit=<?= urlencode($p['page_key']) ?>"
                               class="text-blue-600 hover:text-blue-800 font-semibold text-sm">Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                    <?php if (empty($seoPages)): ?>
                    <tr><td colspan="5" class="px-4 py-8 text-center text-gray-400">
                        Belum ada data. <a href="javascript:void(0)" class="text-blue-600">Jalankan fix_seo.sql dulu di phpMyAdmin</a>
                    </td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <?php endif; ?>
    </div>
    <?php endif; ?>
</div>

<script>
function updateCount(inputId, countId, max) {
    const input = document.getElementById(inputId);
    const count = document.getElementById(countId);
    if (!input || !count) return;
    const len = input.value.length;
    count.textContent = len + '/' + max;
    count.className = len > max ? 'text-red-500 font-normal' : (len >= max * 0.85 ? 'text-green-600 font-normal' : 'text-gray-400 font-normal');

    // Update SERP preview
    if (inputId === 'title_id_input') {
        const el = document.getElementById('serp_title');
        if (el) el.textContent = input.value;
    }
    if (inputId === 'desc_id_input') {
        const el = document.getElementById('serp_desc');
        if (el) el.textContent = input.value;
    }
}
</script>
</body>
</html>
