-- ================================================================
-- JALANKAN FILE INI DI phpMyAdmin untuk fix semua data yang hilang
-- Database: bintanglima
-- ================================================================
USE bintanglima;

-- 1. UI Labels (tombol header, footer, dll)
INSERT INTO company_profile (`key`, value) VALUES
('ui_contact_consultant_id', 'Hubungi Konsultan'),
('ui_contact_consultant_en', 'Contact Consultant'),
('ui_view_details_id',       'Lihat Detail'),
('ui_view_details_en',       'View Details'),
('ui_learn_more_id',         'Pelajari Lebih Lanjut'),
('ui_learn_more_en',         'Learn More'),
('ui_footer_copyright_id',   'CV MENARA SENTRA'),
('ui_footer_copyright_en',   'CV MENARA SENTRA'),
('ui_footer_services_id',    'Layanan'),
('ui_footer_services_en',    'Services'),
('ui_footer_company_id',     'Perusahaan'),
('ui_footer_company_en',     'Company')
ON DUPLICATE KEY UPDATE value = IF(value = '' OR value IS NULL, VALUES(value), value);

-- 2. Hero image URL
INSERT INTO company_profile (`key`, value) VALUES ('hero_image_url', '')
ON DUPLICATE KEY UPDATE `key` = `key`;

-- 3. Footer colors
INSERT INTO company_profile (`key`, value) VALUES
('footer_bg_color',     '#111827'),
('footer_text_color',   '#9ca3af'),
('footer_accent_color', '#ef4444')
ON DUPLICATE KEY UPDATE value = IF(value = '' OR value IS NULL, VALUES(value), value);

-- 4. Home section texts
INSERT INTO company_profile (`key`, value) VALUES
('home_portfolio_title_id',    'Portfolio Terbaru'),
('home_portfolio_title_en',    'Latest Portfolio'),
('home_portfolio_subtitle_id', 'Daya tarik foto-foto dan video terbaru dari portfolio pekerjaan kami.'),
('home_portfolio_subtitle_en', 'The latest photos and videos from our portfolio.'),
('home_services_title_id',     'Layanan Unggulan Kami'),
('home_services_title_en',     'Our Featured Services'),
('home_services_subtitle_id',  'Solusi komprehensif untuk setiap tahap proyek Anda.'),
('home_services_subtitle_en',  'Comprehensive solutions for every stage of your project.'),
('home_about_title_id',        'Tentang Kami'),
('home_about_title_en',        'About Us'),
('home_testimonials_title_id', 'Apa Kata Klien Kami'),
('home_testimonials_title_en', 'What Our Clients Say'),
('home_testimonials_subtitle_id', 'Kepercayaan dan kepuasan Anda adalah prioritas utama kami.'),
('home_testimonials_subtitle_en', 'Your trust and satisfaction are our top priorities.'),
('home_view_all_btn_id',       'Lihat Semua Proyek'),
('home_view_all_btn_en',       'View All Projects'),
('home_more_about_btn_id',     'Selengkapnya Tentang Kami'),
('home_more_about_btn_en',     'More About Us'),
('home_explore_btn_id',        'Jelajahi Layanan'),
('home_explore_btn_en',        'Explore Services'),
('home_portfolio_btn_id',      'Lihat Portfolio'),
('home_portfolio_btn_en',      'View Portfolio'),
('home_chat_product_btn_id',   'Tanya Produk'),
('home_chat_product_btn_en',   'Ask About Product')
ON DUPLICATE KEY UPDATE value = IF(value = '' OR value IS NULL, VALUES(value), value);

-- 5. CTA texts
INSERT INTO company_profile (`key`, value) VALUES
('cta_title_id',    'Siap Mewujudkan Proyek Impian Anda?'),
('cta_title_en',    'Ready to Realize Your Dream Project?'),
('cta_subtitle_id', 'Hubungi kami hari ini untuk konsultasi gratis.'),
('cta_subtitle_en', 'Contact us today for a free consultation.'),
('cta_button_id',   'Hubungi Konsultan Sekarang'),
('cta_button_en',   'Contact a Consultant Now')
ON DUPLICATE KEY UPDATE value = IF(value = '' OR value IS NULL, VALUES(value), value);

-- 6. Footer texts
INSERT INTO company_profile (`key`, value) VALUES
('footer_copyright_id',     'CV MENARA SENTRA'),
('footer_copyright_en',     'CV MENARA SENTRA'),
('footer_services_title_id','Layanan'),
('footer_services_title_en','Services'),
('footer_company_title_id', 'Perusahaan'),
('footer_company_title_en', 'Company')
ON DUPLICATE KEY UPDATE value = IF(value = '' OR value IS NULL, VALUES(value), value);

-- 7. SEO global settings
INSERT INTO company_profile (`key`, value) VALUES
('seo_site_url',              'https://bintanglimasolutions.com'),
('seo_site_name_id',          'Bintang Lima Solutions'),
('seo_site_name_en',          'Bintang Lima Solutions'),
('seo_google_analytics',      ''),
('seo_google_verification',   ''),
('seo_twitter_handle',        '')
ON DUPLICATE KEY UPDATE value = IF(value = '' OR value IS NULL, VALUES(value), value);

-- Verifikasi hasilnya
SELECT `key`, value FROM company_profile
WHERE `key` LIKE 'ui_%'
ORDER BY `key`;
