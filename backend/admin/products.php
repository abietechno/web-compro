<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$success = '';
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $gallery = array_filter(array_map('trim', explode("\n", $_POST['gallery'] ?? '')));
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
        $stmt = $db->prepare("INSERT INTO products (slug,client_name_id,client_name_en,alt_id,alt_en,cover_image,type,gallery,sort_order,is_active) VALUES (?,?,?,?,?,?,?,?,?,?)");
        $stmt->execute(array_values($data));
        $success = 'Produk berhasil ditambahkan!';
    } else {
        $stmt = $db->prepare("UPDATE products SET slug=?,client_name_id=?,client_name_en=?,alt_id=?,alt_en=?,cover_image=?,type=?,gallery=?,sort_order=?,is_active=? WHERE id=?");
        $stmt->execute([...array_values($data), (int)$_POST['_id']]);
        $success = 'Produk berhasil diupdate!';
    }
    $action = 'list';
}

if ($action === 'delete' && $id) {
    $db->prepare("DELETE FROM products WHERE id=?")->execute([$id]);
    header('Location: products.php');
    exit;
}

$items = $db->query("SELECT * FROM products ORDER BY sort_order")->fetchAll();
$edit = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM products WHERE id=?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Produk - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">📦 Produk</h1>
        <button onclick="document.getElementById('formModal').classList.remove('hidden')"
            class="bg-gray-900 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-700 transition">
            + Tambah Produk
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
            <h2 class="text-xl font-bold"><?= $edit ? 'Edit' : 'Tambah' ?> Produk</h2>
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
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Produk (ID)</label>
                    <input type="text" name="client_name_id" required value="<?= htmlspecialchars($edit['client_name_id'] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Produk (EN)</label>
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
                        $folder      = 'products';
                        $label       = 'Foto Cover';
                        include __DIR__ . '/partials/image_upload.php';
                    ?>
                </div>
                <div class="col-span-2">
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Gallery URLs — satu URL per baris</label>
                    <textarea name="gallery" rows="5" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?= htmlspecialchars(implode("\n", json_decode($edit['gallery'] ?? '[]', true))) ?></textarea>
                    <p class="text-xs text-gray-400 mt-1">Paste URL gambar, satu per baris. Atau upload satu per satu dan copy URL-nya ke sini.</p>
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
</body>
</html>
