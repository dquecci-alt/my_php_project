<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

if ($method === 'GET') {
    $rows = $pdo->query("SELECT * FROM homepage_content")->fetchAll();
    $out  = [];
    foreach ($rows as $r) $out[$r['section']] = ['title'=>$r['title'],'description'=>$r['description'],'imageURL'=>$r['image_url']];
    jsonSuccess(['data' => $out]);
}

if ($method === 'POST') {
    requireAuth();
    $body    = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $section = $body['section'] ?? '';
    $pdo->prepare("INSERT INTO homepage_content (section,title,description,image_url) VALUES (?,?,?,?)
                   ON DUPLICATE KEY UPDATE title=VALUES(title), description=VALUES(description), image_url=VALUES(image_url)")
        ->execute([$section, $body['title'] ?? '', $body['description'] ?? '', $body['imageURL'] ?? '']);
    logActivity("Homepage section updated: $section");
    jsonSuccess();
}

jsonError('Method not allowed', 405);
