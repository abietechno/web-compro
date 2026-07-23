<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$success = '';
$error   = '';
$action  = $_GET['action'] ?? 'list';
$id      = (int)($_GET['id'] ?? 0);

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Parse gallery dari JSON (dikirim oleh JS)
    $galleryRaw = $_POST['gallery_json'] ?? '[]';
    $galleryArr = json_decode($galleryRaw, true);
    if (!is_array($galleryArr)) $galleryArr = [];

    // Parse feature cards dari JSON
    $cardsIdRaw = $_POST['feat_cards_id_json'] ?? '[]';
    $cardsEnRaw = $_POST['feat_cards_en_json'] ?? '[]';
    $cardsId = json_decode($cardsIdRaw, true);
    $cardsEn = json_decode($cardsEnRaw, true);
    if (!is_array($cardsId)) $cardsId = [];
    if (!is_array($cardsEn)) $cardsEn = [];

    $data = [
        'slug'           => trim($_POST['slug']),
        'icon_name'      => trim($_POST['icon_name']),
        'label_id'       => $_POST['label_id'],
        'label_en'       => $_POST['label_en'],
        'description_id' => $_POST['description_id'],
        'description_en' => $_POST['description_en'],
        'image_url'      => $_POST['image_url'],
        'features_id'    => json_encode(array_values(array_filter(array_map('trim', explode("\n", str_replace(["\r\n", "\r"], "\n", $_POST['features_id']))))), JSON_UNESCAPED_UNICODE),
        'features_en'    => json_encode(array_values(array_filter(array_map('trim', explode("\n", str_replace(["\r\n", "\r"], "\n", $_POST['features_en']))))), JSON_UNESCAPED_UNICODE),
        'gallery'        => json_encode(array_values($galleryArr), JSON_UNESCAPED_UNICODE),
        'feat_cards_id'  => json_encode(array_values($cardsId), JSON_UNESCAPED_UNICODE),
        'feat_cards_en'  => json_encode(array_values($cardsEn), JSON_UNESCAPED_UNICODE),
        'sort_order'     => (int)$_POST['sort_order'],
        'is_active'      => isset($_POST['is_active']) ? 1 : 0,
    ];

    if (empty($data['slug'])) {
        $error = 'Slug tidak boleh kosong!';
    } elseif (!preg_match('/^[a-z0-9\-]+$/', $data['slug'])) {
        $error = 'Slug hanya boleh huruf kecil, angka, dan tanda hubung (-).';
    } else {
        if ($_POST['_action'] === 'create') {
            $check = $db->prepare("SELECT id FROM services WHERE slug=?");
            $check->execute([$data['slug']]);
            if ($check->fetch()) {
                $error = 'Slug sudah digunakan! Pilih slug yang berbeda.';
            } else {
                $stmt = $db->prepare("INSERT INTO services (slug,icon_name,label_id,label_en,description_id,description_en,image_url,features_id,features_en,gallery,feat_cards_id,feat_cards_en,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
                $stmt->execute(array_values($data));
                $success = '✅ Layanan berhasil ditambahkan!';
            }
        } else {
            $check = $db->prepare("SELECT id FROM services WHERE slug=? AND id!=?");
            $check->execute([$data['slug'], (int)$_POST['_id']]);
            if ($check->fetch()) {
                $error = 'Slug sudah digunakan oleh layanan lain!';
            } else {
                $stmt = $db->prepare("UPDATE services SET slug=?,icon_name=?,label_id=?,label_en=?,description_id=?,description_en=?,image_url=?,features_id=?,features_en=?,gallery=?,feat_cards_id=?,feat_cards_en=?,sort_order=?,is_active=? WHERE id=?");
                $stmt->execute([...array_values($data), (int)$_POST['_id']]);
                $success = '✅ Layanan berhasil diupdate!';
            }
        }
    }

    if (empty($error)) {
        $action = 'list';
        $id = 0;
    } else {
        $action = $_POST['_action'] === 'create' ? 'add' : 'edit';
        if ($_POST['_action'] !== 'create') $id = (int)$_POST['_id'];
    }
}

