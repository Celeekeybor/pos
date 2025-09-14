<?php
// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../public/login.php");
    exit();
}

// Initialize session variables if they don't exist
$_SESSION['first_name'] = $_SESSION['first_name'] ?? 'User';
$_SESSION['last_name'] = $_SESSION['last_name'] ?? '';
$_SESSION['role'] = $_SESSION['role'] ?? 'user';
$_SESSION['email'] = $_SESSION['email'] ?? '';

// Get user role from session
$user_role = $_SESSION['role'];
?>