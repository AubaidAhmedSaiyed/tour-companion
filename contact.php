<?php
require_once __DIR__ . '/includes/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;

    $stmt = $conn->prepare('INSERT INTO contacts (user_id, name, email, message) VALUES (?, ?, ?, ?)');
    if ($stmt) {
        if ($user_id === null) $stmt->bind_param('isss', $null = null, $name, $email, $message);
        else $stmt->bind_param('isss', $user_id, $name, $email, $message);
        $stmt->execute();
        $stmt->close();
    }
    header('Location: contact.html?sent=1');
    exit();
}
// If GET just show the contact page UI
include 'contact.html';
<?php
require_once __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $user_id = isset($_POST['user_id'])?intval($_POST['user_id']):null;
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');
    $stmt = $conn->prepare('INSERT INTO contacts (user_id, name, email, message) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('isss', $user_id, $name, $email, $message);
    if ($stmt->execute()) header('Location: index.php');
}
?>
