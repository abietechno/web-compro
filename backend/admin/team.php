<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();
$db=getDB(); $success=''; $action=$_GET['action']??'list'; $id=(int)($_GET['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=[$_POST['name'],$_POST['role_id'],$_POST['role_en'],$_POST['image_url'],(int)$_POST['sort_order'],isset($_POST['is_active'])?1:0];
    if($_POST['_action']==='create'){$db->prepare("INSERT INTO team_members (name,role_id,role_en,image_url,sort_order,is_active) VALUES (?,?,?,?,?,?)")->execute($data);$success='Anggota tim ditambahkan!';}
    else{$db->prepare("UPDATE team_members SET name=?,role_id=?,role_en=?,image_url=?,sort_order=?,is_active=? WHERE id=?")->execute([...$data,(int)$_POST['_id']]);$success='Anggota tim diupdate!';}
    $action='list';
}
if($action==='delete'&&$id){$db->prepare("DELETE FROM team_members WHERE id=?")->execute([$id]);header('Location: team.php');exit;}
$items=$db->query("SELECT * FROM team_members ORDER BY sort_order")->fetchAll();
$edit=null; if($action==='edit'&&$id){$s=$db->prepare("SELECT * FROM team_members WHERE id=?");$s->execute([$id]);$edit=$s->fetch();}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Tim - Admin</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-4xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">👥 Tim</h1>
        <button onclick="document.getElementById('formModal').classList.remove('hidden')" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-700 transition">+ Tambah</button>
    </div>
    <?php if($success): ?><div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4"><?=$success?></div><?php endif; ?>
    <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
        <?php foreach($items as $m): ?>
        <div class="bg-white rounded-xl shadow-sm p-5 text-center">
            <img src="<?=htmlspecialchars($m['image_url'])?>" class="w-24 h-24 rounded-full object-cover mx-auto mb-3">
            <p class="font-bold text-gray-800"><?=htmlspecialchars($m['name'])?></p>
            <p class="text-sm text-gray-500"><?=htmlspecialchars($m['role_id'])?></p>
            <div class="flex justify-center gap-3 mt-3">
                <a href="?action=edit&id=<?=$m['id']?>" class="text-blue-600 text-sm font-semibold">Edit</a>
                <a href="?action=delete&id=<?=$m['id']?>" onclick="return confirm('Hapus?')" class="text-red-600 text-sm font-semibold">Hapus</a>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>
<div id="formModal" class="<?=$edit?'':'hidden'?> fixed inset-0 bg-black/50 z-50 flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-lg my-8">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold"><?=$edit?'Edit':'Tambah'?> Anggota Tim</h2>
            <button onclick="document.getElementById('formModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="_action" value="<?=$edit?'update':'create'?>">
            <?php if($edit): ?><input type="hidden" name="_id" value="<?=$edit['id']?>"><?php endif; ?>
            <div><label class="block text-sm font-semibold text-gray-600 mb-1">Nama</label><input type="text" name="name" value="<?=htmlspecialchars($edit['name']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Jabatan (ID)</label><input type="text" name="role_id" value="<?=htmlspecialchars($edit['role_id']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Jabatan (EN)</label><input type="text" name="role_en" value="<?=htmlspecialchars($edit['role_en']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
            </div>
            <?php
                $field_name  = 'image_url';
                $field_value = $edit['image_url'] ?? '';
                $folder      = 'team';
                $label       = 'Foto Anggota Tim';
                include __DIR__ . '/partials/image_upload.php';
            ?>
            <div class="grid grid-cols-2 gap-4">
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Urutan</label><input type="number" name="sort_order" value="<?=$edit['sort_order']??0?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div class="flex items-center gap-2 mt-6"><input type="checkbox" name="is_active" <?=($edit['is_active']??1)?'checked':''?> class="w-4 h-4"><label class="text-sm font-semibold text-gray-600">Aktif</label></div>
            </div>
            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition">💾 <?=$edit?'Update':'Simpan'?></button>
        </form>
    </div>
</div>
</body>
</html>
