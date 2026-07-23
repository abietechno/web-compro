-- Jalankan di phpMyAdmin → database bintanglima → tab SQL
USE bintanglima;

INSERT INTO company_profile (`key`, value) VALUES
('footer_copyright_id',     'CV MENARA SENTRA'),
('footer_copyright_en',     'CV MENARA SENTRA'),
('footer_services_title_id','Layanan'),
('footer_services_title_en','Services'),
('footer_company_title_id', 'Perusahaan'),
('footer_company_title_en', 'Company')
ON DUPLICATE KEY UPDATE `key` = `key`;
