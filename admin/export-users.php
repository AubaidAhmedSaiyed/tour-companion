<?php
require_once __DIR__ . '/../includes/db.php';
// Basic admin check
session_start();
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') { header('HTTP/1.1 403 Forbidden'); echo 'Forbidden'; exit; }

$res = $conn->query('SELECT id, fullName, email, phone, role, status, created_at FROM users');
$rows = [];
if ($res) while ($r = $res->fetch_assoc()) $rows[] = $r;
$filename = 'users_export_'.date('Ymd_His').'.csv';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="'.$filename.'"');
$out = fopen('php://output', 'w');
fputcsv($out, array_keys($rows[0] ?? ['id','fullName','email']));
foreach ($rows as $r) fputcsv($out, $r);
fclose($out);
exit;
?>