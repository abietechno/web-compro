<?php
require_once __DIR__ . '/../config/database.php';
$db = getDB();

$db->exec("CREATE TABLE IF NOT EXISTS company_values (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title_id VARCHAR(150) NOT NULL,
    title_en VARCHAR(150) NOT NULL,
    description_id TEXT,
    description_en TEXT,
    icon_name VARCHAR(50) DEFAULT 'SparklesIcon',
    sort_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
)");

$count = $db->query("SELECT COUNT(*) FROM company_values")->fetchColumn();
if ($count == 0) {
    $stmt = $db->prepare("INSERT INTO company_values (title_id, title_en, description_id, description_en, icon_name, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->execute(['Inovasi', 'Innovation', 'Kami selalu mencari solusi kreatif dan teknologi terbaru.', 'We always seek creative solutions and the latest technologies.', 'SparklesIcon', 1]);
    $stmt->execute(['Integritas', 'Integrity', 'Kejujuran dan transparansi adalah pondasi kami.', 'Honesty and transparency are our foundation.', 'ShieldCheckIcon', 2]);
    $stmt->execute(['Kolaborasi', 'Collaboration', 'Kami percaya pada kekuatan kerja tim, baik internal maupun dengan klien.', 'We believe in the power of teamwork, both internally and with clients.', 'UsersIcon', 3]);
    $stmt->execute(['Kualitas', 'Quality', 'Komitmen kami adalah memberikan hasil terbaik tanpa kompromi.', 'Our commitment is to deliver the best results without compromise.', 'ClipboardDocumentCheckIcon', 4]);
    echo "Seeded successfully!";
} else {
    echo "Table already exists and has data.";
}
