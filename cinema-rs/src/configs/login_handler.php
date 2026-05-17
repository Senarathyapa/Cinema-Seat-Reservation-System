<?php
session_start();
require_once "db.php";


if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and password are required.";
        header("Location: ../admin/login.php");
        exit();
    }

    // Use prepared statement
    $stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows !== 1) {
        $_SESSION['error'] = "Invalid credentials.";
        header("Location: ../admin/login.php");
        exit();
    }

    $admin = $result->fetch_assoc();

    // Validate password
    if (password_verify($password, $admin['password'])) {

        // Authentication success
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_email'] = $admin['username'];
        $_SESSION['admin_id'] = $admin['id'];

        header("Location: ../admin/dashboard.php");
        exit();

    } else {
        $_SESSION['error'] = "Incorrect password.";
        header("Location: ../admin/login.php");
        exit();
    }
}
?>
