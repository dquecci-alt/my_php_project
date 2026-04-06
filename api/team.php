<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapMember(array $r): array {
    return ['id'=>$r['id'],'name'=>$r['name'],'position'=>$r['position'],'photoURL'=>$r['photo_url'],'order'=>$r['sort_order']];
}

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM team ORDER BY sort_order ASC, id ASC")->fetchAll();
    jsonSuccess(['data' => array_map('mapMember', $rows)]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'add';
    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM team WHERE id=?")->execute([$body['id']]);
        logActivity("Team member deleted");
        jsonSuccess();
    }
    $id = generateId('TM');
    $pdo->prepare("INSERT INTO team (id,name,position,photo_url,sort_order) VALUES (?,?,?,?,?)")
        ->execute([$id, $body['name'] ?? '', $body['position'] ?? '', $body['photoURL'] ?? '', $body['order'] ?? 99]);
    logActivity("Team member added: " . ($body['name'] ?? ''));
    jsonSuccess(['id' => $id]);
}

jsonError('Method not allowed', 405);
