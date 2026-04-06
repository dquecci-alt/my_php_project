<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapDoc(array $r): array {
    return ['id'=>$r['id'],'docType'=>$r['doc_type'],'title'=>$r['title'],'fileURL'=>$r['file_url'],'date'=>$r['date']];
}

if ($method === 'GET') {
    $admin = isset($_GET['admin']);
    if ($admin) requireAuth();
    $rows = $pdo->query("SELECT * FROM documents ORDER BY id DESC")->fetchAll();
    jsonSuccess(['data' => array_map('mapDoc', $rows)]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'save';

    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM documents WHERE id=?")->execute([$body['id']]);
        jsonSuccess();
    }

    // Upsert by docType
    $existing = $pdo->prepare("SELECT id FROM documents WHERE doc_type=?");
    $existing->execute([$body['docType'] ?? '']);
    $row = $existing->fetch();
    if ($row) {
        $pdo->prepare("UPDATE documents SET title=?,file_url=? WHERE id=?")
            ->execute([$body['title'] ?? '', $body['fileURL'] ?? '', $row['id']]);
    } else {
        $id = generateId('DOC');
        $pdo->prepare("INSERT INTO documents (id,doc_type,title,file_url,date) VALUES (?,?,?,?,CURDATE())")
            ->execute([$id, $body['docType'] ?? '', $body['title'] ?? '', $body['fileURL'] ?? '']);
    }
    logActivity("Document saved: " . ($body['title'] ?? ''));
    jsonSuccess();
}

jsonError('Method not allowed', 405);
