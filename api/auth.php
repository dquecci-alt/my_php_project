<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/db.php';

header('Content-Type: application/json');
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// ── LOGIN ───────────────────────────────────────────────────
if ($action === 'login') {
    $password = trim($_POST['password'] ?? '');
    if (!$password) { jsonError('Password required'); }
    $stored = getSetting('AdminPassword', 'admin123');
    if ($password !== $stored) { jsonError('Invalid password', 401); }
    $token = bin2hex(random_bytes(32));
    $pdo = getDB();
    $pdo->prepare("INSERT INTO admin_sessions (token) VALUES (?)")->execute([$token]);
    jsonSuccess(['token' => $token]);
}

// ── LOGOUT ──────────────────────────────────────────────────
if ($action === 'logout') {
    $token = $_POST['token'] ?? $_GET['token'] ?? '';
    if ($token) {
        getDB()->prepare("DELETE FROM admin_sessions WHERE token = ?")->execute([$token]);
    }
    jsonSuccess();
}

// ── CHECK ────────────────────────────────────────────────────
if ($action === 'check') {
    require_once __DIR__ . '/../includes/auth_helpers.php';
    $token = getTokenFromRequest();
    jsonOut(['valid' => validateToken($token)]);
}

jsonError('Unknown action');
