<?php
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, X-Upload-Token');
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// Simple token auth — tidak perlu session
define('UPLOAD_TOKEN', 'bl_upload_2024');
$token = $_SERVER['HTTP_X_UPLOAD_TOKEN'] ?? $_POST['_token'] ?? '';
if ($token !== UPLOAD_TOKEN) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$uploadDir = __DIR__ . '/../uploads/';
$subFolder = preg_replace('/[^a-zA-Z0-9_-]/', '', $_POST['folder'] ?? 'general');
$targetDir = $uploadDir . $subFolder . '/';

if (!is_dir($targetDir)) {
    mkdir($targetDir, 0755, true);
}

if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
    $errCode = $_FILES['file']['error'] ?? -1;
    echo json_encode(['error' => 'Upload gagal, kode error: ' . $errCode]);
    exit;
}

$file     = $_FILES['file'];
$maxSize  = 5 * 1024 * 1024; // 5MB

if ($file['size'] > $maxSize) {
    echo json_encode(['error' => 'File terlalu besar. Maksimal 5MB.']);
    exit;
}

// Validasi MIME type
$finfo    = finfo_open(FILEINFO_MIME_TYPE);
$mimeType = finfo_file($finfo, $file['tmp_name']);
finfo_close($finfo);

$allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'image/gif' => 'gif'];
if (!isset($allowed[$mimeType])) {
    echo json_encode(['error' => 'Tipe tidak diizinkan: ' . $mimeType]);
    exit;
}

$ext      = $allowed[$mimeType];
$filename = uniqid('img_', true) . '.' . $ext;
$destPath = $targetDir . $filename;

if (!move_uploaded_file($file['tmp_name'], $destPath)) {
    echo json_encode(['error' => 'Gagal menyimpan file ke ' . $destPath]);
    exit;
}

$scriptName = $_SERVER['SCRIPT_NAME'] ?? '';
$subfolderPath = '';
if (strpos($scriptName, '/backend/') !== false) {
    $subfolderPath = substr($scriptName, 0, strpos($scriptName, '/backend/'));
}
$fileUrl = $subfolderPath . '/backend/uploads/' . $subFolder . '/' . $filename;

echo json_encode(['success' => true, 'url' => $fileUrl, 'filename' => $filename]);
