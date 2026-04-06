<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapEvent(array $r): array {
    $date  = $r['date'] ?? '';
    $expired = $date && (new DateTime($date) < new DateTime('today'));
    return [
        'id'          => $r['id'],
        'name'        => $r['name'],
        'date'        => $r['date'],
        'endDate'     => $r['end_date'],
        'timeRange'   => $r['time_range'],
        'description' => $r['description'],
        'imageURL'    => $r['image_url'],
        'expired'     => $expired,
    ];
}

if ($method === 'GET') {
    $admin = isset($_GET['admin']);
    if ($admin) requireAuth();
    $rows = $pdo->query("SELECT * FROM events ORDER BY date ASC")->fetchAll();
    jsonSuccess(['data' => array_map('mapEvent', $rows)]);
}

if ($method === 'POST') {
    requireAuth();
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'add';

    if ($action === 'delete') {
        $pdo->prepare("DELETE FROM events WHERE id=?")->execute([$body['id']]);
        logActivity("Event deleted: " . ($body['id'] ?? ''));
        jsonSuccess();
    }
    if ($action === 'update') {
        $pdo->prepare("UPDATE events SET name=?,date=?,end_date=?,time_range=?,description=?,image_url=? WHERE id=?")
            ->execute([$body['name'], $body['date'] ?: null, $body['endDate'] ?: null, $body['timeRange'] ?? '', $body['description'] ?? '', $body['imageURL'] ?? '', $body['id']]);
        logActivity("Event updated: " . ($body['name'] ?? ''));
        jsonSuccess();
    }
    $id = generateId('EVT');
    $pdo->prepare("INSERT INTO events (id,name,date,end_date,time_range,description,image_url) VALUES (?,?,?,?,?,?,?)")
        ->execute([$id, $body['name'], $body['date'] ?: null, $body['endDate'] ?: null, $body['timeRange'] ?? '', $body['description'] ?? '', $body['imageURL'] ?? '']);
    logActivity("Event added: " . ($body['name'] ?? ''));
    jsonSuccess(['id' => $id]);
}

jsonError('Method not allowed', 405);
