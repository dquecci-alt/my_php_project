<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM gallery ORDER BY id DESC")->fetchAll();
    $data = array_map(fn($r) => ['id'=>$r['id'],'title'=>$r['title'],'imageURL'=>$r['image_url'],'date'=>$r['date']], $rows);
    jsonSuccess(['data' => $data]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'add';
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM gallery WHERE id=?")->execute([$body['id']]);
        logActivity("Gallery photo deleted");
        jsonSuccess();
    }
    $id = generateId('GAL');
    $pdo->prepare("INSERT INTO gallery (id,title,image_url,date) VALUES (?,?,?,CURDATE())")
        ->execute([$id, $body['title'] ?? '', $body['imageURL'] ?? '']);
    logActivity("Gallery photo added");
    jsonSuccess(['id' => $id]);
}

jsonError('Method not allowed', 405);
