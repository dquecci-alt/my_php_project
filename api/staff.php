<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
$method = $_SERVER['REQUEST_METHOD'];
$pdo    = getDB();

function mapStaff(array $r): array {
    return [
        'id'             => $r['id'],
        'fullName'       => $r['full_name'],
        'email'          => $r['email'],
        'phone'          => $r['phone'],
        'position'       => $r['position'],
        'qualifications' => $r['qualifications'],
        'experience'     => $r['experience'],
        'cvURL'          => $r['cv_url'],
        'coverURL'       => $r['cover_url'],
        'date'           => $r['date'],
        'status'         => $r['status'],
        'apptDate'       => $r['appointment_date'],
    ];
}

// Public submit
if ($method === 'POST') {
    $body   = json_decode(file_get_contents('php://input'), true) ?? $_POST;
    $action = $body['action'] ?? 'submit';

    if ($action === 'submit') {
        $id     = generateId('STAFF');
        $cvURL  = '';
        $covURL = '';

        // Handle uploaded CV (base64) - save locally
        if (!empty($body['cvBase64']) && !empty($body['cvFilename'])) {
            $bytes = base64_decode($body['cvBase64']);
            $dir   = __DIR__ . '/../uploads/staff_cv/';
            $fname = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $body['cvFilename']);
            file_put_contents($dir . $fname, $bytes);
            $cvURL = 'uploads/staff_cv/' . $fname;
        }
        if (!empty($body['coverBase64']) && !empty($body['coverFilename'])) {
            $bytes = base64_decode($body['coverBase64']);
            $dir   = __DIR__ . '/../uploads/staff_cv/';
            $fname = time() . '_cover_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $body['coverFilename']);
            file_put_contents($dir . $fname, $bytes);
            $covURL = 'uploads/staff_cv/' . $fname;
        }

        $pdo->prepare("INSERT INTO staff_applications (id,full_name,email,phone,position,qualifications,experience,cv_url,cover_url,date,status)
                       VALUES (?,?,?,?,?,?,?,?,?,CURDATE(),'Pending')")
            ->execute([$id, $body['fullName'] ?? '', $body['email'] ?? '', $body['phone'] ?? '',
                       $body['position'] ?? '', $body['qualifications'] ?? '', $body['experience'] ?? '',
                       $cvURL, $covURL]);
        logActivity("Staff application: " . ($body['fullName'] ?? ''));
        jsonSuccess(['id' => $id]);
    }

    if ($action === 'updateStatus') {
        requireAuth();
        $pdo->prepare("UPDATE staff_applications SET status=?, appointment_date=? WHERE id=?")
            ->execute([$body['status'], $body['apptDate'] ?: null, $body['id']]);
        logActivity("Staff application status: " . ($body['status'] ?? '') . " – " . ($body['id'] ?? ''));
        jsonSuccess();
    }
}

if ($method === 'GET') {
    requireAuth();
    $rows = $pdo->query("SELECT * FROM staff_applications ORDER BY id DESC")->fetchAll();
    jsonSuccess(['data' => array_map('mapStaff', $rows)]);
}

jsonError('Method not allowed', 405);
