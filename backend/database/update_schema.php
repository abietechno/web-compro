<?php
require_once __DIR__ . '/../config/database.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    $db = getDB();
    
    // Ambil semua nama tabel
    $stmt = $db->query("SHOW TABLES");
    $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
    
    $hasPortfolio = in_array('portfolio', $tables);
    $hasProducts  = in_array('products', $tables);
    $hasProjects  = in_array('projects', $tables);
    
    echo "Starting schema update...\n";
    
    // Rename portfolio ke products jika portfolio ada dan products belum ada
    if ($hasPortfolio && !$hasProducts) {
        $db->exec("RENAME TABLE portfolio TO products");
        echo "✅ Table 'portfolio' renamed to 'products'.\n";
    } else {
        echo "ℹ️ No rename needed (portfolio missing or products already exists).\n";
        // Buat tabel products jika tidak ada sama sekali
        if (!$hasProducts) {
            $db->exec("CREATE TABLE IF NOT EXISTS products (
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
            )");
            echo "✅ Table 'products' created.\n";
        }
    }
    
    // Buat tabel projects jika belum ada
    if (!$hasProjects) {
        $db->exec("CREATE TABLE IF NOT EXISTS projects (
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
        )");
        echo "✅ Table 'projects' created.\n";
    } else {
        echo "ℹ️ Table 'projects' already exists.\n";
    }
    
    echo "\n🎉 Schema update completed successfully!\n";
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage() . "\n";
}
