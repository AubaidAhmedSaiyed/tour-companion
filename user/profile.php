<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
$message = '';
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php'); exit();
}
$user_id = (int)$_SESSION['user_id'];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $tier = trim($_POST['tier'] ?? '');
    // simple update
    $stmt = $conn->prepare('UPDATE users SET fullName = ?, phone = ? WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('ssi', $fullName, $phone, $user_id);
        if ($stmt->execute()) {
            $message = 'Profile updated';
            $_SESSION['user_name'] = $fullName;
        } else {
            $message = 'Update failed: ' . $stmt->error;
        }
        $stmt->close();
    }
}
// load profile UI
include __DIR__ . '/profile.html';
if ($message) echo "<script>alert(" . json_encode($message) . ");</script>";




?>