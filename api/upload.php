<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
requireAuth();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') { jsonError('POST only', 405); }

$folderType = $_POST['folderType'] ?? 'images';   // images | documents | staff_cv
$allowedFolders = ['images', 'documents', 'staff_cv'];
if (!in_array($folderType, $allowedFolders)) $folderType = 'images';

$uploadDir = __DIR__ . '/../uploads/' . $folderType . '/';
if (!is_dir($uploadDir)) @mkdir($uploadDir, 0755, true);

// Handle base64 upload (sent as JSON body from dashboard)
$rawBody = file_get_contents('php://input');
if ($rawBody) {
    $body = json_decode($rawBody, true);
    if (!empty($body['base64Data']) && !empty($body['filename'])) {
        $bytes    = base64_decode($body['base64Data']);
        $filename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $body['filename']);
        $filename = time() . '_' . $filename;
        $path     = $uploadDir . $filename;
        if (file_put_contents($path, $bytes) === false) { jsonError('Write failed'); }
        $url = 'uploads/' . $folderType . '/' . $filename;
        jsonSuccess(['url' => $url]);
    }
}

// Handle multipart form-data upload
if (!empty($_FILES['file'])) {
    $file     = $_FILES['file'];
    $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed  = ['jpg','jpeg','png','gif','webp','pdf','mp3','mp4','doc','docx'];
    if (!in_array($ext, $allowed)) { jsonError('File type not allowed'); }
    $filename = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
    $dest     = $uploadDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) { jsonError('Upload failed'); }
    $url = 'uploads/' . $folderType . '/' . $filename;
    jsonSuccess(['url' => $url]);
}

jsonError('No file provided');
