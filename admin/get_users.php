<?php
header('Content-Type: application/json');
require_once __DIR__ . '/../includes/db.php';

$sql = "SELECT id, fullName, email, phone, tier, status, created_at, last_login FROM users ORDER BY created_at DESC";
$res = $conn->query($sql);
$out = [];
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $out[] = $row;
    }
}
echo json_encode($out);
?>
