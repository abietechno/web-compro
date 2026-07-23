-- Jalankan ini di phpMyAdmin → database bintanglima
-- Tab SQL → paste → klik Go

USE bintanglima;

-- Tambah hero_image_url jika belum ada
INSERT INTO company_profile (`key`, value) 
VALUES ('hero_image_url', '')
ON DUPLICATE KEY UPDATE `key` = `key`;

-- Cek hasilnya
SELECT `key`, value FROM company_profile WHERE `key` = 'hero_image_url';
