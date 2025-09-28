<?php
require_once __DIR__ . '/includes/db.php'; 

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST['fullName'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';

    // Validation
    $errors = [];
    if (empty($name)) $errors[] = "Name is required";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = "Invalid email";
    if (strlen($password) < 6) $errors[] = "Password must be at least 6 characters";
    if ($password !== $confirm) $errors[] = "Passwords do not match";

    // Check email uniqueness
    $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) $errors[] = "Email already registered";
    $stmt->close();

    if (!empty($errors)) {
        echo "<script>alert('".implode(', ', $errors)."'); window.history.back();</script>";
        exit;
    }

    // Insert into DB
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (name, email, password_hash) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $email, $hashedPassword);

    if ($stmt->execute()) {
        echo "<script>alert('Registration successful!'); window.location='login.html';</script>";
    } else {
        echo "<script>alert('DB Error: ".$stmt->error."'); window.history.back();</script>";
    }

    $stmt->close();
    $conn->close();
}
?>
