<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
requireAuth();

$pdo   = getDB();
$limit = (int)($_GET['limit'] ?? 100);

$stmt = $pdo->prepare("SELECT action, DATE_FORMAT(created_at, '%Y-%m-%d %H:%i') AS time FROM activity_log ORDER BY id DESC LIMIT ?");
$stmt->execute([$limit]);
$rows = $stmt->fetchAll();

jsonSuccess(['data' => $rows]);
