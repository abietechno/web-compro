-- ============================================
-- Bintanglima CMS Database Schema
-- Run this in phpMyAdmin on database: bintanglima
-- ============================================

CREATE DATABASE IF NOT EXISTS bintanglima CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bintanglima;

-- Company Profile (logo, nama, tagline, kontak)
CREATE TABLE IF NOT EXISTS company_profile (
    id INT AUTO_INCREMENT PRIMARY KEY,
    `key` VARCHAR(100) NOT NULL UNIQUE,
    value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Services
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    icon_name VARCHAR(50) DEFAULT 'faBuilding',
    label_id VARCHAR(100) NOT NULL,
    label_en VARCHAR(100) NOT NULL,
    description_id TEXT,
    description_en TEXT,
    image_url VARCHAR(500),
    features_id TEXT COMMENT 'JSON array',
    features_en TEXT COMMENT 'JSON array',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Portfolio
CREATE TABLE IF NOT EXISTS portfolio (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(100) NOT NULL UNIQUE,
    client_name_id VARCHAR(200),
    client_name_en VARCHAR(200),
    alt_id VARCHAR(200),
    alt_en VARCHAR(200),
    cover_image VARCHAR(500),
    type ENUM('image','video') DEFAULT 'image',
    gallery TEXT COMMENT 'JSON array of image URLs',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Testimonials
CREATE TABLE IF NOT EXISTS testimonials (
    id INT AUTO_INCREMENT PRIMARY KEY,
    quote_id TEXT,
    quote_en TEXT,
    author VARCHAR(100),
    role_id VARCHAR(150),
    role_en VARCHAR(150),
    image_url VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Team Members
CREATE TABLE IF NOT EXISTS team_members (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(150) NOT NULL,
    role_id VARCHAR(150),
    role_en VARCHAR(150),
    image_url VARCHAR(500),
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Blog Posts
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slug VARCHAR(200) NOT NULL UNIQUE,
    title_id VARCHAR(300),
    title_en VARCHAR(300),
    excerpt_id TEXT,
    excerpt_en TEXT,
    content_id LONGTEXT,
    content_en LONGTEXT,
    image_url VARCHAR(500),
    category_id VARCHAR(100),
    category_en VARCHAR(100),
    author_name VARCHAR(100),
    author_image VARCHAR(500),
    read_time VARCHAR(20) DEFAULT '5 min read',
    published_at DATE,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Nav Items
CREATE TABLE IF NOT EXISTS nav_items (
    id INT AUTO_INCREMENT PRIMARY KEY,
    label_id VARCHAR(100),
    label_en VARCHAR(100),
    page_key VARCHAR(100) NOT NULL,
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1
);

-- ============================================
-- Seed: Company Profile
-- ============================================
INSERT INTO company_profile (`key`, value) VALUES
('name', ''),
('tagline_id', 'Solusi Konstruksi dan Desain Interior/Eksterior Terpercaya.'),
('tagline_en', 'Trusted Construction and Interior/Exterior Design Solutions.'),
('logo_url', '/images/logo/logo.png'),
('address', 'JL.Bratang Gede VI B NO 50, Surabaya'),
('phone', '081.235.777.379'),
('email', 'info@menarasentra.co.id'),
('about_id', 'Menara Sentra adalah perusahaan konstruksi dan desain yang berkomitmen untuk memberikan kualitas, inovasi, dan kepuasan pelanggan. Sejak didirikan, kami telah berhasil menyelesaikan berbagai proyek bergengsi, dari perumahan hingga bangunan komersial.'),
('about_en', 'Menara Sentra is a construction and design company committed to delivering quality, innovation, and customer satisfaction.'),
('maps_embed_url', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.340032943481!2d112.75916031477517!3d-7.315961994720198!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb76e7b41e8d%3A0x8e83b680c2f81d11'),
('whatsapp_message_id', 'Halo, saya ingin bertanya tentang layanan MENARA SENTRA.'),
('whatsapp_message_en', 'Hello, I would like to ask about MENARA SENTRA services.'),
('hero_title_id', 'Membangun Visi, <span class="text-menara-red-500">Menciptakan Mahakarya</span>'),
('hero_title_en', 'Building Vision, <span class="text-menara-red-500">Creating Masterpieces</span>'),
('hero_subtitle_id', 'Solusi Konstruksi dan Desain Interior/Eksterior Terpercaya. Kami adalah mitra terpercaya Anda dalam layanan desain, konstruksi, dan manajemen proyek.'),
('hero_subtitle_en', 'Trusted Construction and Interior/Exterior Design Solutions. We are your trusted partner in design, construction, and project management services.'),
('hero_image_url', '/images/slider/mns.png');

-- Seed: Services
INSERT INTO services (slug, icon_name, label_id, label_en, description_id, description_en, image_url, features_id, features_en, sort_order) VALUES
('interior-design', 'faCouch', 'Desain Interior', 'Interior Design', 'Ciptakan ruang yang fungsional dan estetis.', 'Create functional and aesthetic spaces.', 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1470&q=80', '["Konsep dan Perencanaan Tata Ruang","Pemilihan Warna, Material, dan Pencahayaan","Desain Furnitur Kustom","Visualisasi 3D Realistis","Manajemen Proyek dari Awal hingga Akhir"]', '["Space Planning and Concept","Color, Material, and Lighting Selection","Custom Furniture Design","Realistic 3D Visualization","Project Management Start to Finish"]', 1),
('construction', 'faBuilding', 'Konstruksi', 'Construction', 'Bangun impian Anda dengan standar kualitas tertinggi.', 'Build your dreams with the highest quality standards.', 'https://images.unsplash.com/photo-1579548122204-c1157c6c7a4d?auto=format&fit=crop&w=1470&q=80', '["Pembangunan Baru","Renovasi dan Perluasan","Manajemen Konstruksi","Kontrol Kualitas yang Ketat","Kepatuhan Terhadap Standar Keselamatan"]', '["New Construction","Renovation and Expansion","Construction Management","Strict Quality Control","Safety Standards Compliance"]', 2),
('architecture', 'faCube', 'Arsitektur', 'Architecture', 'Desain inovatif yang menggabungkan seni dan teknik.', 'Innovative designs that combine art and engineering.', 'https://images.unsplash.com/photo-1511314022378-9e5591a25de3?auto=format&fit=crop&w=1470&q=80', '["Desain Konseptual","Gambar Kerja Detail","Pengurusan IMB","Desain Berkelanjutan","Integrasi Lanskap dan Interior"]', '["Conceptual Design","Detailed Working Drawings","Building Permit Processing","Sustainable Design","Landscape and Interior Integration"]', 3),
('custom-furniture', 'faCouch', 'Furnitur Kustom', 'Custom Furniture', 'Perabotan yang dirancang khusus untuk ruang Anda.', 'Furniture designed specifically for your space.', 'https://images.unsplash.com/photo-1555041469-a586c61ea9bc?auto=format&fit=crop&w=1470&q=80', '["Konsultasi Desain Furnitur","Pemilihan Material Premium","Pengerjaan oleh Pengrajin Berpengalaman","Kitchen Sets, Lemari, Meja, dll.","Finishing Berkualitas Tinggi"]', '["Furniture Design Consultation","Premium Material Selection","Crafted by Experienced Artisans","Kitchen Sets, Wardrobes, Tables, etc.","High Quality Finishing"]', 4),
('project-management', 'faListCheck', 'Manajemen Proyek', 'Project Management', 'Pastikan proyek berjalan lancar, tepat waktu, dan sesuai anggaran.', 'Ensure projects run smoothly, on time, and on budget.', 'https://images.unsplash.com/photo-1543269865-cbf427effbad?auto=format&fit=crop&w=1470&q=80', '["Perencanaan dan Penjadwalan Proyek","Manajemen Anggaran dan Biaya","Pengadaan dan Manajemen Kontraktor","Pengawasan Lapangan","Pelaporan Progres Berkala"]', '["Project Planning and Scheduling","Budget and Cost Management","Procurement and Contractor Management","Field Supervision","Regular Progress Reporting"]', 5),
('landscape-design', 'faSeedling', 'Desain Landscape', 'Landscape Design', 'Ubah area luar Anda menjadi oasis yang indah.', 'Transform your outdoor area into a beautiful oasis.', 'https://images.unsplash.com/photo-1549463259-70371900146a?auto=format&fit=crop&w=1470&q=80', '["Desain Taman dan Area Hijau","Pemilihan Tanaman yang Sesuai Iklim","Instalasi Hardscape","Sistem Irigasi dan Pencahayaan Taman","Perawatan Lanskap"]', '["Garden and Green Area Design","Climate-Appropriate Plant Selection","Hardscape Installation","Irrigation and Garden Lighting Systems","Landscape Maintenance"]', 6);

-- Seed: Testimonials
INSERT INTO testimonials (quote_id, quote_en, author, role_id, role_en, image_url, sort_order) VALUES
('Menara Sentra mengubah rumah kami menjadi sebuah mahakarya. Profesionalisme dan perhatian terhadap detail sangat luar biasa.', 'Menara Sentra transformed our home into a masterpiece. The professionalism and attention to detail is amazing.', 'Budi & Citra', 'Pemilik Rumah, Jakarta', 'Homeowner, Jakarta', 'https://images.unsplash.com/photo-1599566150163-29194dcaad36?auto=format&fit=crop&w=250&q=80', 1),
('Proyek kantor kami selesai tepat waktu dan sesuai anggaran. Komunikasi tim Menara Sentra sangat baik sepanjang proses.', 'Our office project was completed on time and on budget. The communication from the Menara Sentra team was excellent throughout.', 'Andi Wijaya', 'CEO, TechCorp', 'CEO, TechCorp', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=250&q=80', 2),
('Desain interior dari Menara Sentra benar-benar melampaui ekspektasi kami. Mereka berhasil menangkap visi kami dengan sempurna.', 'The interior design from Menara Sentra truly exceeded our expectations. They perfectly captured our vision.', 'Rina Hartono', 'Manajer Restoran', 'Restaurant Manager', 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=250&q=80', 3);

-- Seed: Team Members
INSERT INTO team_members (name, role_id, role_en, image_url, sort_order) VALUES
('ir.Ernanto Adji,S.T Sipil', 'Founder & CEO', 'Founder & CEO', 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=250&q=80', 1),
('Abdullah S.T Sipil', 'Manager Project', 'Project Manager', 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=250&q=80', 2),
('Rian Pratama S.T Sipil', 'Pelaksana Project', 'Project Executor', 'https://images.unsplash.com/photo-1568602471122-7832951cc4c5?auto=format&fit=crop&w=250&q=80', 3);
