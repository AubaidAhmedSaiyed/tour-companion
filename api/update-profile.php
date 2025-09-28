<?php
require_once '../includes/db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];
$name = $_POST['name'] ?? '';
$phone = $_POST['phone'] ?? '';
$password = $_POST['password'] ?? '';

if (empty($name) || empty($phone)) {
    http_response_code(400);
    echo json_encode(['error' => 'Name and phone are required']);
    exit;
}

if (!empty($password)) {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare('UPDATE users SET fullName = ?, phone = ?, password = ? WHERE id = ?');
    $stmt->bind_param('sssi', $name, $phone, $passwordHash, $userId);
} else {
    $stmt = $conn->prepare('UPDATE users SET fullName = ?, phone = ? WHERE id = ?');
    $stmt->bind_param('ssi', $name, $phone, $userId);
}

if ($stmt->execute()) {
    echo json_encode(['success' => true]);
} else {
    http_response_code(500);
    echo json_encode(['error' => 'Failed to update profile']);
}
