-- ============================================
-- Update v2: Tambah hero_image_url + seed portfolio
-- Jalankan di phpMyAdmin pada database bintanglima
-- ============================================

USE bintanglima;

-- Tambah hero image URL ke company profile
INSERT INTO company_profile (`key`, value) VALUES ('hero_image_url', '/images/slider/mns.png')
ON DUPLICATE KEY UPDATE value = VALUES(value);

-- Seed Portfolio (kalau belum ada data)
INSERT IGNORE INTO portfolio (slug, client_name_id, client_name_en, alt_id, alt_en, cover_image, type, gallery, sort_order, is_active) VALUES
('desain-villa-modern',
 'Klien: Desain Villa Modern', 'Client: Modern Villa Design',
 'Desain Villa Modern', 'Modern Villa Design',
 'https://images.unsplash.com/photo-1512917774080-9991f1c4c750?auto=format&fit=crop&w=1470&q=80',
 'image',
 '["https://images.unsplash.com/photo-1613490493576-7fde63acd811?auto=format&fit=crop&w=1470&q=80","https://images.unsplash.com/photo-1582268611958-ebfd161ef9cf?auto=format&fit=crop&w=1470&q=80","https://images.unsplash.com/photo-1600585152225-358ea60c7a09?auto=format&fit=crop&w=1470&q=80"]',
 1, 1),

('fasad-rumah-minimalis',
 'Klien: Fasad Rumah Minimalis', 'Client: Minimalist House Facade',
 'Fasad Rumah Minimalis', 'Minimalist House Facade',
 'https://plus.unsplash.com/premium_photo-1661881396947-8818501ba641?auto=format&fit=crop&q=80&w=774',
 'image',
 '["https://images.unsplash.com/photo-1580587771525-78b9dba3b914?auto=format&fit=crop&w=1374&q=80","https://images.unsplash.com/photo-1564013799919-ab600027ffc6?auto=format&fit=crop&w=1470&q=80"]',
 2, 1),

('interior-ruang-keluarga',
 'Klien: Interior Ruang Keluarga', 'Client: Living Room Interior',
 'Interior Ruang Keluarga', 'Living Room Interior',
 'https://plus.unsplash.com/premium_photo-1661876153603-50c32eac30f6?auto=format&fit=crop&q=80&w=901',
 'video',
 '["https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1470&q=80","https://images.unsplash.com/photo-1616046229478-9901c5536a45?auto=format&fit=crop&w=1180&q=80"]',
 3, 1),

('dapur-mewah',
 'Klien: Dapur Mewah', 'Client: Luxury Kitchen',
 'Dapur Mewah', 'Luxury Kitchen',
 'https://plus.unsplash.com/premium_photo-1746363361902-29227dc82bca?auto=format&fit=crop&q=80&w=774',
 'image',
 '["https://images.unsplash.com/photo-1556912173-3bb406ef7e77?auto=format&fit=crop&w=1470&q=80","https://images.unsplash.com/photo-1600566753190-17f0e278e154?auto=format&fit=crop&w=1470&q=80"]',
 4, 1),

('desain-apartemen-kota',
 'Klien: Desain Apartemen Kota', 'Client: City Apartment Design',
 'Desain Apartemen Kota', 'City Apartment Design',
 'https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1380&q=80',
 'image',
 '["https://images.unsplash.com/photo-1502672260266-1c1ef2d93688?auto=format&fit=crop&w=1380&q=80","https://images.unsplash.com/photo-1522708323590-d24dbb6b0267?auto=format&fit=crop&w=1470&q=80"]',
 5, 1),

('kamar-tidur-nyaman',
 'Klien: Kamar Tidur Nyaman', 'Client: Comfortable Bedroom',
 'Kamar Tidur Nyaman', 'Comfortable Bedroom',
 'https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1470&q=80',
 'image',
 '["https://images.unsplash.com/photo-1560448204-e02f11c3d0e2?auto=format&fit=crop&w=1470&q=80","https://images.unsplash.com/photo-1595526114035-0d45ed16da31?auto=format&fit=crop&w=1374&q=80"]',
 6, 1),

('lobi-kantor-modern',
 'Klien: Lobi Kantor Modern', 'Client: Modern Office Lobby',
 'Lobi Kantor Modern', 'Modern Office Lobby',
 'https://images.unsplash.com/photo-1572120360610-d971b9d7767c?auto=format&fit=crop&w=1470&q=80',
 'image',
 '["https://images.unsplash.com/photo-1521737852583-dc1b5ab7f682?auto=format&fit=crop&w=687&q=80","https://images.unsplash.com/photo-1604328698692-f76ea9498e76?auto=format&fit=crop&w=1470&q=80"]',
 7, 1),

('ruang-kerja-estetis',
 'Klien: Ruang Kerja Estetis', 'Client: Aesthetic Workspace',
 'Ruang Kerja Estetis', 'Aesthetic Workspace',
 'https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?auto=format&fit=crop&w=687&q=80',
 'image',
 '["https://images.unsplash.com/photo-1533090481720-856c6e3c1fdc?auto=format&fit=crop&w=687&q=80"]',
 8, 1),

('taman-belakang-asri',
 'Klien: Taman Belakang Asri', 'Client: Beautiful Backyard Garden',
 'Taman Belakang Asri', 'Beautiful Backyard Garden',
 'https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?auto=format&fit=crop&q=80&w=1031',
 'image',
 '["https://plus.unsplash.com/premium_photo-1661913412680-c274b6fea096?auto=format&fit=crop&q=80&w=1031"]',
 9, 1);
