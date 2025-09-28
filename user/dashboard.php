<?php
require_once __DIR__ . '/../includes/db.php';
session_start();
if(!isset($_SESSION['user_id'])) header('Location: /tour-companion/login.php');
// simple wrapper: include existing dashboard.html content
include __DIR__ . '/dashboard.html';
?>