<?php
include '../configs/db.php';

// Total movies
$totalMoviesResult = $conn->query("SELECT COUNT(*) as total FROM movies");
$totalMovies = $totalMoviesResult->fetch_assoc()['total'];

// Total bookings
$totalBookingsResult = $conn->query("SELECT COUNT(*) as total FROM bookings");
$totalBookings = $totalBookingsResult->fetch_assoc()['total'];

?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../../public/css/dashboard.css">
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
<div class="content">
    <button id="openSidebar" class="menu-btn">&#9776;</button>

    <h1 style="padding: 10px;">Dashboard</h1>
    <div class="card-wrap">
    <div class="card">
        <h2>Total Movies</h2>
        <h3 id="totalMovies"><?= $totalMovies ?></h3>
    </div>
    <div class="card">
        <h2>Total Bookings</h2>
        <h3 id="totalBookings"><?= $totalBookings ?></h3>
    </div>
</div>
</div>

<script src="../../public/js/dashboard.js"></script>
</body>
</html>
