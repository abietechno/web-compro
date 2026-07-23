<?php
require_once __DIR__ . '/../config/auth.php';
require_once __DIR__ . '/../config/database.php';
requireLogin();

$db = getDB();
$stats = [
    'services'     => $db->query("SELECT COUNT(*) FROM services WHERE is_active=1")->fetchColumn(),
    'products'     => $db->query("SELECT COUNT(*) FROM products WHERE is_active=1")->fetchColumn(),
    'projects'     => $db->query("SELECT COUNT(*) FROM projects WHERE is_active=1")->fetchColumn(),
    'testimonials' => $db->query("SELECT COUNT(*) FROM testimonials WHERE is_active=1")->fetchColumn(),
    'team'         => $db->query("SELECT COUNT(*) FROM team_members WHERE is_active=1")->fetchColumn(),
    'blog'         => $db->query("SELECT COUNT(*) FROM blog_posts WHERE is_active=1")->fetchColumn(),
    'values'       => $db->query("SELECT COUNT(*) FROM company_values WHERE is_active=1")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<?php include __DIR__ . '/partials/navbar.php'; ?>

<div class="max-w-7xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-extrabold text-gray-800 mb-2">Dashboard</h1>
    <p class="text-gray-500 mb-8">Selamat datang di panel admin Bintanglima</p>

    <!-- Stats -->
    <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-7 gap-4 mb-10">
        <?php foreach ([
            ['label'=>'Nilai-Nilai',  'count'=>$stats['values'],       'href'=>'values.php',       'color'=>'bg-indigo-500'],
            ['label'=>'Layanan',      'count'=>$stats['services'],     'href'=>'services.php',     'color'=>'bg-blue-500'],
            ['label'=>'Produk',       'count'=>$stats['products'],     'href'=>'products.php',     'color'=>'bg-emerald-500'],
            ['label'=>'Proyek',       'count'=>$stats['projects'],     'href'=>'projects.php',     'color'=>'bg-teal-500'],
            ['label'=>'Testimonial',  'count'=>$stats['testimonials'], 'href'=>'testimonials.php', 'color'=>'bg-yellow-500'],
            ['label'=>'Tim',          'count'=>$stats['team'],         'href'=>'team.php',         'color'=>'bg-purple-500'],
            ['label'=>'Blog',         'count'=>$stats['blog'],         'href'=>'blog.php',         'color'=>'bg-red-500'],
        ] as $s): ?>
        <a href="<?= $s['href'] ?>" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md transition group">
            <div class="<?= $s['color'] ?> text-white text-2xl font-extrabold w-12 h-12 rounded-lg flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
                <?= $s['count'] ?>
            </div>
            <p class="font-semibold text-gray-700"><?= $s['label'] ?></p>
        </a>
        <?php endforeach; ?>
    </div>

    <!-- Quick Actions -->
    <h2 class="text-xl font-bold text-gray-700 mb-4">Kelola Konten</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ([
            ['title'=>'Company Profile',  'desc'=>'Logo, nama, alamat, kontak, hero text', 'href'=>'company.php',      'icon'=>'🏢'],
            ['title'=>'Nilai-Nilai Kami', 'desc'=>'Kelola nilai-nilai filosofi perusahaan', 'href'=>'values.php',       'icon'=>'💎'],
            ['title'=>'Layanan',          'desc'=>'Tambah, edit, hapus layanan',            'href'=>'services.php',     'icon'=>'⚙️'],
            ['title'=>'Produk',           'desc'=>'Kelola data dan foto produk',            'href'=>'products.php',     'icon'=>'📦'],
            ['title'=>'Proyek',           'desc'=>'Kelola foto dan laporan proyek',         'href'=>'projects.php',     'icon'=>'🏗️'],
            ['title'=>'Testimonial',      'desc'=>'Review dan ulasan klien',                'href'=>'testimonials.php', 'icon'=>'💬'],
            ['title'=>'Tim',              'desc'=>'Anggota tim dan jabatan',                 'href'=>'team.php',         'icon'=>'👥'],
            ['title'=>'Blog',             'desc'=>'Artikel dan berita terbaru',              'href'=>'blog.php',         'icon'=>'📝'],
            ['title'=>'Kontak WA',        'desc'=>'Multi nomor WA untuk floating button',    'href'=>'contacts.php',     'icon'=>'📱'],
            ['title'=>'Media Library',    'desc'=>'Upload dan kelola semua foto',            'href'=>'media.php',        'icon'=>'📷'],
            ['title'=>'SEO Settings',     'desc'=>'Meta title, description, keywords per halaman + Google Analytics', 'href'=>'seo.php', 'icon'=>'🔍'],
        ] as $item): ?>
        <a href="<?= $item['href'] ?>" class="bg-white rounded-xl shadow-sm p-6 hover:shadow-md hover:-translate-y-1 transition-all flex items-start gap-4">
            <span class="text-3xl"><?= $item['icon'] ?></span>
            <div>
                <h3 class="font-bold text-gray-800"><?= $item['title'] ?></h3>
                <p class="text-sm text-gray-500 mt-1"><?= $item['desc'] ?></p>
            </div>
        </a>
        <?php endforeach; ?>
    </div>
</div>
</body>
</html>
