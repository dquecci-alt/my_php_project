<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM slides ORDER BY id ASC")->fetchAll();
    $data = array_map(fn($r) => ['id'=>$r['id'],'title'=>$r['title'],'subtitle'=>$r['subtitle'],'imageURL'=>$r['image_url']], $rows);
    jsonSuccess(['data' => $data]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'add';
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM slides WHERE id=?")->execute([$body['id']]);
        logActivity("Slide deleted");
        jsonSuccess();
    }
    $id = generateId('SLD');
    $pdo->prepare("INSERT INTO slides (id,title,subtitle,image_url) VALUES (?,?,?,?)")
        ->execute([$id, $body['title'] ?? '', $body['subtitle'] ?? '', $body['imageURL'] ?? '']);
    logActivity("Slide added: " . ($body['title'] ?? ''));
    jsonSuccess(['id' => $id]);
}

jsonError('Method not allowed', 405);
