<?php

include '../configs/db.php';

$query = "SELECT movie_id, title, time, poster FROM movies";
$result = $conn->query($query);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LiteCinema</title>
    <link rel="stylesheet" href="../../public/css/home-styles.css" />
    <link rel="stylesheet" href="../../public/css/movies.css" />
</head>
<body>


<header class="header">
    <div class="container">
        <div class="logo">LiteCinema</div>

        <nav class="nav">
            <ul>
                <li><a href="../../index.php">Home</a></li>
                <li><a href="">Movies</a></li>
                <li><a href="../admin/login.php" class="login">Login</a></li>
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
    <section class="movies-section">
        <div class="container">
            <h2 class="section-title">Now Showing</h2>
        </div>
        <div class="grid-container">
            <div class="movies-grid">
                <?php while ($row = $result->fetch_assoc()): ?>
                    <div class="movie-card">
                        <div class="movie-img">
                            <img src="<?= $row['poster']; ?>" alt="<?= $row['title']; ?>">
                        </div>

                        <div class="movie-info">
                            <h3><?= $row['title']; ?></h3>
                            <p class="movie-time">Showtime: <?= $row['time']; ?></p>
                            <a href="booking.php?id=<?= $row['movie_id']; ?>" class="btn movie-btn">View Details</a>
                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </section>
</main>

<script src="../../public/js/home.js"></script>
</body>
</html>
