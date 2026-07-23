<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Auto-detect base path (works both locally and in production)
function getAdminBase(): string {
    $scriptDir = dirname($_SERVER['SCRIPT_NAME'] ?? '');
    // Naik satu level dari /admin ke /backend/admin
    // Cari bagian 'backend/admin' dan ambil path sampai sana
    $scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
    if (strpos($scriptName, '/backend/admin') !== false) {
        return substr($scriptName, 0, strpos($scriptName, '/backend/admin')) . '/backend/admin';
    }
    return '/backend/admin';
}

function isLoggedIn(): bool {
    return isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true;
}

function requireLogin(): void {
    if (!isLoggedIn()) {
        $base = getAdminBase();
        header('Location: ' . $base . '/login.php');
        exit;
    }
}

function login(string $user, string $pass): bool {
    // Baca credentials dari file .env jika ada
    $envFile   = __DIR__ . '/../../.env';
    if (!file_exists($envFile)) {
        $envFile = __DIR__ . '/../../../.env';
    }
    $adminUser = 'admin';
    $adminPass = 'admin123'; // default

    if (file_exists($envFile)) {
        $lines = file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        foreach ($lines as $line) {
            $line = trim($line);
            if (str_starts_with($line, 'ADMIN_USER=')) $adminUser = trim(substr($line, 11));
            if (str_starts_with($line, 'ADMIN_PASS=')) $adminPass = trim(substr($line, 11));
        }
    }

    if ($user === $adminUser && $pass === $adminPass) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_user']      = $user;
        return true;
    }
    return false;
}

function logout(): void {
    $_SESSION = [];
    session_destroy();
    $base = getAdminBase();
    header('Location: ' . $base . '/login.php');
    exit;
}
