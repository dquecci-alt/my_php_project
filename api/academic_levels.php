<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapLevel(array $r): array {
    return ['id'=>$r['id'],'name'=>$r['name'],'description'=>$r['description'],'imageURL'=>$r['image_url'],'order'=>$r['sort_order']];
}

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM academic_levels ORDER BY sort_order ASC")->fetchAll();
    jsonSuccess(['data' => array_map('mapLevel', $rows)]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'save';

    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM academic_levels WHERE id=?")->execute([$body['id']]);
        logActivity("Academic level deleted");
        jsonSuccess();
    }

    if (!empty($body['id'])) {
        // Update
        $pdo->prepare("UPDATE academic_levels SET name=?,description=?,image_url=?,sort_order=? WHERE id=?")
            ->execute([$body['name'], $body['description'] ?? '', $body['imageURL'] ?? '', $body['order'] ?? 99, $body['id']]);
        logActivity("Academic level updated: " . ($body['name'] ?? ''));
        jsonSuccess();
    } else {
        $id = generateId('ACD');
        $pdo->prepare("INSERT INTO academic_levels (id,name,description,image_url,sort_order) VALUES (?,?,?,?,?)")
            ->execute([$id, $body['name'], $body['description'] ?? '', $body['imageURL'] ?? '', $body['order'] ?? 99]);
        logActivity("Academic level added: " . ($body['name'] ?? ''));
        jsonSuccess(['id' => $id]);
    }
}

jsonError('Method not allowed', 405);
