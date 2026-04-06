<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapAdm(array $r): array {
    return [
        'id'              => $r['id'],
        'studentName'     => $r['student_name'],
        'class_'          => $r['class'],
        'parentName'      => $r['parent_name'],
        'phone'           => $r['phone'],
        'email'           => $r['email'],
        'dob'             => $r['dob'],
        'nationality'     => $r['nationality'],
        'lastSchool'      => $r['last_school'],
        'howHeard'        => $r['how_heard'],
        'date'            => $r['date'],
        'status'          => $r['status'],
        'apptDate'        => $r['appointment_date'],
    ];
}

// Public submit
if ($method === 'POST') {
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'submit';

    if ($action === 'submit') {
        $id = generateId('ADM');
        $extra = isset($body['extra']) ? (is_string($body['extra']) ? $body['extra'] : json_encode($body['extra'])) : '';
        $pdo->prepare("INSERT INTO admissions (id,student_name,class,parent_name,phone,email,dob,nationality,last_school,how_heard,date,status)
                       VALUES (?,?,?,?,?,?,?,?,?,?,CURDATE(),'Pending')")
            ->execute([$id, $body['studentName'] ?? '', $body['class_'] ?? '', $body['parentName'] ?? '',
                       $body['phone'] ?? '', $body['email'] ?? '', $body['dob'] ?: null,
                       $body['nationality'] ?? '', $body['lastSchool'] ?? '',
                       ($body['howHeard'] ?? '') . ($extra ? "\n\n[Extra]\n$extra" : '')]);
        logActivity("New admission: " . ($body['studentName'] ?? ''));
        jsonSuccess(['id' => $id]);
    }

    // Update status (admin)
    if ($action === 'updateStatus') {
        requireAuth();
        $pdo->prepare("UPDATE admissions SET status=?, appointment_date=? WHERE id=?")
            ->execute([$body['status'], $body['apptDate'] ?: null, $body['id']]);
        logActivity("Admission status updated: " . ($body['status'] ?? '') . " for " . ($body['id'] ?? ''));
        jsonSuccess();
    }
}

if ($method === 'GET') {
    requireAuth();
    $rows = $pdo->query("SELECT * FROM admissions ORDER BY id DESC")->fetchAll();
    jsonSuccess(['data' => array_map('mapAdm', $rows)]);
}

jsonError('Method not allowed', 405);
