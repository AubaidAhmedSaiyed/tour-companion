<?php
// Run this once to create an admin user (adjust credentials as needed)
require_once __DIR__ . '/../includes/db.php';

$email = 'admin@example.com';
$exists = $conn->prepare('SELECT id FROM users WHERE email = ?');
$exists->bind_param('s', $email); $exists->execute(); $r = $exists->get_result();
if ($r && $r->num_rows) { echo "Admin already exists\n"; exit; }
$hash = password_hash('AdminPass123', PASSWORD_DEFAULT);
$stmt = $conn->prepare('INSERT INTO users (fullName, email, phone, password, role) VALUES (?, ?, ?, ?, ?)');
$name = 'Site Admin'; $phone = ''; $role='admin';
$stmt->bind_param('sssss', $name, $email, $phone, $hash, $role);
if ($stmt->execute()) echo "Created admin: $email (password: AdminPass123)\n"; else echo "Failed: ".$stmt->error;
?>