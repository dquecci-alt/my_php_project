<?php
require_once __DIR__ . '/../includes/functions.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

header('Content-Type: application/json');
requireAuth();

$pdo = getDB();
$cnt = fn($table) => (int)$pdo->query("SELECT COUNT(*) FROM `$table`")->fetchColumn();

$pendingAdm   = (int)$pdo->query("SELECT COUNT(*) FROM admissions WHERE status='Pending' OR status=''")->fetchColumn();
$pendingStaff = (int)$pdo->query("SELECT COUNT(*) FROM staff_applications WHERE status='Pending' OR status=''")->fetchColumn();

jsonSuccess([
    'news'       => $cnt('news'),
    'events'     => $cnt('events'),
    'admissions' => $cnt('admissions'),
    'links'      => $cnt('links'),
    'gallery'    => $cnt('gallery'),
    'videos'     => $cnt('videos'),
    'adverts'    => $cnt('adverts'),
    'team'       => $cnt('team'),
    'staffApps'  => $cnt('staff_applications'),
    'documents'  => $cnt('documents'),
    'visits'     => (int)getSetting('VisitCount', '0'),
    'pendingAdmissions' => $pendingAdm,
    'pendingStaff'      => $pendingStaff,
    'totalPending'      => $pendingAdm + $pendingStaff,
]);
