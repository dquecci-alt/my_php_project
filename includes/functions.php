<?php
require_once __DIR__ . '/db.php';

function jsonOut(array $data): void {
    header('Content-Type: application/json');
    echo json_encode($data);
    exit;
}

function jsonSuccess($data = null): void {
    $out = ['success' => true];
    if ($data !== null) $out = array_merge($out, is_array($data) ? $data : ['data' => $data]);
    jsonOut($out);
}

function jsonError(string $msg, int $code = 400): void {
    http_response_code($code);
    jsonOut(['success' => false, 'error' => $msg]);
}

function generateId(string $prefix): string {
    return $prefix . '_' . round(microtime(true) * 1000);
}

function logActivity(string $action): void {
    try {
        $pdo = getDB();
        $pdo->prepare("INSERT INTO activity_log (action) VALUES (?)")->execute([$action]);
        // Keep only the last 500 rows
        $pdo->exec("DELETE FROM activity_log WHERE id NOT IN (SELECT id FROM (SELECT id FROM activity_log ORDER BY id DESC LIMIT 500) t)");
    } catch (Exception $e) { /* silent */ }
}

function getSetting(string $key, string $default = ''): string {
    try {
        $pdo = getDB();
        $stmt = $pdo->prepare("SELECT setting_value FROM settings WHERE setting_key = ?");
        $stmt->execute([$key]);
        $row = $stmt->fetch();
        return $row ? (string)$row['setting_value'] : $default;
    } catch (Exception $e) { return $default; }
}

function getAllSettings(): array {
    try {
        $pdo = getDB();
        $rows = $pdo->query("SELECT setting_key, setting_value FROM settings")->fetchAll();
        $out = [];
        foreach ($rows as $r) $out[$r['setting_key']] = $r['setting_value'];
        return $out;
    } catch (Exception $e) { return []; }
}

function incrementVisitCount(): int {
    try {
        $pdo = getDB();
        $pdo->exec("INSERT INTO settings (setting_key, setting_value) VALUES ('VisitCount','1')
                    ON DUPLICATE KEY UPDATE setting_value = CAST(setting_value AS UNSIGNED) + 1");
        return (int) getSetting('VisitCount', '0');
    } catch (Exception $e) { return 0; }
}

// Allow all origins for local dev (CORS)
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Headers: Content-Type, X-Token');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') { http_response_code(204); exit; }
