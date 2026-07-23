<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$success = '';
$action = $_GET['action'] ?? 'list';
$id = (int)($_GET['id'] ?? 0);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        $_POST['title_id'],
        $_POST['title_en'],
        $_POST['description_id'],
        $_POST['description_en'],
        $_POST['icon_name'],
        (int)$_POST['sort_order'],
        isset($_POST['is_active']) ? 1 : 0
    ];
    if ($_POST['_action'] === 'create') {
        $db->prepare("INSERT INTO company_values (title_id, title_en, description_id, description_en, icon_name, sort_order, is_active) VALUES (?, ?, ?, ?, ?, ?, ?)")->execute($data);
        $success = 'Nilai perusahaan berhasil ditambahkan!';
    } else {
        $db->prepare("UPDATE company_values SET title_id=?, title_en=?, description_id=?, description_en=?, icon_name=?, sort_order=?, is_active=? WHERE id=?")->execute([...$data, (int)$_POST['_id']]);
        $success = 'Nilai perusahaan berhasil diupdate!';
    }
    $action = 'list';
}

if ($action === 'delete' && $id) {
    $db->prepare("DELETE FROM company_values WHERE id=?")->execute([$id]);
    header('Location: values.php');
    exit;
}

$items = $db->query("SELECT * FROM company_values ORDER BY sort_order")->fetchAll();
$edit = null;
if ($action === 'edit' && $id) {
    $stmt = $db->prepare("SELECT * FROM company_values WHERE id=?");
    $stmt->execute([$id]);
    $edit = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nilai Perusahaan - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">💎 Nilai-Nilai Kami</h1>
        <button onclick="document.getElementById('formModal').classList.remove('hidden')" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-700 transition">+ Tambah Nilai</button>
    </div>
    <?php if($success): ?><div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4"><?=$success?></div><?php endif; ?>
    
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b">
                <tr>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Ikon</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Nilai (ID)</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Deskripsi (ID)</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Urutan</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach($items as $item): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-sm text-gray-800 font-bold"><?=htmlspecialchars($item['icon_name'])?></td>
                    <td class="px-4 py-3 text-sm text-gray-800 font-bold"><?=htmlspecialchars($item['title_id'])?></td>
                    <td class="px-4 py-3 text-sm text-gray-600"><?=htmlspecialchars($item['description_id'])?></td>
                    <td class="px-4 py-3 text-sm text-gray-500"><?=$item['sort_order']?></td>
                    <td class="px-4 py-3">
                        <span class="<?=$item['is_active']?'bg-green-100 text-green-700':'bg-gray-100 text-gray-500'?> px-2 py-1 rounded-full text-xs font-semibold">
                            <?=$item['is_active']?'Aktif':'Nonaktif'?>
                        </span>
                    </td>
                    <td class="px-4 py-3 text-sm font-semibold flex gap-2">
                        <a href="?action=edit&id=<?=$item['id']?>" class="text-blue-600 hover:text-blue-800">Edit</a>
                        <a href="?action=delete&id=<?=$item['id']?>" onclick="return confirm('Hapus nilai ini?')" class="text-red-600 hover:text-red-800">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<div id="formModal" class="<?=$edit?'':'hidden'?> fixed inset-0 bg-black/50 z-50 flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg my-8">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold"><?=$edit?'Edit':'Tambah'?> Nilai Perusahaan</h2>
            <button onclick="document.getElementById('formModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="_action" value="<?=$edit?'update':'create'?>">
            <?php if($edit): ?><input type="hidden" name="_id" value="<?=$edit['id']?>"><?php endif; ?>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Judul (Indonesia)</label>
                    <input type="text" name="title_id" required value="<?=htmlspecialchars($edit['title_id']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Judul (English)</label>
                    <input type="text" name="title_en" required value="<?=htmlspecialchars($edit['title_en']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Deskripsi (Indonesia)</label>
                    <textarea name="description_id" rows="3" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?=htmlspecialchars($edit['description_id']??'')?></textarea>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Deskripsi (English)</label>
                    <textarea name="description_en" rows="3" required class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?=htmlspecialchars($edit['description_en']??'')?></textarea>
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-semibold text-gray-600 mb-1">Ikon (Pilih Ikon)</label>
                <select name="icon_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                    <option value="SparklesIcon" <?=($edit['icon_name']??'')==='SparklesIcon'?'selected':''?>>✨ Inovasi (SparklesIcon)</option>
                    <option value="ShieldCheckIcon" <?=($edit['icon_name']??'')==='ShieldCheckIcon'?'selected':''?>>🛡️ Integritas (ShieldCheckIcon)</option>
                    <option value="UsersIcon" <?=($edit['icon_name']??'')==='UsersIcon'?'selected':''?>>👥 Kolaborasi (UsersIcon)</option>
                    <option value="ClipboardDocumentCheckIcon" <?=($edit['icon_name']??'')==='ClipboardDocumentCheckIcon'?'selected':''?>>📋 Kualitas (ClipboardDocumentCheckIcon)</option>
                </select>
            </div>
            
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-semibold text-gray-600 mb-1">Urutan</label>
                    <input type="number" name="sort_order" value="<?=$edit['sort_order']??0?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800">
                </div>
                <div class="flex items-center gap-2 mt-6">
                    <input type="checkbox" id="cv_active" name="is_active" <?=($edit['is_active']??1)?'checked':''?> class="w-4 h-4">
                    <label for="cv_active" class="text-sm font-semibold text-gray-600">Aktif</label>
                </div>
            </div>
            
            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition">💾 <?=$edit?'Update':'Simpan'?></button>
        </form>
    </div>
</div>
</body>
</html>
