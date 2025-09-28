<?php
require_once __DIR__ . '/includes/db.php';
session_start();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $plan = trim($_POST['plan'] ?? '');
    $user_id = $_SESSION['user_id'] ?? null;

    if ($user_id) {
        $stmt = $conn->prepare('INSERT INTO subscriptions (user_id, plan, start_date) VALUES (?, ?, CURDATE())');
        $stmt->bind_param('is', $user_id, $plan);
        $stmt->execute();
        $stmt->close();
    } else {
        // try to associate by email if user exists
        $stmt = $conn->prepare('SELECT id FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();
        if ($res && $res->num_rows) {
            $u = $res->fetch_assoc();
            $uid = (int)$u['id'];
            $stmt->close();
            $stmt2 = $conn->prepare('INSERT INTO subscriptions (user_id, plan, start_date) VALUES (?, ?, CURDATE())');
            $stmt2->bind_param('is', $uid, $plan);
            $stmt2->execute();
            $stmt2->close();
        } else {
            // create a guest user record to associate subscription
            $pw = password_hash(bin2hex(random_bytes(6)), PASSWORD_DEFAULT);
            $stmt->close();
            $stmt3 = $conn->prepare('INSERT INTO users (fullName, email, phone, password) VALUES (?, ?, ?, ?)');
            $stmt3->bind_param('ssss', $fullName, $email, $phone, $pw);
            $stmt3->execute();
            $newId = $stmt3->insert_id;
            $stmt3->close();
            $stmt4 = $conn->prepare('INSERT INTO subscriptions (user_id, plan, start_date) VALUES (?, ?, CURDATE())');
            $stmt4->bind_param('is', $newId, $plan);
            $stmt4->execute();
            $stmt4->close();
        }
    }
    header('Location: subscription.html?subscribed=1');
    exit();
}
include 'subscription.html';
<?php
require_once __DIR__ . '/includes/db.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST'){
    $user_id = intval($_POST['user_id'] ?? 0);
    $plan = trim($_POST['plan'] ?? '');
    $start = $_POST['start_date'] ?? null;
    $stmt = $conn->prepare('INSERT INTO subscriptions (user_id, plan, start_date) VALUES (?, ?, ?)');
    $stmt->bind_param('iss', $user_id, $plan, $start);
    if ($stmt->execute()) { header('Location: user/dashboard.php'); exit; }
}
?>
