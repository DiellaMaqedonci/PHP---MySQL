<?php
session_start();

//Already logged in users don't need the login page
if (!empty($_SESSION['username'])) {
	header('Location: dashboard.php');
	exit;
}

//Show (once) the error message set by loginLogic.php
$error = $_SESSION['login_error'] ?? null;
unset($_SESSION['login_error']);
?>