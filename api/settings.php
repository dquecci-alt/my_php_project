<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];

// ── GET SETTINGS (public) ────────────────────────────────────
if ($method === 'GET') {
    jsonSuccess(['data' => getAllSettings()]);
}

// ── SAVE SETTINGS (auth required) ───────────────────────────
if ($method === 'POST') {
    requireAuth();
    $body = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $pdo  = getDB();
    foreach ($body as $key => $value) {
        if ($key === 'token') continue;
        $pdo->prepare("INSERT INTO settings (setting_key, setting_value) VALUES (?,?)
                       ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)")
            ->execute([$key, $value]);
    }
    logActivity('Settings updated');
    jsonSuccess();
}

jsonError('Method not allowed', 405);
