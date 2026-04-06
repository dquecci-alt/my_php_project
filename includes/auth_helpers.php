<?php
require_once __DIR__ . '/db.php';

function validateToken(string $token): bool {
    if (!$token) return false;
    $pdo = getDB();
    $stmt = $pdo->prepare("SELECT id FROM admin_sessions WHERE token = ? AND expires_at > NOW()");
    $stmt->execute([$token]);
    return (bool) $stmt->fetch();
}

function requireAuth(): void {
    $token = $_SERVER['HTTP_X_TOKEN'] ?? ($_GET['token'] ?? ($_POST['token'] ?? ''));
    if (!validateToken($token)) {
        http_response_code(401);
        echo json_encode(['success' => false, 'error' => 'Unauthorized']);
        exit;
    }
}

function getTokenFromRequest(): string {
    return $_SERVER['HTTP_X_TOKEN'] ?? ($_GET['token'] ?? ($_POST['token'] ?? ''));
}
