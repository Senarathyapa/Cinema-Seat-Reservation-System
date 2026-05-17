<?php
session_start();

// Unset all session variables
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to login page (for admin) or home page (for users)
header("Location: ../admin/login.php");
exit();
