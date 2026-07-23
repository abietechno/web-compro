<?php
require_once __DIR__ . '/../config/auth.php';

// Auto-detect admin URL — works both at localhost/bintanglima/backend/admin and domain.com/backend/admin
$adminUrl = getAdminBase();

if (isLoggedIn()) {
    header('Location: ' . $adminUrl . '/');
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (login($_POST['username'] ?? '', $_POST['password'] ?? '')) {
        header('Location: ' . $adminUrl . '/');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login</title>
<script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-900 flex items-center justify-center">
<div class="bg-white rounded-2xl shadow-2xl p-10 w-full max-w-sm">
    <h1 class="text-2xl font-extrabold text-gray-800 text-center mb-2">Admin Panel</h1>
    <p class="text-center text-gray-500 text-sm mb-8">CMS Dashboard</p>
    <?php if ($error): ?>
    <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg mb-4 text-sm"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-4">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Username</label>
            <input type="text" name="username" required autocomplete="username"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-800"
                placeholder="admin">
        </div>
        <div class="mb-6">
            <label class="block text-sm font-semibold text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required autocomplete="current-password"
                class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-gray-800"
                placeholder="••••••••">
        </div>
        <button type="submit" class="w-full bg-gray-900 text-white font-bold py-3 rounded-lg hover:bg-gray-700 transition">
            Masuk
        </button>
    </form>
</div>
</body>
</html>
