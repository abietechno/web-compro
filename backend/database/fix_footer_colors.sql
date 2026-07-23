-- Jalankan di phpMyAdmin → database bintanglima → tab SQL
USE bintanglima;

INSERT INTO company_profile (`key`, value) VALUES
('footer_bg_color',     '#111827'),
('footer_text_color',   '#9ca3af'),
('footer_accent_color', '#ef4444')
ON DUPLICATE KEY UPDATE `key` = `key`;