// Handle delete
if ($action === 'delete' && $id) {
    $db->prepare("DELETE FROM services WHERE id=?")->execute([$id]);
    header('Location: services.php?deleted=1');
    exit;
}

$services = $db->query("SELECT * FROM services ORDER BY sort_order, id")->fetchAll();

$edit = null;
if (($action === 'edit') && $id) {
    $stmt = $db->prepare("SELECT * FROM services WHERE id=?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
    if (!$edit) { $action = 'list'; $id = 0; }
}
$isEdit   = ($edit !== null);
$showForm = in_array($action, ['add', 'edit']) || $isEdit || isset($_POST['_action']);

if (isset($_GET['deleted'])) $success = '🗑️ Layanan berhasil dihapus!';

// Decode existing JSON for form
$editGallery   = $edit ? (json_decode($edit['gallery'] ?? '[]', true) ?: []) : [];
$editCardsId   = $edit ? (json_decode($edit['feat_cards_id'] ?? '[]', true) ?: []) : [];
$editCardsEn   = $edit ? (json_decode($edit['feat_cards_en'] ?? '[]', true) ?: []) : [];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Layanan - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
<style>
.preview-thumb { width: 48px; height: 36px; object-fit: cover; border-radius: 6px; border: 1px solid #e5e7eb; }
.slug-preview-url { font-size: 11px; color: #6b7280; background: #f3f4f6; border-radius: 4px; padding: 3px 8px; margin-top: 4px; display: block; font-family: monospace; }
.gallery-item { position: relative; aspect-ratio: 4/3; border-radius: 8px; overflow: hidden; background: #f3f4f6; border: 2px solid #e5e7eb; }
.gallery-item img { width: 100%; height: 100%; object-fit: cover; }
.gallery-item .del-btn { position: absolute; top: 4px; right: 4px; background: rgba(239,68,68,0.9); color: white; border-radius: 50%; width: 22px; height: 22px; display: flex; align-items: center; justify-content: center; font-size: 12px; cursor: pointer; backdrop-filter: blur(4px); }
.gallery-item .del-btn:hover { background: #dc2626; }
.gallery-add-slot { aspect-ratio: 4/3; border: 2px dashed #d1d5db; border-radius: 8px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: border-color 0.2s, background 0.2s; color: #9ca3af; }
.gallery-add-slot:hover { border-color: #6b7280; background: #f9fafb; color: #374151; }
.card-item { background: #f9fafb; border: 1px solid #e5e7eb; border-radius: 12px; padding: 16px; position: relative; }
.card-item .card-remove { position: absolute; top: 10px; right: 10px; cursor: pointer; color: #9ca3af; font-size: 18px; line-height: 1; }
.card-item .card-remove:hover { color: #ef4444; }
.section-title { font-size: 11px; font-weight: 700; color: #6b7280; text-transform: uppercase; letter-spacing: 0.08em; margin-bottom: 12px; display: flex; align-items: center; gap: 6px; }
.upload-spinner { display: inline-block; width: 16px; height: 16px; border: 2px solid #9ca3af; border-top-color: transparent; border-radius: 50%; animation: spin 0.7s linear infinite; }
@keyframes spin { to { transform: rotate(360deg); } }
</style>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-7xl mx-auto px-4 py-8">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-6 gap-4">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">⚙️ Layanan</h1>
            <p class="text-sm text-gray-500 mt-1">Kelola daftar layanan beserta konten detail halaman masing-masing.</p>
        </div>
        <button onclick="openAddModal()" class="bg-gray-900 text-white px-5 py-2.5 rounded-xl font-bold hover:bg-gray-700 transition flex items-center gap-2">
            <span class="text-lg">+</span> Tambah Layanan
        </button>
    </div>

    <!-- Alerts -->
    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
        <?= htmlspecialchars($success) ?>
    </div>
    <?php endif; ?>
    <?php if ($error): ?>
    <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-xl mb-4 flex items-center gap-2">
        ⚠️ <?= htmlspecialchars($error) ?>
    </div>
    <?php endif; ?>

    <!-- Info box -->
    <div class="bg-blue-50 border border-blue-200 text-blue-800 rounded-xl px-4 py-3 mb-6 text-sm">
        <strong>💡 Cara kerja:</strong> Slug layanan = URL halaman detail.
        Contoh: <code class="bg-blue-100 px-1 rounded">software-parkir</code> →
        <a href="http://localhost:3000/#/layanan/software-parkir" target="_blank" class="underline font-semibold">localhost:3000/#/layanan/software-parkir</a>.
        Isi <strong>Fitur</strong>, <strong>Feature Cards</strong>, atau <strong>Gallery</strong> agar halaman tampil konten lengkap.
    </div>

    <!-- Table -->
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600 w-10">#</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600 w-12">Img</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Layanan</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Konten</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php if (empty($services)): ?>
                <tr><td colspan="6" class="px-4 py-8 text-center text-gray-400">Belum ada layanan.</td></tr>
                <?php endif; ?>
                <?php foreach ($services as $s):
                    $fid     = json_decode($s['features_id'] ?? '[]', true) ?: [];
                    $fCards  = json_decode($s['feat_cards_id'] ?? '[]', true) ?: [];
                    $fGal    = json_decode($s['gallery'] ?? '[]', true) ?: [];
                    $liveUrl = 'http://localhost:3000/#/layanan/' . $s['slug'];
                ?>
                <tr class="hover:bg-gray-50 transition">
                    <td class="px-4 py-3 text-gray-400 font-mono text-xs"><?= $s['sort_order'] ?></td>
                    <td class="px-4 py-3">
                        <?php if ($s['image_url']): ?>
                            <img src="<?= htmlspecialchars($s['image_url']) ?>" alt="" class="preview-thumb" onerror="this.style.display='none'">
                        <?php else: ?>
                            <div class="w-12 h-9 bg-gray-100 rounded-md flex items-center justify-center text-gray-300 text-lg">🖼</div>
                        <?php endif; ?>
                    </td>
                    <td class="px-4 py-3">
                        <div class="font-semibold text-gray-800"><?= htmlspecialchars($s['label_id']) ?></div>
                        <div class="text-xs text-gray-400 font-mono">/layanan/<?= htmlspecialchars($s['slug']) ?></div>
                        <a href="<?= htmlspecialchars($liveUrl) ?>" target="_blank"
                           class="inline-flex items-center gap-1 text-xs text-blue-600 hover:text-blue-800 mt-0.5">🔗 Lihat ↗</a>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex flex-wrap gap-1.5">
                            <?php if (count($fid) > 0): ?>
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-semibold">✓ <?= count($fid) ?> fitur</span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700 font-semibold">⚠ Fitur kosong</span>
                            <?php endif; ?>
                            <?php if (count($fCards) > 0): ?>
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-purple-100 text-purple-700 font-semibold">⊞ <?= count($fCards) ?> cards</span>
                            <?php endif; ?>
                            <?php if (count($fGal) > 0): ?>
                                <span class="inline-flex items-center gap-1 text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 font-semibold">🖼 <?= count($fGal) ?> foto</span>
                            <?php endif; ?>
                        </div>
                    </td>
                    <td class="px-4 py-3">
                        <span class="<?= $s['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?> px-2 py-1 rounded-full text-xs font-semibold">
                            <?= $s['is_active'] ? '● Aktif' : '○ Nonaktif' ?>
                        </span>
                    </td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a href="?action=edit&id=<?= $s['id'] ?>" class="text-blue-600 hover:text-blue-800 font-semibold hover:underline">Edit</a>
                            <a href="?action=delete&id=<?= $s['id'] ?>"
                               onclick="return confirm('Hapus layanan \'<?= addslashes($s['label_id']) ?>\'?\nTindakan ini tidak dapat dibatalkan.')"
                               class="text-red-600 hover:text-red-800 font-semibold hover:underline">Hapus</a>
                        </div>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <p class="text-xs text-gray-400 mt-3">Total: <?= count($services) ?> layanan</p>
</div>

<!-- ===== MODAL ===== -->
<div id="formModal" class="<?= $showForm ? '' : 'hidden' ?> fixed inset-0 bg-black/60 z-50 flex items-start justify-center p-4 overflow-y-auto">
<div class="bg-white rounded-2xl shadow-2xl w-full max-w-4xl my-8">

    <!-- Modal Header -->
    <div class="p-6 border-b flex justify-between items-center sticky top-0 bg-white rounded-t-2xl z-10">
        <div>
            <h2 id="modalTitle" class="text-xl font-bold text-gray-800"><?= $isEdit ? '✏️ Edit' : '➕ Tambah' ?> Layanan</h2>
            <p class="text-sm text-gray-500 mt-0.5"><?= $isEdit ? 'Perbarui informasi layanan.' : 'Isi informasi layanan baru.' ?></p>
        </div>
        <button onclick="closeModal()" class="text-gray-400 hover:text-gray-700 text-2xl w-8 h-8 flex items-center justify-center rounded-lg hover:bg-gray-100 transition">&times;</button>
    </div>

    <form method="POST" id="mainForm" class="p-6 space-y-8">
        <input type="hidden" name="_action" value="<?= $isEdit ? 'update' : 'create' ?>">
        <?php if ($isEdit): ?><input type="hidden" name="_id" value="<?= $edit['id'] ?>"><?php endif; ?>
        <!-- Hidden JSON fields for gallery & cards -->
        <input type="hidden" name="gallery_json"      id="gallery_json"      value="<?= htmlspecialchars(json_encode($editGallery, JSON_UNESCAPED_UNICODE)) ?>">
        <input type="hidden" name="feat_cards_id_json" id="feat_cards_id_json" value="<?= htmlspecialchars(json_encode($editCardsId, JSON_UNESCAPED_UNICODE)) ?>">
        <input type="hidden" name="feat_cards_en_json" id="feat_cards_en_json" value="<?= htmlspecialchars(json_encode($editCardsEn, JSON_UNESCAPED_UNICODE)) ?>">

        <!-- ── SECTION 1: Identifikasi ── -->
        <div>
            <div class="section-title">📋 Identifikasi Layanan</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Slug (URL key) *</label>
                    <input type="text" name="slug" id="slugInput" required
                        value="<?= htmlspecialchars($edit['slug'] ?? '') ?>"
                        placeholder="software-parkir"
                        pattern="[a-z0-9\-]+"
                        oninput="updateSlugPreview(this.value)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800 font-mono text-sm">
                    <span class="slug-preview-url">URL: <a id="slugPreviewLink" href="#" target="_blank"
                        class="text-blue-600 underline">#/layanan/<?= htmlspecialchars($edit['slug'] ?? '...') ?></a></span>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Icon (FontAwesome)</label>
                    <input type="text" name="icon_name"
                        value="<?= htmlspecialchars($edit['icon_name'] ?? 'faBuilding') ?>"
                        placeholder="faBuilding"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800 font-mono text-sm">
                    <p class="text-xs text-gray-400 mt-1">Contoh: <code>faParking</code>, <code>faCar</code>, <code>faCamera</code>. <a href="https://fontawesome.com/icons?s=solid&f=classic" target="_blank" class="text-blue-600 underline">Lihat semua ↗</a></p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Urutan Tampil</label>
                    <input type="number" name="sort_order" value="<?= $edit['sort_order'] ?? 0 ?>" min="0"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div class="flex items-start pt-5">
                    <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg border w-full">
                        <input type="checkbox" name="is_active" id="is_active" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?> class="w-5 h-5 accent-gray-800">
                        <div>
                            <label for="is_active" class="text-sm font-semibold text-gray-700 cursor-pointer">Aktif (tampil di website)</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ── SECTION 2: Konten Bilingual ── -->
        <div>
            <div class="section-title">🌐 Konten Layanan (Bilingual)</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Layanan (Indonesia) *</label>
                    <input type="text" name="label_id" required value="<?= htmlspecialchars($edit['label_id'] ?? '') ?>"
                        placeholder="Software Parkir" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nama Layanan (English) *</label>
                    <input type="text" name="label_en" required value="<?= htmlspecialchars($edit['label_en'] ?? '') ?>"
                        placeholder="Parking Software" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi (Indonesia)</label>
                    <textarea name="description_id" rows="3" placeholder="Deskripsi singkat layanan..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800 text-sm resize-y"><?= htmlspecialchars($edit['description_id'] ?? '') ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">Tampil di hero halaman detail layanan.</p>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Deskripsi (English)</label>
                    <textarea name="description_en" rows="3" placeholder="Short description..."
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800 text-sm resize-y"><?= htmlspecialchars($edit['description_en'] ?? '') ?></textarea>
                </div>
            </div>
        </div>

        <!-- ── SECTION 3: Gambar Hero ── -->
        <div>
            <div class="section-title">🖼️ Gambar Hero Layanan</div>
            <?php
                $field_name  = 'image_url';
                $field_value = $edit['image_url'] ?? '';
                $folder      = 'services';
                $label       = 'Gambar Layanan (background hero)';
                include __DIR__ . '/partials/image_upload.php';
            ?>
            <p class="text-xs text-gray-400 mt-2">Rekomendasi: 1470×980px. Tampil sebagai background gelap di hero.</p>
        </div>

        <!-- ── SECTION 4: Fitur (Checklist) ── -->
        <div>
            <div class="section-title">✅ Fitur Layanan — Daftar Checklist</div>
            <p class="text-xs text-gray-500 mb-3">Tampil sebagai daftar centang di halaman detail. <strong class="text-orange-600">Isi minimal salah satu konten di bawah agar halaman tidak menampilkan "sedang disiapkan".</strong></p>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fitur (Indonesia) — satu per baris</label>
                    <textarea name="features_id" rows="7"
                        placeholder="Kamera CCTV terintegrasi&#10;Sistem tiket otomatis&#10;Laporan real-time&#10;Tanpa biaya langganan"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800 text-sm font-mono resize-y"><?= htmlspecialchars(implode("\n", json_decode($edit['features_id'] ?? '[]', true) ?: [])) ?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Fitur (English) — one per line</label>
                    <textarea name="features_en" rows="7"
                        placeholder="Integrated CCTV camera&#10;Automatic ticketing system&#10;Real-time reports&#10;No subscription fee"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800 text-sm font-mono resize-y"><?= htmlspecialchars(implode("\n", json_decode($edit['features_en'] ?? '[]', true) ?: [])) ?></textarea>
                </div>
            </div>
        </div>

        <!-- ── SECTION 5: Feature Cards ── -->
        <div>
            <div class="section-title">⊞ Feature Cards — Card Keunggulan</div>
            <p class="text-xs text-gray-500 mb-4">Card dengan icon, judul, dan deskripsi. Tampil di antara hero dan fitur checklist.</p>

            <div id="cardsContainer" class="space-y-3">
                <!-- Cards will be rendered by JS -->
            </div>

            <button type="button" onclick="addCard()" class="mt-3 flex items-center gap-2 px-4 py-2 border-2 border-dashed border-gray-300 rounded-xl text-gray-500 text-sm hover:border-gray-500 hover:text-gray-700 transition w-full justify-center">
                + Tambah Feature Card
            </button>
            <p class="text-xs text-gray-400 mt-2">Setiap card tampil bilingual — isi judul & deskripsi dalam Indonesia dan Inggris.</p>
        </div>

        <!-- ── SECTION 6: Gallery Foto ── -->
        <div>
            <div class="section-title">📸 Gallery Foto</div>
            <p class="text-xs text-gray-500 mb-4">Tambah foto-foto untuk galeri di halaman detail layanan. Klik foto untuk hapus.</p>

            <div id="galleryGrid" class="grid grid-cols-3 sm:grid-cols-4 md:grid-cols-5 gap-3 mb-3">
                <!-- Gallery items rendered by JS -->
            </div>

            <!-- Upload area for gallery -->
            <div class="border-2 border-dashed border-gray-300 rounded-xl p-5 text-center hover:border-gray-500 transition cursor-pointer"
                 id="galleryDropZone"
                 onclick="document.getElementById('galleryFileInput').click()"
                 ondragover="event.preventDefault();this.classList.add('border-blue-500','bg-blue-50')"
                 ondragleave="this.classList.remove('border-blue-500','bg-blue-50')"
                 ondrop="event.preventDefault();this.classList.remove('border-blue-500','bg-blue-50');handleGalleryDrop(event)">
                <input type="file" id="galleryFileInput" accept="image/jpeg,image/png,image/webp" multiple class="hidden" onchange="handleGalleryFiles(this.files)">
                <div id="galleryUploadIdle">
                    <p class="text-3xl mb-1">📷</p>
                    <p class="text-sm text-gray-500">Klik atau drag & drop foto ke sini</p>
                    <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP · Bisa upload banyak sekaligus</p>
                </div>
                <div id="galleryUploadProgress" class="hidden">
                    <div class="upload-spinner mx-auto mb-2"></div>
                    <p class="text-sm text-gray-500" id="galleryProgressText">Mengupload...</p>
                </div>
            </div>
            <div id="galleryUploadError" class="hidden text-red-600 text-xs mt-2"></div>
        </div>

        <!-- Submit -->
        <div class="flex gap-3 pt-4 border-t">
            <button type="submit" class="flex-1 bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition text-base">
                💾 <?= $isEdit ? 'Update' : 'Simpan' ?> Layanan
            </button>
            <button type="button" onclick="closeModal()" class="px-6 py-3 border border-gray-300 rounded-xl text-gray-700 font-semibold hover:bg-gray-50 transition">
                Batal
            </button>
            <?php if ($isEdit): ?>
            <a href="http://localhost:3000/#/layanan/<?= htmlspecialchars($edit['slug']) ?>" target="_blank"
               class="px-5 py-3 bg-blue-50 text-blue-700 border border-blue-200 rounded-xl font-semibold hover:bg-blue-100 transition flex items-center gap-1.5 text-sm">
               🔗 Preview ↗
            </a>
            <?php endif; ?>
        </div>
    </form>
</div>
</div>

<script>
// ─── State ───────────────────────────────────────────────────────────────────
let galleryUrls  = <?= json_encode($editGallery, JSON_UNESCAPED_UNICODE) ?>;
let cardsIdArr   = <?= json_encode($editCardsId, JSON_UNESCAPED_UNICODE) ?>;
let cardsEnArr   = <?= json_encode($editCardsEn, JSON_UNESCAPED_UNICODE) ?>;

const UPLOAD_URL = '../api/upload.php';
const FOLDER     = 'services';

// ─── Slug preview ────────────────────────────────────────────────────────────
function updateSlugPreview(val) {
    const url = '#/layanan/' + (val.trim() || '...');
    const liveUrl = 'http://localhost:3000/#/layanan/' + val.trim();
    const link = document.getElementById('slugPreviewLink');
    link.textContent = url;
    link.href = val.trim() ? liveUrl : '#';
}

// ─── Gallery ─────────────────────────────────────────────────────────────────
function renderGallery() {
    const grid = document.getElementById('galleryGrid');
    grid.innerHTML = '';
    galleryUrls.forEach((url, i) => {
        const div = document.createElement('div');
        div.className = 'gallery-item';
        div.innerHTML = `
            <img src="${escHtml(url)}" alt="Gallery ${i+1}" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 viewBox=%220 0 100 75%22%3E%3Crect fill=%22%23f3f4f6%22 width=%22100%22 height=%22100%25%22/%3E%3Ctext x=%2250%22 y=%2242%22 text-anchor=%22middle%22 fill=%22%239ca3af%22 font-size=%2214%22%3E?%3C/text%3E%3C/svg%3E'">
            <div class="del-btn" onclick="removeGallery(${i})" title="Hapus foto">✕</div>`;
        grid.appendChild(div);
    });
    syncGalleryJson();
}

function removeGallery(idx) {
    galleryUrls.splice(idx, 1);
    renderGallery();
}

function syncGalleryJson() {
    document.getElementById('gallery_json').value = JSON.stringify(galleryUrls);
}

async function handleGalleryFiles(files) {
    const progressEl  = document.getElementById('galleryUploadProgress');
    const idleEl      = document.getElementById('galleryUploadIdle');
    const progressTxt = document.getElementById('galleryProgressText');
    const errorEl     = document.getElementById('galleryUploadError');
    errorEl.classList.add('hidden');

    const arr = Array.from(files);
    progressEl.classList.remove('hidden');
    idleEl.classList.add('hidden');

    let done = 0;
    for (const file of arr) {
        progressTxt.textContent = `Mengupload ${done+1}/${arr.length}...`;
        try {
            const url = await uploadFile(file);
            if (url) galleryUrls.push(url);
        } catch (e) {
            errorEl.textContent = '⚠ Gagal upload: ' + e.message;
            errorEl.classList.remove('hidden');
        }
        done++;
    }

    progressEl.classList.add('hidden');
    idleEl.classList.remove('hidden');
    document.getElementById('galleryFileInput').value = '';
    renderGallery();
}

function handleGalleryDrop(e) {
    const files = e.dataTransfer.files;
    if (files.length) handleGalleryFiles(files);
}

function uploadFile(file) {
    return new Promise((resolve, reject) => {
        const fd = new FormData();
        fd.append('file', file);
        fd.append('folder', FOLDER);
        fd.append('_token', 'bl_upload_2024');
        fetch(UPLOAD_URL, { method: 'POST', body: fd })
            .then(r => r.json())
            .then(data => {
                if (data.error) reject(new Error(data.error));
                else resolve(data.url || null);
            })
            .catch(reject);
    });
}

// ─── Feature Cards ───────────────────────────────────────────────────────────
function renderCards() {
    const container = document.getElementById('cardsContainer');
    container.innerHTML = '';

    // Sync lengths
    while (cardsEnArr.length < cardsIdArr.length) cardsEnArr.push({icon:'⭐',title:'',desc:''});
    while (cardsIdArr.length < cardsEnArr.length) cardsIdArr.push({icon:'⭐',title:'',desc:''});

    if (cardsIdArr.length === 0) {
        container.innerHTML = '<p class="text-sm text-gray-400 text-center py-3 border border-dashed border-gray-200 rounded-xl">Belum ada feature card. Klik "+ Tambah Feature Card" untuk mulai.</p>';
        return;
    }

    cardsIdArr.forEach((card, i) => {
        const cardEn = cardsEnArr[i] || {icon:'',title:'',desc:''};
        const div = document.createElement('div');
        div.className = 'card-item';
        div.dataset.idx = i;
        div.innerHTML = `
            <div class="card-remove" onclick="removeCard(${i})" title="Hapus card">✕</div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="sm:col-span-2 flex gap-3 items-start">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Icon / Emoji</label>
                        <input type="text" value="${escHtml(card.icon||'')}" placeholder="⭐"
                            oninput="updateCard(${i},'icon',this.value)"
                            class="w-16 border border-gray-300 rounded-lg px-2 py-2 text-center text-2xl focus:outline-none focus:ring-2 focus:ring-gray-800">
                    </div>
                    <div class="flex-1 text-xs text-gray-400 pt-5">Emoji atau karakter pendek. Contoh: ⚡ 🔒 📊 ✅ 🛡 🚀</div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Judul (Indonesia) *</label>
                    <input type="text" value="${escHtml(card.title||'')}" placeholder="Keunggulan Utama"
                        oninput="updateCard(${i},'title_id',this.value)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    <label class="block text-xs font-semibold text-gray-500 mb-1 mt-2">Deskripsi (Indonesia)</label>
                    <textarea rows="2" placeholder="Penjelasan singkat..."
                        oninput="updateCard(${i},'desc_id',this.value)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-gray-800">${escHtml(card.desc||'')}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-gray-500 mb-1">Title (English) *</label>
                    <input type="text" value="${escHtml(cardEn.title||'')}" placeholder="Main Advantage"
                        oninput="updateCard(${i},'title_en',this.value)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-gray-800">
                    <label class="block text-xs font-semibold text-gray-500 mb-1 mt-2">Description (English)</label>
                    <textarea rows="2" placeholder="Short description..."
                        oninput="updateCard(${i},'desc_en',this.value)"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm resize-none focus:outline-none focus:ring-2 focus:ring-gray-800">${escHtml(cardEn.desc||'')}</textarea>
                </div>
            </div>`;
        container.appendChild(div);
    });
    syncCardsJson();
}

function addCard() {
    cardsIdArr.push({ icon: '⭐', title: '', desc: '' });
    cardsEnArr.push({ icon: '⭐', title: '', desc: '' });
    renderCards();
    // scroll to last card
    document.getElementById('cardsContainer').lastElementChild?.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
}

function removeCard(idx) {
    cardsIdArr.splice(idx, 1);
    cardsEnArr.splice(idx, 1);
    renderCards();
}

function updateCard(idx, field, val) {
    if (field === 'icon')     { cardsIdArr[idx].icon = val; cardsEnArr[idx].icon = val; }
    else if (field === 'title_id') cardsIdArr[idx].title = val;
    else if (field === 'desc_id')  cardsIdArr[idx].desc  = val;
    else if (field === 'title_en') cardsEnArr[idx].title = val;
    else if (field === 'desc_en')  cardsEnArr[idx].desc  = val;
    syncCardsJson();
}

function syncCardsJson() {
    document.getElementById('feat_cards_id_json').value = JSON.stringify(cardsIdArr);
    document.getElementById('feat_cards_en_json').value = JSON.stringify(cardsEnArr);
}

// ─── Modal control ────────────────────────────────────────────────────────────
function openAddModal() {
    galleryUrls  = [];
    cardsIdArr   = [];
    cardsEnArr   = [];
    document.getElementById('mainForm').reset();
    document.querySelector('[name="_action"]').value = 'create';
    document.getElementById('modalTitle').innerHTML  = '➕ Tambah Layanan';
    renderGallery();
    renderCards();
    document.getElementById('slugPreviewLink').textContent = '#/layanan/...';
    document.getElementById('formModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('formModal').classList.add('hidden');
    if (window.location.search.includes('action=edit')) {
        history.replaceState(null, '', 'services.php');
    }
}

// ─── Util ─────────────────────────────────────────────────────────────────────
function escHtml(str) {
    return String(str || '').replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
}

// ─── Init ─────────────────────────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
    renderGallery();
    renderCards();

    const slugEl = document.getElementById('slugInput');
    if (slugEl && slugEl.value) updateSlugPreview(slugEl.value);

    // Backdrop click to close
    document.getElementById('formModal').addEventListener('click', function(e) {
        if (e.target === this) closeModal();
    });
});

document.addEventListener('keydown', e => { if (e.key === 'Escape') closeModal(); });
</script>
</body>
</html>
