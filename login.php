<?php
require_once __DIR__ . '/includes/db.php';
session_start();

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email && $password) {
        // Prepare statement to get user by email
        $stmt = $conn->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res && $res->num_rows) {
            $user = $res->fetch_assoc();

            // Verify password
            if (password_verify($password, $user['password_hash'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['role'] = $user['role'];

                // Update last login
                $stmt = $conn->prepare('UPDATE users SET last_login = NOW() WHERE id = ?');
                $stmt->bind_param('i', $user['id']);
                $stmt->execute();

                // Redirect based on role or specific email
                if ($user['email'] === 'admin@example.com' || $user['role'] === 'admin') {
                    header('Location: admin/admin-dashboard.php');
                } else {
                    header('Location: user/dashboard.php');
                }
                exit();
            }
        }
    }
    $error = 'Invalid credentials';
}
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>.error{color:#c00; margin-top:10px;}</style>
</head>
<body>
    <?php include 'login.html'; ?>
    <?php if ($error) echo '<div class="error">'.htmlspecialchars($error).'</div>'; ?>
</body>
</html>
