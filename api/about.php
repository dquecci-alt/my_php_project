<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM about_content")->fetchAll();
    $out  = [];
    foreach ($rows as $r) $out[$r['key_name']] = ['title'=>$r['title'],'content'=>$r['content']];
    jsonSuccess(['data' => $out]);
}

if ($method === 'POST') {
    requireAuth();
    $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $key  = $body['key'] ?? '';
    $pdo->prepare("INSERT INTO about_content (key_name,title,content) VALUES (?,?,?)
                   ON DUPLICATE KEY UPDATE title=VALUES(title), content=VALUES(content)")
        ->execute([$key, $body['title'] ?? '', $body['content'] ?? '']);
    logActivity("About content updated: $key");
    jsonSuccess();
}

jsonError('Method not allowed', 405);
