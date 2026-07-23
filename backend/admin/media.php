<?php
require_once __DIR__ . '/../config/auth.php';
requireLogin();

$uploadDir = __DIR__ . '/../uploads/';
$baseUrl   = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . $_SERVER['HTTP_HOST'];
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$subfolder = '';
if (strpos($scriptName, '/backend/') !== false) {
    $subfolder = substr($scriptName, 0, strpos($scriptName, '/backend/'));
}
$uploadUrl = $baseUrl . $subfolder . '/backend/uploads/';

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_file'])) {
    $file = realpath($uploadDir . $_POST['delete_file']);
    // Security: pastikan file ada di dalam uploadDir
    if ($file && strpos($file, realpath($uploadDir)) === 0 && is_file($file)) {
        unlink($file);
    }
    header('Location: media.php');
    exit;
}

// Kumpulkan semua file
$folders = array_filter(glob($uploadDir . '*'), 'is_dir');
$allFiles = [];
foreach ($folders as $folderPath) {
    $folderName = basename($folderPath);
    $files = glob($folderPath . '/*.{jpg,jpeg,png,webp,gif}', GLOB_BRACE);
    foreach ($files as $f) {
        $allFiles[] = [
            'folder'   => $folderName,
            'filename' => basename($f),
            'path'     => $folderName . '/' . basename($f),
            'url'      => $uploadUrl . $folderName . '/' . basename($f),
            'size'     => filesize($f),
            'time'     => filemtime($f),
        ];
    }
}

// Sort by newest
usort($allFiles, fn($a, $b) => $b['time'] - $a['time']);

// Filter
$filterFolder = $_GET['folder'] ?? '';
if ($filterFolder) {
    $allFiles = array_filter($allFiles, fn($f) => $f['folder'] === $filterFolder);
}

$folders_list = array_map('basename', $folders);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Media Library - Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>
<div class="max-w-7xl mx-auto px-4 py-8">
    <div class="flex items-center justify-between mb-6">
        <div>
            <h1 class="text-3xl font-extrabold text-gray-800">🖼️ Media Library</h1>
            <p class="text-gray-500 text-sm mt-1"><?= count($allFiles) ?> file · Klik gambar untuk copy URL</p>
        </div>
        <!-- Upload langsung dari media library -->
        <div>
            <label class="bg-gray-900 text-white px-4 py-2 rounded-lg font-bold hover:bg-gray-700 transition cursor-pointer">
                + Upload Foto
                <input type="file" accept="image/*" multiple class="hidden" onchange="uploadMultiple(this)">
            </label>
        </div>
    </div>

    <!-- Filter folder -->
    <div class="flex gap-2 mb-6 flex-wrap">
        <a href="media.php" class="px-3 py-1.5 rounded-full text-sm font-semibold <?= !$filterFolder ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' ?>">
            Semua
        </a>
        <?php foreach ($folders_list as $f): ?>
        <a href="?folder=<?= urlencode($f) ?>" class="px-3 py-1.5 rounded-full text-sm font-semibold <?= $filterFolder === $f ? 'bg-gray-900 text-white' : 'bg-white text-gray-600 hover:bg-gray-50' ?>">
            <?= htmlspecialchars($f) ?>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Upload progress -->
    <div id="uploadProgress" class="hidden bg-white rounded-xl shadow-sm p-4 mb-6">
        <p class="text-sm font-semibold text-gray-700 mb-2">Mengupload...</p>
        <div class="w-full bg-gray-200 rounded-full h-2">
            <div id="progressBar" class="bg-gray-800 h-2 rounded-full transition-all" style="width:0%"></div>
        </div>
    </div>

    <!-- Toast copy -->
    <div id="copyToast" class="hidden fixed bottom-6 left-1/2 -translate-x-1/2 bg-gray-900 text-white px-4 py-2 rounded-full text-sm font-semibold z-50 shadow-xl">
        ✅ URL berhasil dicopy!
    </div>

    <!-- Grid gambar -->
    <?php if (empty($allFiles)): ?>
    <div class="bg-white rounded-xl p-16 text-center text-gray-400">
        <p class="text-4xl mb-3">📭</p>
        <p class="font-semibold">Belum ada foto yang diupload</p>
        <p class="text-sm mt-1">Upload foto menggunakan form di atas</p>
    </div>
    <?php else: ?>
    <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
        <?php foreach ($allFiles as $file): ?>
        <div class="group bg-white rounded-xl overflow-hidden shadow-sm hover:shadow-md transition">
            <div class="relative aspect-square cursor-pointer" onclick="copyUrl('<?= htmlspecialchars($file['url']) ?>')">
                <img src="<?= htmlspecialchars($file['url']) ?>" alt="" class="w-full h-full object-cover">
                <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition flex items-center justify-center">
                    <span class="text-white text-xs font-bold bg-black/50 px-2 py-1 rounded">📋 Copy URL</span>
                </div>
            </div>
            <div class="p-2">
                <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($file['filename']) ?></p>
                <p class="text-xs text-gray-400"><?= $file['folder'] ?> · <?= round($file['size']/1024) ?>KB</p>
                <form method="POST" onsubmit="return confirm('Hapus foto ini?')" class="mt-1">
                    <input type="hidden" name="delete_file" value="<?= htmlspecialchars($file['path']) ?>">
                    <button type="submit" class="text-xs text-red-500 hover:text-red-700 font-semibold">🗑 Hapus</button>
                </form>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php endif; ?>
</div>

<script>
function copyUrl(url) {
    navigator.clipboard.writeText(url).then(() => {
        const toast = document.getElementById('copyToast');
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 2000);
    });
}

function uploadMultiple(input) {
    const files = Array.from(input.files);
    if (!files.length) return;

    const progress  = document.getElementById('uploadProgress');
    const bar       = document.getElementById('progressBar');
    progress.classList.remove('hidden');

    let done = 0;
    files.forEach(file => {
        const fd = new FormData();
        fd.append('file', file);
        fd.append('folder', 'general');
        fetch('../api/upload.php', { method: 'POST', body: fd })
            .then(r => r.json())
            .then(() => {
                done++;
                bar.style.width = Math.round(done / files.length * 100) + '%';
                if (done === files.length) {
                    setTimeout(() => location.reload(), 500);
                }
            });
    });
}
</script>
</body>
</html>
