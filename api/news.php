<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapNews(array $r): array {
    return [
        'id'       => $r['id'],
        'title'    => $r['title'],
        'content'  => $r['content'],
        'imageURL' => $r['image_url'],
        'date'     => $r['date'],
        'published'=> (bool)$r['published'],
        'time'     => $r['time_str'],
    ];
}

// GET — public list or admin all
if ($method === 'GET') {
    $admin = isset($_GET['admin']);
    if ($admin) { requireAuth(); }
    $sql   = $admin
        ? "SELECT * FROM news ORDER BY date DESC, id DESC"
        : "SELECT * FROM news WHERE published=1 ORDER BY date DESC, id DESC";
    $rows = $pdo->query($sql)->fetchAll();
    $data = array_map('mapNews', $rows);
    jsonSuccess(['data' => $data]);
}

// POST — create / update / delete
if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'add';

    if ($action === 'delete') {
        $id = $body['id'] ?? '';
        $pdo->prepare("DELETE FROM news WHERE id = ?")->execute([$id]);
        logActivity("News deleted: $id");
        jsonSuccess();
    }

    if ($action === 'update') {
        $id = $body['id'] ?? '';
        $pdo->prepare("UPDATE news SET title=?, content=?, image_url=? WHERE id=?")
            ->execute([$body['title'], $body['content'], $body['imageURL'] ?? '', $id]);
        logActivity("News updated: " . ($body['title'] ?? ''));
        jsonSuccess();
    }

    // add
    $id = generateId('NEWS');
    $pdo->prepare("INSERT INTO news (id, title, content, image_url, date, published) VALUES (?,?,?,?,CURDATE(),1)")
        ->execute([$id, $body['title'], $body['content'], $body['imageURL'] ?? '']);
    logActivity("News added: " . ($body['title'] ?? ''));
    jsonSuccess(['id' => $id]);
}

jsonError('Method not allowed', 405);
