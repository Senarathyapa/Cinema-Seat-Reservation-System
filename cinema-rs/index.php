<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LiteCinema</title>
    <link rel="stylesheet" href="public/css/home-styles.css" />
</head>
<body>

<header class="header">
    <div class="container">
        <div class="logo">LiteCinema</div>

        <nav class="nav">
            <ul>
                <li><a href="/">Home</a></li>
                <li><a href="src/users/movies.php">Movies</a></li>
                <li><a href="src/admin/login.php" class="login">Login</a></li>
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
    <section class="home" id="home">
        <div class="home-overlay"></div>

        <div class="container home-content">
            <h1>Welcome to LiteCinema</h1>
            <p>Your gateway to the best movies.</p>
            <a href="src/users/movies.php" class="btn">Explore Movies</a>
        </div>
    </section>
</main>

<script src="public/js/home.js"></script>
</body>
</html>
