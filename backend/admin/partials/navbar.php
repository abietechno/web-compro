<?php
// Auto-detect website URL untuk link "Lihat Website"
$protocol  = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host      = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
// Ambil base path sebelum /backend/
$basePath  = '';
if (strpos($scriptName, '/backend/') !== false) {
    $basePath = substr($scriptName, 0, strpos($scriptName, '/backend/'));
}
$websiteUrl = $protocol . '://' . $host . $basePath . '/';
?>
<nav class="bg-gray-900 text-white px-4 py-3 flex items-center justify-between shadow-lg">
    <div class="flex items-center gap-6">
        <a href="index.php" class="font-extrabold text-lg tracking-tight whitespace-nowrap">🏗️ CMS Admin</a>
        <div class="hidden md:flex items-center gap-4 text-sm">
            <a href="company.php"      class="hover:text-yellow-400 transition">Company</a>
            <a href="values.php"       class="hover:text-yellow-400 transition">💎 Nilai-Nilai</a>
            <a href="services.php"     class="hover:text-yellow-400 transition">Layanan</a>
            <a href="products.php"     class="hover:text-yellow-400 transition">📦 Produk</a>
            <a href="projects.php"     class="hover:text-yellow-400 transition">🏗️ Proyek</a>
            <a href="testimonials.php" class="hover:text-yellow-400 transition">Testimonial</a>
            <a href="team.php"         class="hover:text-yellow-400 transition">Tim</a>
            <a href="blog.php"         class="hover:text-yellow-400 transition">Blog</a>
            <a href="contacts.php"     class="hover:text-yellow-400 transition">📱 Kontak WA</a>
            <a href="media.php"        class="hover:text-yellow-400 transition">📷 Media</a>
            <a href="seo.php"          class="hover:text-yellow-400 transition">🔍 SEO</a>
        </div>
    </div>
    <div class="flex items-center gap-3">
        <a href="<?= htmlspecialchars($websiteUrl) ?>" target="_blank"
           class="text-sm text-gray-400 hover:text-white transition hidden sm:block">
            Lihat Website →
        </a>
        <a href="logout.php"
           class="text-sm bg-red-600 hover:bg-red-500 px-3 py-1.5 rounded-lg transition">
            Logout
        </a>
    </div>
</nav>
