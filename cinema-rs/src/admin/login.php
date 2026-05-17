<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login – LiteCinema</title>
    <link rel="stylesheet" href="../../public/css/login.css">
    <link rel="stylesheet" href="../../public/css/home-styles.css">
</head>

<body>
<header class="header">
    <div class="container">
        <div class="logo">LiteCinema</div>

        <nav class="nav">
            <ul>
                <li><a href="../../index.php">Home</a></li>
                <li><a href="../users/movies.php">Movies</a></li>
                <li><a href="" class="login">Login</a></li>
            </ul>
        </nav>

        <div class="menu-btn" id="menu-btn">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</header>
<main>
    <div class="auth-container">
    <div class="login-card">

        <h2 class="title">Welcome to LiteCinema</h2>
        <p class="subtitle">Login to continue</p>

        <form method="POST" action="../configs/login_handler.php">
            <div class="input-group">
                <label>Email</label>
                <input type="email" name="email" required placeholder="Enter your email">
            </div>

            <div class="input-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Enter your password">
            </div>

            <button class="btn-login" type="submit">Login</button>

        </form>

    </div>
</div>
</main>

</body>
</html>
