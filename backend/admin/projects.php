<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$success = '';
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $galleryStr = $_POST['gallery'] ?? '';
    $decoded = json_decode($galleryStr, true);
    if (is_array($decoded)) {
        $gallery = $decoded;
    } else {
        $gallery = array_filter(array_map('trim', explode("\n", $galleryStr)));
    }
    $data = [
        'slug'          => $_POST['slug'],
        'client_name_id'=> $_POST['client_name_id'],
        'client_name_en'=> $_POST['client_name_en'],
        'alt_id'        => $_POST['alt_id'],
        'alt_en'        => $_POST['alt_en'],
        'cover_image'   => $_POST['cover_image'],
        'type'          => $_POST['type'],
        'gallery'       => json_encode(array_values($gallery), JSON_UNESCAPED_UNICODE),
        'sort_order'    => (int)$_POST['sort_order'],
        'is_active'     => isset($_POST['is_active']) ? 1 : 0,
    ];
    if ($_POST['_action'] === 'create') {
        $stmt = $db->prepare("INSERT INTO projects (slug,client_name_id,client_name_en,alt_id,alt_en,cover_image,type,gallery,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute(array_values($data));
        $success = 'Proyek berhasil ditambahkan!';
    } else {
        $stmt = $db->prepare("UPDATE projects SET slug=?,client_name_id=?,client_name_en=?,alt_id=?,alt_en=?,cover_image=?,type=?,gallery=?,sort_order=?,is_active=? WHERE id=?");
        $stmt->execute([...array_values($data), (int)$_POST['_id']]);
        $success = 'Proyek berhasil diupdate!';
    }
    $action = 'list';
}

if ($action === 'delete' && $id) {
    $db->prepare("DELETE FROM projects WHERE id=?")->execute([id]);
    header('Location: projects.php');
    exit;
}

