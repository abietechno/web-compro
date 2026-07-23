<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();
$db=getDB(); $success=''; $action=$_GET['action']??'list'; $id=(int)($_GET['id']??0);
if($_SERVER['REQUEST_METHOD']==='POST'){
    $data=[$_POST['slug'],$_POST['title_id'],$_POST['title_en'],$_POST['excerpt_id'],$_POST['excerpt_en'],$_POST['content_id'],$_POST['content_en'],$_POST['image_url'],$_POST['category_id'],$_POST['category_en'],$_POST['author_name'],$_POST['author_image'],$_POST['read_time'],$_POST['published_at'],isset($_POST['is_active'])?1:0];
    if($_POST['_action']==='create'){$db->prepare("INSERT INTO blog_posts (slug,title_id,title_en,excerpt_id,excerpt_en,content_id,content_en,image_url,category_id,category_en,author_name,author_image,read_time,published_at,is_active) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)")->execute($data);$success='Artikel ditambahkan!';}
    else{$db->prepare("UPDATE blog_posts SET slug=?,title_id=?,title_en=?,excerpt_id=?,excerpt_en=?,content_id=?,content_en=?,image_url=?,category_id=?,category_en=?,author_name=?,author_image=?,read_time=?,published_at=?,is_active=? WHERE id=?")->execute([...$data,(int)$_POST['_id']]);$success='Artikel diupdate!';}
    $action='list';
}
if($action==='delete'&&$id){$db->prepare("DELETE FROM blog_posts WHERE id=?")->execute([$id]);header('Location: blog.php');exit;}
$items=$db->query("SELECT * FROM blog_posts ORDER BY published_at DESC")->fetchAll();
$edit=null; if($action==='edit'&&$id){$s=$db->prepare("SELECT * FROM blog_posts WHERE id=?");$s->execute([$id]);$edit=$s->fetch();}
?>
<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>Blog - Admin</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-5xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-3xl font-extrabold text-gray-800">📝 Blog</h1>
        <button onclick="document.getElementById('formModal').classList.remove('hidden')" class="bg-gray-900 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-700 transition">+ Tulis Artikel</button>
    </div>
    <?php if($success): ?><div class="bg-green-50 text-green-700 px-4 py-3 rounded-lg mb-4"><?=$success?></div><?php endif; ?>
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <table class="w-full">
            <thead class="bg-gray-50 border-b"><tr>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Judul</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Kategori</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Tanggal</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-gray-100">
                <?php foreach($items as $b): ?>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3"><p class="font-semibold text-gray-800 text-sm"><?=htmlspecialchars($b['title_id'])?></p><p class="text-xs text-gray-400"><?=htmlspecialchars($b['slug'])?></p></td>
                    <td class="px-4 py-3 text-sm text-gray-600"><?=htmlspecialchars($b['category_id'])?></td>
                    <td class="px-4 py-3 text-sm text-gray-600"><?=$b['published_at']?></td>
                    <td class="px-4 py-3"><span class="<?=$b['is_active']?'bg-green-100 text-green-700':'bg-gray-100 text-gray-500'?> px-2 py-1 rounded-full text-xs font-semibold"><?=$b['is_active']?'Aktif':'Draft'?></span></td>
                    <td class="px-4 py-3 flex gap-2">
                        <a href="?action=edit&id=<?=$b['id']?>" class="text-blue-600 hover:text-blue-800 text-sm font-semibold">Edit</a>
                        <a href="?action=delete&id=<?=$b['id']?>" onclick="return confirm('Hapus artikel ini?')" class="text-red-600 hover:text-red-800 text-sm font-semibold">Hapus</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<div id="formModal" class="<?=$edit?'':'hidden'?> fixed inset-0 bg-black/50 z-50 flex items-start justify-center p-4 overflow-y-auto">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-3xl my-8">
        <div class="p-6 border-b flex justify-between items-center">
            <h2 class="text-xl font-bold"><?=$edit?'Edit':'Tulis'?> Artikel</h2>
            <button onclick="document.getElementById('formModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <form method="POST" class="p-6 space-y-4">
            <input type="hidden" name="_action" value="<?=$edit?'update':'create'?>">
            <?php if($edit): ?><input type="hidden" name="_id" value="<?=$edit['id']?>"><?php endif; ?>
            <div class="grid grid-cols-2 gap-4">
                <div class="col-span-2"><label class="block text-sm font-semibold text-gray-600 mb-1">Slug</label><input type="text" name="slug" value="<?=htmlspecialchars($edit['slug']??'')?>" placeholder="judul-artikel-seo" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Judul (ID)</label><input type="text" name="title_id" value="<?=htmlspecialchars($edit['title_id']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Judul (EN)</label><input type="text" name="title_en" value="<?=htmlspecialchars($edit['title_en']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Kategori (ID)</label><input type="text" name="category_id" value="<?=htmlspecialchars($edit['category_id']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Kategori (EN)</label><input type="text" name="category_en" value="<?=htmlspecialchars($edit['category_en']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div class="col-span-2">
                    <?php
                        $field_name  = 'image_url';
                        $field_value = $edit['image_url'] ?? '';
                        $folder      = 'blog';
                        $label       = 'Gambar Artikel';
                        include __DIR__ . '/partials/image_upload.php';
                    ?>
                </div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Nama Penulis</label><input type="text" name="author_name" value="<?=htmlspecialchars($edit['author_name']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Foto Penulis URL</label><input type="text" name="author_image" value="<?=htmlspecialchars($edit['author_image']??'')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Tanggal Publish</label><input type="date" name="published_at" value="<?=htmlspecialchars($edit['published_at']??date('Y-m-d'))?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div><label class="block text-sm font-semibold text-gray-600 mb-1">Estimasi Baca</label><input type="text" name="read_time" value="<?=htmlspecialchars($edit['read_time']??'5 min read')?>" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"></div>
                <div class="col-span-2"><label class="block text-sm font-semibold text-gray-600 mb-1">Excerpt (ID)</label><textarea name="excerpt_id" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?=htmlspecialchars($edit['excerpt_id']??'')?></textarea></div>
                <div class="col-span-2"><label class="block text-sm font-semibold text-gray-600 mb-1">Excerpt (EN)</label><textarea name="excerpt_en" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?=htmlspecialchars($edit['excerpt_en']??'')?></textarea></div>
                <div class="col-span-2"><label class="block text-sm font-semibold text-gray-600 mb-1">Konten Artikel (ID)</label><textarea name="content_id" rows="6" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?=htmlspecialchars($edit['content_id']??'')?></textarea></div>
                <div class="col-span-2"><label class="block text-sm font-semibold text-gray-600 mb-1">Konten Artikel (EN)</label><textarea name="content_en" rows="6" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-800"><?=htmlspecialchars($edit['content_en']??'')?></textarea></div>
                <div class="flex items-center gap-2"><input type="checkbox" name="is_active" <?=($edit['is_active']??1)?'checked':''?> class="w-4 h-4"><label class="text-sm font-semibold text-gray-600">Publish (tampil di website)</label></div>
            </div>
            <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-xl hover:bg-gray-700 transition">💾 <?=$edit?'Update':'Publish'?></button>
        </form>
    </div>
</div>
</body>
</html>
