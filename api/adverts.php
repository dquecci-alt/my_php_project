<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapAdvert(array $r): array {
    return ['id'=>$r['id'],'title'=>$r['title'],'imageURL'=>$r['image_url'],'linkURL'=>$r['link_url'],'active'=>(bool)$r['active']];
}

if ($method === 'GET') {
    $admin = isset($_GET['admin']);
    if ($admin) requireAuth();
    $sql  = $admin ? "SELECT * FROM adverts ORDER BY id DESC" : "SELECT * FROM adverts WHERE active=1 ORDER BY id DESC";
    $rows = $pdo->query($sql)->fetchAll();
    jsonSuccess(['data' => array_map('mapAdvert', $rows)]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'add';

    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM adverts WHERE id=?")->execute([$body['id']]);
        jsonSuccess();
    }
    if ($action === 'toggle') {
        $pdo->prepare("UPDATE adverts SET active=? WHERE id=?")->execute([(int)$body['active'], $body['id']]);
        jsonSuccess();
    }
    $id = generateId('ADV');
    $pdo->prepare("INSERT INTO adverts (id,title,image_url,link_url,active) VALUES (?,?,?,?,1)")
        ->execute([$id, $body['title'] ?? '', $body['imageURL'] ?? '', $body['linkURL'] ?? '']);
    logActivity("Advert added: " . ($body['title'] ?? ''));
    jsonSuccess(['id' => $id]);
}

jsonError('Method not allowed', 405);
