<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$success = '';
$action  = $_GET['action'] ?? 'list';
$id      = (int)($_GET['id'] ?? 0);

// Handle POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        trim($_POST['name']              ?? ''),
        trim($_POST['phone']             ?? ''),
        trim($_POST['whatsapp_message']  ?? ''),
        (int)($_POST['sort_order']       ?? 0),
        isset($_POST['is_active']) ? 1 : 0,
    ];

    if ($_POST['_action'] === 'create') {
        $db->prepare("INSERT INTO sales_contacts (name, phone, whatsapp_message, sort_order, is_active) VALUES (?,?,?,?,?)")
           ->execute($data);
        $success = 'Kontak berhasil ditambahkan!';
    } else {
        $db->prepare("UPDATE sales_contacts SET name=?, phone=?, whatsapp_message=?, sort_order=?, is_active=? WHERE id=?")
           ->execute([...$data, (int)$_POST['_id']]);
        $success = 'Kontak berhasil diupdate!';
    }
    $action = 'list';
}

// Hapus
if ($action === 'delete' && $id) {
    $db->prepare("DELETE FROM sales_contacts WHERE id=?")->execute([$id]);
    header('Location: contacts.php');
    exit;
}

// Toggle aktif
if ($action === 'toggle' && $id) {
    $db->prepare("UPDATE sales_contacts SET is_active = 1 - is_active WHERE id=?")->execute([$id]);
    header('Location: contacts.php');
    exit;
}

$contacts = $db->query("SELECT * FROM sales_contacts ORDER BY sort_order, id")->fetchAll();

