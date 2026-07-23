<?php
// Default values
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'bintanglima';

// Load from .env if it exists
$envFile = __DIR__ . '/../../.env';
if (!file_exists($envFile)) {
    // Coba naik 1 tingkat lagi jika dideploy di dalam folder dist (DocumentRoot)
    $envFile = __DIR__ . '/../../../.env';
}
if (file_exists($envFile)) {
    $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        $line = trim($line);
        if (strpos($line, '#') === 0 || empty($line)) continue; // skip comments / empty
        $parts = explode('=', $line, 2);
        if (count($parts) === 2) {
            $key = trim($parts[0]);
            $val = trim($parts[1]);
            
            // Remove optional quotes
            if ((str_starts_with($val, '"') && str_ends_with($val, '"')) || 
                (str_starts_with($val, "'") && str_ends_with($val, "'"))) {
                $val = substr($val, 1, -1);
            }
            
            if ($key === 'DB_HOST') $db_host = $val;
            if ($key === 'DB_USER') $db_user = $val;
            if ($key === 'DB_PASS') $db_pass = $val;
            if ($key === 'DB_NAME') $db_name = $val;
        }
    }
}

define('DB_HOST', $db_host);
define('DB_USER', $db_user);
define('DB_PASS', $db_pass);
define('DB_NAME', $db_name);

// Auto-detect base URL
$protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
$host     = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$subfolder = '';
if (strpos($scriptName, '/backend/') !== false) {
    $subfolder = substr($scriptName, 0, strpos($scriptName, '/backend/'));
}
define('BASE_URL',    $protocol . '://' . $host . $subfolder);
define('UPLOAD_PATH', __DIR__ . '/../uploads/');
define('UPLOAD_URL',  BASE_URL . '/backend/uploads/');

function getDB(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
        } catch (PDOException $e) {
            http_response_code(500);
            die(json_encode(['error' => 'Database connection failed']));
        }
    }
    return $pdo;
}
