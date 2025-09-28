<?php
session_start();
if(!isset($_SESSION['user_name']) && !isset($_COOKIE['user_name'])) header("Location: login.php");
if(!isset($_SESSION['user_name']) && isset($_COOKIE['user_name'])) $_SESSION['user_name'] = $_COOKIE['user_name'];

$usersFile = 'users.json';
$users = json_decode(file_get_contents($usersFile), true);
?>

<h1>Welcome, <?= $_SESSION['user_name'] ?></h1>
<h2>Registered Users</h2>
<table border="1">
<tr><th>Name</th><th>Email</th><th>Phone</th></tr>
<?php foreach($users as $u): ?>
<tr><td><?= $u['fullName'] ?></td><td><?= $u['email'] ?></td><td><?= $u['phone'] ?></td></tr>
<?php endforeach; ?>
</table>
<a href="logout.php">Logout</a>