$items = $db->query("SELECT * FROM projects ORDER BY sort_order")->fetchAll();
$edit = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM projects WHERE id=?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Proyek - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">🏗️ Proyek</h1>
        <button onclick="document.getElementById('formModal').classList.remove('hidden')"
            class="bg-gray-900 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-700 transition">
            + Tambah Proyek
        </button>
    </div>
    <?php if ($success): ?>
    <div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4"><?= $success ?></div>
    <?php endif; ?>

    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
        <?php foreach ($items as $p): ?>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden group">
            <div class="relative aspect-square">
                <img src="<?= htmlspecialchars($p['cover_image']) ?>" alt="" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center gap-3">
                    <a href="?action=edit&id=<?= $p['id'] ?>" class="bg-white text-gray-800 px-3 py-1 rounded-lg text-sm font-bold">Edit</a>
                    <a href="?action=delete&id=<?= $p['id'] ?>" onclick="return confirm('Hapus?')" class="bg-red-500 text-white px-3 py-1 rounded-lg text-sm font-bold">Hapus</a>
                </div>
            </div>
            <div class="p-3">
                <p class="font-semibold text-gray-800 text-sm truncate"><?= htmlspecialchars($p['client_name_id'] ?: $p['alt_id']) ?></p>
                <p class="text-xs text-gray-400"><?= $p['type'] ?> · <?= $p['is_active'] ? '✅' : '❌' ?></p>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div id="formModal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/50 z-50 flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-2xl my-8">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold"><?= $edit ? 'Edit' : 'Tambah' ?> Proyek</h2>
            <button onclick="document.getElementById('formModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="_action" value="<?= $edit ? 'update' : 'create' ?>">
            <?php if ($edit): ?><input type="hidden" name="_id" value="<?= $edit['id'] ?>"><?php endif; ?>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Slug</label>
                    <input type="text" name="slug" required value="<?= htmlspecialchars($edit['slug'] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Tipe</label>
                    <select name="type" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                        <option value="image" <?= ($edit['type'] ?? '') === 'image' ? 'selected' : '' ?>>Image</option>
                        <option value="video" <?= ($edit['type'] ?? '') === 'video' ? 'selected' : '' ?>>Video</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Klien / Proyek (ID)</label>
                    <input type="text" name="client_name_id" required value="<?= htmlspecialchars($edit['client_name_id'] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Klien / Proyek (EN)</label>
                    <input type="text" name="client_name_en" value="<?= htmlspecialchars($edit['client_name_en'] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Deskripsi / Alt Text (ID)</label>
                    <input type="text" name="alt_id" value="<?= htmlspecialchars($edit['alt_id'] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Deskripsi / Alt Text (EN)</label>
                    <input type="text" name="alt_en" value="<?= htmlspecialchars($edit['alt_en'] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div class="col-span-2">
                    <?php
                        $field_name  = 'cover_image';
                        $field_value = $edit['cover_image'] ?? '';
                        $folder      = 'projects';
                        $label       = 'Foto Cover';
                        include __DIR__ . '/partials/image_upload.php';
                    ?>
                </div>
                <div class="col-span-2 space-y-2">
                    <label class="block text-sm font-semibold text-gray-600">Galeri Foto Proyek</label>
                    
                    <!-- Preview Grid -->
                    <div id="gallery_preview_container" class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-2">
                        <!-- Thumbnails will be injected here by JS -->
                    </div>
                    
                    <!-- Hidden input to submit the gallery JSON to PHP -->
                    <input type="hidden" id="gallery_input" name="gallery" value="<?= htmlspecialchars($edit['gallery'] ?? '[]') ?>">

                    <!-- Upload area -->
                    <div class="border-2 border-dashed border-gray-300 rounded-lg p-6 text-center hover:border-gray-500 transition cursor-pointer"
                         onclick="document.getElementById('gallery_file_input').click()"
                         ondragover="event.preventDefault();this.classList.add('border-blue-500','bg-blue-50')"
                         ondragleave="this.classList.remove('border-blue-500','bg-blue-50')"
                         ondrop="event.preventDefault();this.classList.remove('border-blue-500','bg-blue-50');handleGalleryDrop(event)">

                        <input type="file" id="gallery_file_input" accept="image/jpeg,image/png,image/webp,image/gif"
                               multiple class="hidden" onchange="handleGalleryFileSelect(this)">

                        <div id="gallery_upload_progress" class="hidden">
                            <div class="inline-block w-6 h-6 border-2 border-gray-500 border-t-transparent rounded-full animate-spin mb-1"></div>
                            <p class="text-sm text-gray-500">Mengupload...</p>
                        </div>
                        <div id="gallery_upload_idle">
                            <p class="text-3xl mb-1">📸</p>
                            <p class="text-sm text-gray-500">Klik atau drag & drop beberapa foto di sini untuk menambah galeri</p>
                            <p class="text-xs text-gray-400 mt-1">JPG, PNG, WebP, GIF · Maks 5MB per file</p>
                        </div>
                    </div>

                    <div id="gallery_upload_error" class="hidden text-red-600 text-sm font-medium"></div>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Urutan</label>
                    <input type="number" name="sort_order" value="<?= $edit['sort_order'] ?? 0 ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input type="checkbox" name="is_active" id="pa" <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?> class="w-4 h-4">
                    <label for="pa" class="text-sm font-semibold text-gray-600">Aktif</label>
                </div>
            </div>
            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition">
                💾 <?= $edit ? 'Update' : 'Simpan' ?>
            </button>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const galleryInput = document.getElementById('gallery_input');
    const previewContainer = document.getElementById('gallery_preview_container');
    const progressEl = document.getElementById('gallery_upload_progress');
    const idleEl = document.getElementById('gallery_upload_idle');
    const errorEl = document.getElementById('gallery_upload_error');
    
    let galleryImages = [];
    try {
        galleryImages = JSON.parse(galleryInput.value || '[]');
        if (!Array.isArray(galleryImages)) {
            galleryImages = [];
        }
    } catch (e) {
        // Fallback jika berupa string baris baru (legacy)
        const rawVal = galleryInput.value || '';
        if (rawVal.trim()) {
            galleryImages = rawVal.split('\n').map(s => s.trim()).filter(Boolean);
        } else {
            galleryImages = [];
        }
    }

    function updateGalleryUI() {
        // Update hidden input
        galleryInput.value = JSON.stringify(galleryImages);
        
        // Render preview thumbnails
        previewContainer.innerHTML = '';
        
        if (galleryImages.length === 0) {
            previewContainer.classList.add('hidden');
            return;
        }
        previewContainer.classList.remove('hidden');
        
        galleryImages.forEach((url, index) => {
            const wrapper = document.createElement('div');
            wrapper.className = 'relative aspect-square border border-gray-200 rounded-lg overflow-hidden group shadow-sm bg-gray-50';
            
            const img = document.createElement('img');
            img.src = url;
            img.className = 'w-full h-full object-cover';
            
            const deleteBtn = document.createElement('button');
            deleteBtn.type = 'button';
            deleteBtn.className = 'absolute top-1 right-1 w-6 h-6 bg-red-500 text-white rounded-full text-xs flex items-center justify-center hover:bg-red-600 shadow transition opacity-0 group-hover:opacity-100';
            deleteBtn.innerHTML = '✕';
            deleteBtn.onclick = function() {
                removeImage(index);
            };
            
            // Untuk perangkat mobile, tampilkan tombol hapus selalu
            if (window.matchMedia('(max-width: 640px)').matches) {
                deleteBtn.classList.remove('opacity-0', 'group-hover:opacity-100');
            }
            
            wrapper.appendChild(img);
            wrapper.appendChild(deleteBtn);
            previewContainer.appendChild(wrapper);
        });
    }

    function removeImage(index) {
        galleryImages.splice(index, 1);
        updateGalleryUI();
    }

    window.handleGalleryDrop = function(e) {
        const files = Array.from(e.dataTransfer.files).filter(f => f.type.startsWith('image/'));
        if (files.length > 0) uploadMultipleFiles(files);
    };

    window.handleGalleryFileSelect = function(input) {
        if (input.files && input.files.length > 0) {
            uploadMultipleFiles(Array.from(input.files));
        }
    };

    async function uploadMultipleFiles(files) {
        progressEl.classList.remove('hidden');
        idleEl.classList.add('hidden');
        errorEl.classList.add('hidden');
        
        let errors = [];
        
        for (const file of files) {
            const fd = new FormData();
            fd.append('file', file);
            fd.append('folder', 'projects');
            fd.append('_token', 'bl_upload_2024');
            
            try {
                const res = await fetch('../api/upload.php', { method: 'POST', body: fd });
                const text = await res.text();
                const data = JSON.parse(text);
                if (data.error) {
                    errors.push(`${file.name}: ${data.error}`);
                } else if (data.url) {
                    galleryImages.push(data.url);
                }
            } catch (err) {
                errors.push(`${file.name}: Upload gagal (${err.message})`);
            }
        }
        
        progressEl.classList.add('hidden');
        idleEl.classList.remove('hidden');
        
        if (errors.length > 0) {
            errorEl.innerHTML = '⚠ Beberapa file gagal diupload:<br>' + errors.join('<br>');
            errorEl.classList.remove('hidden');
        }
        
        updateGalleryUI();
    }

    // Render awal
    updateGalleryUI();
});
</script>
</body>
</html>
