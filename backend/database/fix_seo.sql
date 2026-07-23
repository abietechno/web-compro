-- Jalankan di phpMyAdmin → database bintanglima → tab SQL
USE bintanglima;

CREATE TABLE IF NOT EXISTS seo_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_key VARCHAR(50) NOT NULL UNIQUE,
    page_label VARCHAR(100) NOT NULL,
    title_id VARCHAR(200),
    title_en VARCHAR(200),
    description_id TEXT,
    description_en TEXT,
    keywords_id TEXT,
    keywords_en TEXT,
    og_image VARCHAR(500),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO seo_settings (page_key, page_label, title_id, title_en, description_id, description_en, keywords_id, keywords_en) VALUES
('home',               'Beranda (Homepage)',         'Bintang Lima Solutions - Jasa Konstruksi & Desain Interior Surabaya', 'Bintang Lima Solutions - Construction & Interior Design Surabaya', 'Solusi konstruksi dan desain interior/eksterior terpercaya di Surabaya. Wujudkan ruang impian Anda bersama tim profesional kami.', 'Trusted construction and interior/exterior design solutions in Surabaya. Realize your dream space with our professional team.', 'konstruksi surabaya, desain interior surabaya, kontraktor, arsitektur, renovasi rumah', 'construction surabaya, interior design surabaya, contractor, architecture, home renovation'),
('services',           'Halaman Layanan',            'Layanan | Bintang Lima Solutions', 'Services | Bintang Lima Solutions', 'Layanan desain interior, konstruksi, arsitektur, furnitur kustom, manajemen proyek, dan landscape.', 'Interior design, construction, architecture, custom furniture, project management, and landscape services.', 'layanan konstruksi, desain interior, arsitektur, furnitur kustom', 'construction services, interior design, architecture, custom furniture'),
('portfolio',          'Halaman Portfolio',          'Portfolio Proyek | Bintang Lima Solutions', 'Project Portfolio | Bintang Lima Solutions', 'Lihat koleksi proyek terbaik kami — villa modern, interior rumah, dapur mewah, hingga taman landscaping.', 'See our best project collection — modern villas, home interiors, luxury kitchens, and landscape gardens.', 'portfolio konstruksi, proyek desain interior, galeri arsitektur', 'construction portfolio, interior design projects, architecture gallery'),
('company',            'Halaman Tentang Kami',       'Tentang Kami | Bintang Lima Solutions', 'About Us | Bintang Lima Solutions', 'Tim profesional konstruksi dan desain berpengalaman. Komitmen terhadap kualitas, ketepatan waktu, dan kepuasan klien.', 'Experienced professional construction and design team. Committed to quality, timeliness, and client satisfaction.', 'tentang bintang lima solutions, kontraktor surabaya, tim profesional', 'about bintang lima solutions, surabaya contractor, professional team'),
('contact',            'Halaman Kontak',             'Hubungi Kami | Bintang Lima Solutions', 'Contact Us | Bintang Lima Solutions', 'Konsultasi gratis! Hubungi Bintang Lima Solutions untuk proyek konstruksi dan desain interior Anda.', 'Free consultation! Contact Bintang Lima Solutions for your construction and interior design project.', 'kontak kontraktor surabaya, konsultasi desain interior, hubungi kami', 'contact surabaya contractor, interior design consultation, contact us'),
('interior-design',    'Layanan: Desain Interior',   'Desain Interior | Bintang Lima Solutions', 'Interior Design | Bintang Lima Solutions', 'Layanan desain interior profesional — ruang tamu, kamar tidur, dapur, kantor. Visualisasi 3D realistis.', 'Professional interior design services — living room, bedroom, kitchen, office. Realistic 3D visualization.', 'desain interior surabaya, interior design, renovasi interior', 'interior design surabaya, interior renovation'),
('construction',       'Layanan: Konstruksi',        'Konstruksi | Bintang Lima Solutions', 'Construction | Bintang Lima Solutions', 'Jasa konstruksi berkualitas tinggi — pembangunan baru, renovasi, perluasan. Tepat waktu dan sesuai anggaran.', 'High quality construction services — new buildings, renovation, expansion. On time and on budget.', 'jasa konstruksi surabaya, kontraktor bangunan, renovasi rumah', 'construction services surabaya, building contractor, home renovation'),
('architecture',       'Layanan: Arsitektur',        'Arsitektur | Bintang Lima Solutions', 'Architecture | Bintang Lima Solutions', 'Desain arsitektur inovatif — estetika dan fungsi. Pengurusan IMB, green design, integrasi lanskap.', 'Innovative architectural design — aesthetics and function. Building permits, green design, landscape integration.', 'arsitek surabaya, desain arsitektur, gambar kerja, IMB', 'architect surabaya, architectural design, building permit'),
('custom-furniture',   'Layanan: Furnitur Kustom',   'Furnitur Kustom | Bintang Lima Solutions', 'Custom Furniture | Bintang Lima Solutions', 'Furnitur kustom sesuai selera dan ukuran ruangan. Kitchen set, lemari, meja, dan perabot premium.', 'Custom furniture to your taste and room size. Kitchen sets, wardrobes, tables, and premium furnishings.', 'furnitur kustom surabaya, kitchen set, lemari custom', 'custom furniture surabaya, kitchen set, custom wardrobe'),
('project-management', 'Layanan: Manajemen Proyek',  'Manajemen Proyek | Bintang Lima Solutions', 'Project Management | Bintang Lima Solutions', 'Layanan manajemen proyek — tepat waktu, sesuai anggaran, pengawasan penuh dari awal hingga selesai.', 'Project management services — on time, on budget, full supervision from start to finish.', 'manajemen proyek konstruksi, project manager, pengawas bangunan', 'construction project management, project manager, site supervisor'),
('landscape',          'Layanan: Desain Lanskap',    'Desain Lanskap | Bintang Lima Solutions', 'Landscape Design | Bintang Lima Solutions', 'Desain taman dan lanskap profesional. Taman, jalan setapak, sistem irigasi, dan pencahayaan outdoor.', 'Professional garden and landscape design. Gardens, walkways, irrigation systems, and outdoor lighting.', 'desain taman surabaya, landscape design, taman rumah', 'garden design surabaya, landscape design, home garden')
ON DUPLICATE KEY UPDATE page_key = page_key;

-- Tambah juga site-wide SEO settings ke company_profile
INSERT INTO company_profile (`key`, value) VALUES
('seo_site_url',         'https://bintanglimasolutions.com'),
('seo_site_name_id',     'Bintang Lima Solutions'),
('seo_site_name_en',     'Bintang Lima Solutions'),
('seo_twitter_handle',   ''),
('seo_google_analytics', ''),
('seo_google_verification', '')
ON DUPLICATE KEY UPDATE `key` = `key`;
