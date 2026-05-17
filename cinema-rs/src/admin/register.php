<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Registration</title>
    <link rel="stylesheet" href="../../public/css/register.css">
</head>
<body>
    <div class="auth-container">
        <div class="auth-card">
            <h2>Admin Registration</h2>

            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo '<p class="error-msg">'.$_SESSION['error'].'</p>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<p class="success-msg">'.$_SESSION['success'].'</p>';
                unset($_SESSION['success']);
            }
            ?>

            <form action="../configs/register.php" method="POST">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" required placeholder="admin@demo.com">

                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>

                <label for="confirm_password">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" required>

                <button type="submit" class="btn">Register</button>
            </form>

            <p class="switch-link">Already have an account? <a href="login.php">Login here</a></p>
        </div>
    </div>
</body>
</html>
