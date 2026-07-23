-- ============================================================
-- Migration: Tambah gallery & feature_cards ke tabel services
-- Jalankan di phpMyAdmin atau MySQL CLI: bintanglima database
-- Tanggal: 2026-06-11
-- ============================================================

-- Tambah kolom gallery (JSON array of image URLs)
ALTER TABLE services
    ADD COLUMN IF NOT EXISTS gallery TEXT COMMENT 'JSON array of image URLs' AFTER features_en;

-- Tambah kolom feature cards Indonesia
ALTER TABLE services
    ADD COLUMN IF NOT EXISTS feat_cards_id TEXT COMMENT 'JSON array of {icon,title,desc}' AFTER gallery;

-- Tambah kolom feature cards English
ALTER TABLE services
    ADD COLUMN IF NOT EXISTS feat_cards_en TEXT COMMENT 'JSON array of {icon,title,desc}' AFTER feat_cards_id;

-- Verifikasi kolom berhasil ditambahkan
SELECT COLUMN_NAME, DATA_TYPE, COLUMN_COMMENT
FROM INFORMATION_SCHEMA.COLUMNS
WHERE TABLE_SCHEMA = DATABASE()
  AND TABLE_NAME = 'services'
  AND COLUMN_NAME IN ('gallery', 'feat_cards_id', 'feat_cards_en');
