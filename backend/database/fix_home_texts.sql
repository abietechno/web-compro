-- Jalankan di phpMyAdmin → database bintanglima → tab SQL
USE bintanglima;

INSERT INTO company_profile (`key`, value) VALUES
('home_portfolio_title_id',    'Portfolio Terbaru'),
('home_portfolio_title_en',    'Latest Portfolio'),
('home_portfolio_subtitle_id', 'Daya tarik foto-foto dan video terbaru dari portfolio pekerjaan konstruksi dan desain interior/eksterior Menara Sentra.'),
('home_portfolio_subtitle_en', 'The appeal of the latest photos and videos from Menara Sentra construction and interior/exterior design portfolio.'),
('home_services_title_id',     'Layanan Unggulan Kami'),
('home_services_title_en',     'Our Featured Services'),
('home_services_subtitle_id',  'Solusi komprehensif untuk setiap tahap proyek Anda, dari ide hingga realisasi.'),
('home_services_subtitle_en',  'Comprehensive solutions for every stage of your project, from idea to realization.'),
('home_about_title_id',        'Tentang Menara Sentra'),
('home_about_title_en',        'About Menara Sentra'),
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
('cta_title_id',               'Siap Mewujudkan Proyek Impian Anda?'),
('cta_title_en',               'Ready to Realize Your Dream Project?'),
('cta_subtitle_id',            'Hubungi kami hari ini untuk konsultasi gratis dan mulailah perjalanan Anda bersama tim ahli kami.'),
('cta_subtitle_en',            'Contact us today for a free consultation and start your journey with our expert team.'),
('cta_button_id',              'Hubungi Konsultan Sekarang'),
('cta_button_en',              'Contact a Consultant Now')
ON DUPLICATE KEY UPDATE `key` = `key`;
