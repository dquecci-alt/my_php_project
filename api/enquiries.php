<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

// Initialize table if it doesn't exist
$pdo->exec("CREATE TABLE IF NOT EXISTS enquiries (
    id VARCHAR(20) PRIMARY KEY,
    name VARCHAR(255),
    email VARCHAR(255),
    message TEXT,
    date DATE,
    status VARCHAR(50)
)");

if ($method === 'POST') {
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'submit';

    if ($action === 'submit') {
        $id = generateId('ENQ');
        $pdo->prepare("INSERT INTO enquiries (id, name, email, message, date, status) VALUES (?, ?, ?, ?, CURDATE(), 'Unread')")
            ->execute([$id, $body['name'] ?? '', $body['email'] ?? '', $body['message'] ?? '']);
        
        logActivity("New enquiry from: " . ($body['name'] ?? ''));
        jsonSuccess(['id' => $id]);
    }

    if ($action === 'updateStatus') {
        requireAuth();
        $pdo->prepare("UPDATE enquiries SET status=? WHERE id=?")->execute([$body['status'], $body['id']]);
        jsonSuccess();
    }

    if ($action === 'delete') {
        requireAuth();
        $pdo->prepare("DELETE FROM enquiries WHERE id=?")->execute([$body['id']]);
        jsonSuccess();
    }
}

if ($method === 'GET') {
    requireAuth();
    $rows = $pdo->query("SELECT * FROM enquiries ORDER BY id DESC")->fetchAll();
    jsonSuccess(['data' => $rows]);
}

jsonError('Method not allowed', 405);
