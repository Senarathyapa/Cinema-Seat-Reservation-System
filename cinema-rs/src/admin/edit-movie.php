<?php
session_start();
include '../configs/db.php';

if (!isset($_GET['id'])) {
    header("Location: movies.php");
    exit;
}

$id = intval($_GET['id']);
$stmt = $conn->prepare("SELECT movie_id, title, time, poster FROM movies WHERE movie_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();

if (!$movie) {
    $_SESSION['error'] = "Movie not found.";
    header("Location: movies.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../../public/css/dashboard.css">
<link rel="stylesheet" href="../../public/css/movie-edit.css">
</head>
<body>

<!-- Overlay for mobile -->
<div id="overlay"></div>

<!-- Sidebar -->
<aside id="sidebar">
    <div class="sidebar-header">
        <h2>LiteCinema</h2>
        <button id="closeSidebar" class="close-btn">&times;</button>
    </div>

    <ul class="sidebar-menu">
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="movies.php">Movies</a></li>
        <li><a href="bookings.php">Bookings</a></li>
        <li><a href="../configs/logout.php" class="logout">Logout</a></li>
    </ul>
</aside>

<!-- Main content -->
<main class="content">
    <div class="page-header">
        <h1>Edit Movie</h1>
        <a href="movies.php" class="btn">Back</a>
    </div>

    <?php if (!empty($_SESSION['error'])): ?>
        <p class="error-msg"><?= $_SESSION['error']; unset($_SESSION['error']); ?></p>
    <?php endif; ?>

    <form action="../configs/update_movie.php" method="POST" enctype="multipart/form-data" class="movie-form">
        <input type="hidden" name="movie_id" value="<?= $movie['movie_id']; ?>">
        <label>Title</label>
        <input type="text" name="title" value="<?= htmlspecialchars($movie['title']); ?>" required>

        <label>Show Time</label>
        <input type="time" name="time" value="<?= htmlspecialchars($movie['time']); ?>" required>

        <label>Poster</label>
        <img class="edit-poster" src="<?= htmlspecialchars($movie['poster']); ?>" alt="">

        <p style="text-align:center;margin:10px 0">Or upload new poster</p>
        <input type="file" name="poster_file" accept="image/*">

        <button type="submit" class="submit-btn">Update Movie</button>
    </form>
</main>

<script src="../../public/js/dashboard.js"></script>
</body>
</html>
