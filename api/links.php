<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM links ORDER BY id ASC")->fetchAll();
    $data = array_map(fn($r) => ['id'=>$r['id'],'name'=>$r['name'],'url'=>$r['url'],'icon'=>$r['icon']], $rows);
    jsonSuccess(['data' => $data]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'add';
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM links WHERE id=?")->execute([$body['id']]);
        jsonSuccess();
    }
    $id = generateId('LNK');
    $pdo->prepare("INSERT INTO links (id,name,url,icon) VALUES (?,?,?,?)")
        ->execute([$id, $body['name'] ?? '', $body['url'] ?? '', $body['icon'] ?? '🔗']);
    logActivity("Link added: " . ($body['name'] ?? ''));
    jsonSuccess(['id' => $id]);
}

jsonError('Method not allowed', 405);
