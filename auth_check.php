<!-- includes/auth_check.php -->
<?php
require_once __DIR__ . '/../config/session.php';
redirectIfNotLoggedIn();

$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['user_name'];
$user_email = $_SESSION['user_email'];
?>