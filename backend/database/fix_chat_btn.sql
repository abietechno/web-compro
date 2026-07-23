-- Jalankan di phpMyAdmin → database bintanglima → tab SQL
USE bintanglima;

INSERT INTO company_profile (`key`, value) VALUES
('home_chat_product_btn_id', 'Tanya Produk'),
('home_chat_product_btn_en', 'Ask About Product')
ON DUPLICATE KEY UPDATE `key` = `key`;
