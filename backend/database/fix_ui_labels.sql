-- Jalankan di phpMyAdmin → database bintanglima → tab SQL
USE bintanglima;

INSERT INTO company_profile (`key`, value) VALUES
-- Header
('ui_contact_consultant_id', 'Hubungi Konsultan'),
('ui_contact_consultant_en', 'Contact Consultant'),
('ui_view_details_id',       'Lihat Detail'),
('ui_view_details_en',       'View Details'),
('ui_learn_more_id',         'Pelajari Lebih Lanjut'),
('ui_learn_more_en',         'Learn More'),
-- Footer
('ui_footer_copyright_id',   'CV MENARA SENTRA'),
('ui_footer_copyright_en',   'CV MENARA SENTRA'),
('ui_footer_services_id',    'Layanan'),
('ui_footer_services_en',    'Services'),
('ui_footer_company_id',     'Perusahaan'),
('ui_footer_company_en',     'Company')
ON DUPLICATE KEY UPDATE `key` = `key`;