$edit = null;
if ($action === 'edit' && $id) {
    $s = $db->prepare("SELECT * FROM sales_contacts WHERE id=?");
    $s->execute([$id]);
    $edit = $s->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Kontak WA - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>

<div class="max-w-3xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">📱 Kontak WhatsApp</h1>
            <p class="text-gray-500 text-sm mt-1">Kelola nomor WA yang muncul di floating button</p>
        </div>
        <button onclick="document.getElementById('formModal').classList.remove('hidden')"
            class="bg-green-600 text-white px-4 py-2 rounded-lg font-bold hover:bg-green-500 transition flex items-center gap-2">
            + Tambah Kontak
        </button>
    </div>

    <?php if ($success): ?>
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg mb-4">✅ <?= $success ?></div>
    <?php endif; ?>

    <!-- Preview floating button -->
    <div class="bg-white rounded-xl shadow-sm p-5 mb-6 border border-green-100">
        <p class="text-xs font-semibold text-gray-500 uppercase tracking-wide mb-3">Preview Floating Button</p>
        <div class="bg-white rounded-2xl border border-gray-200 shadow-lg overflow-hidden max-w-xs">
            <div class="bg-green-500 px-4 py-3 flex items-center gap-2">
                <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center">
                    <span class="text-white text-sm">💬</span>
                </div>
                <div>
                    <p class="text-white font-bold text-sm">Hubungi Konsultan Kami</p>
                    <p class="text-green-100 text-xs">Biasanya membalas dalam beberapa menit</p>
                </div>
            </div>
            <div class="p-3 space-y-2">
                <?php foreach ($contacts as $c): if (!$c['is_active']) continue; ?>
                <div class="flex items-center gap-2 p-2 bg-gray-50 rounded-xl">
                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center flex-shrink-0">
                        <span class="text-green-600 text-xs">👤</span>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-xs text-gray-800 truncate"><?= htmlspecialchars($c['name']) ?></p>
                        <p class="text-gray-500 text-xs"><?= htmlspecialchars($c['phone']) ?></p>
                    </div>
                    <div class="flex gap-1">
                        <span class="w-6 h-6 bg-green-500 rounded-full flex items-center justify-center text-white text-xs">W</span>
                        <span class="w-6 h-6 bg-gray-200 rounded-full flex items-center justify-center text-gray-600 text-xs">📞</span>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <div class="px-3 pb-3">
                <div class="bg-green-500 text-white text-center text-xs font-bold py-2 rounded-xl">💬 Chat via WhatsApp</div>
            </div>
        </div>
    </div>

    <!-- Daftar kontak -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b bg-gray-50">
            <p class="font-bold text-gray-700">Daftar Kontak (<?= count($contacts) ?>)</p>
        </div>
        <?php if (empty($contacts)): ?>
        <div class="p-8 text-center text-gray-400">
            <p class="text-3xl mb-2">📭</p>
            <p>Belum ada kontak. Tambahkan minimal satu kontak.</p>
        </div>
        <?php else: ?>
        <div class="divide-y divide-gray-100">
            <?php foreach ($contacts as $c): ?>
            <div class="flex items-center gap-4 px-5 py-4 hover:bg-gray-50">
                <div class="w-10 h-10 <?= $c['is_active'] ? 'bg-green-100' : 'bg-gray-100' ?> rounded-full flex items-center justify-center flex-shrink-0">
                    <span class="<?= $c['is_active'] ? 'text-green-600' : 'text-gray-400' ?> text-lg">👤</span>
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <p class="font-bold text-gray-800"><?= htmlspecialchars($c['name']) ?></p>
                        <span class="text-xs px-2 py-0.5 rounded-full font-semibold <?= $c['is_active'] ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' ?>">
                            <?= $c['is_active'] ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </div>
                    <p class="text-gray-500 text-sm"><?= htmlspecialchars($c['phone']) ?></p>
                    <?php if ($c['whatsapp_message']): ?>
                    <p class="text-gray-400 text-xs truncate max-w-xs mt-0.5">"<?= htmlspecialchars(substr($c['whatsapp_message'], 0, 60)) ?>..."</p>
                    <?php endif; ?>
                </div>
                <div class="flex items-center gap-2 flex-shrink-0">
                    <span class="text-gray-400 text-xs">#{<?= $c['sort_order'] ?>}</span>
                    <a href="?action=toggle&id=<?= $c['id'] ?>"
                       class="text-xs px-2 py-1 rounded font-semibold <?= $c['is_active'] ? 'text-yellow-600 hover:bg-yellow-50' : 'text-green-600 hover:bg-green-50' ?> transition">
                        <?= $c['is_active'] ? 'Nonaktifkan' : 'Aktifkan' ?>
                    </a>
                    <a href="?action=edit&id=<?= $c['id'] ?>"
                       class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Edit</a>
                    <a href="?action=delete&id=<?= $c['id'] ?>"
                       onclick="return confirm('Hapus kontak ini?')"
                       class="text-red-600 hover:text-red-800 text-sm font-semibold">Hapus</a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
    </div>

    <p class="text-xs text-gray-400 mt-3 text-center">
        💡 Urutkan kontak dengan mengubah angka "Urutan". Kontak pertama yang aktif akan jadi tombol utama "Chat via WhatsApp".
    </p>
</div>

<!-- Modal tambah/edit -->
<div id="formModal" class="<?= $edit ? '' : 'hidden' ?> fixed inset-0 bg-black/50 z-50 flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md my-8">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold text-gray-800"><?= $edit ? 'Edit' : 'Tambah' ?> Kontak WA</h2>
            <button onclick="document.getElementById('formModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl leading-none">&times;</button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="_action" value="<?= $edit ? 'update' : 'create' ?>">
            <?php if ($edit): ?><input type="hidden" name="_id" value="<?= $edit['id'] ?>"><?php endif; ?>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Nama Kontak</label>
                <input type="text" name="name" required
                    value="<?= htmlspecialchars($edit['name'] ?? '') ?>"
                    placeholder="contoh: Konsultan Utama, Sales Team"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Nomor WhatsApp / Telepon</label>
                <input type="text" name="phone" required
                    value="<?= htmlspecialchars($edit['phone'] ?? '') ?>"
                    placeholder="contoh: 081234567890"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                <p class="text-xs text-gray-400 mt-1">Format bebas — 08xxx, +628xxx, dsb</p>
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">
                    Pesan WA Default
                    <span class="text-gray-400 font-normal">(opsional)</span>
                </label>
                <textarea name="whatsapp_message" rows="3"
                    placeholder="Halo, saya ingin bertanya tentang layanan Anda..."
                    class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500"><?= htmlspecialchars($edit['whatsapp_message'] ?? '') ?></textarea>
                <p class="text-xs text-gray-400 mt-1">Pesan yang otomatis terisi saat tombol WA diklik. Kosongkan untuk pakai pesan default.</p>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Urutan</label>
                    <input type="number" name="sort_order" min="0"
                        value="<?= $edit['sort_order'] ?? (count($contacts) + 1) ?>"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input type="checkbox" name="is_active" id="is_active_cb"
                        <?= ($edit['is_active'] ?? 1) ? 'checked' : '' ?>
                        class="w-4 h-4 accent-green-500">
                    <label for="is_active_cb" class="text-sm font-semibold text-gray-600">Aktif</label>
                </div>
            </div>

            <button type="submit"
                class="w-full bg-green-600 text-white font-bold py-3 rounded-xl hover:bg-green-500 transition">
                💾 <?= $edit ? 'Update' : 'Simpan' ?> Kontak
            </button>
        </form>
    </div>
</div>
</body>
</html>
