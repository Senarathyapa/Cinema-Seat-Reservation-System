<?php
session_start();
include '../configs/db.php';

if (!isset($_GET['id'])) {
    $_SESSION['error'] = "Movie ID missing.";
    header("Location: bookings.php");
    exit;
}

$movie_id = intval($_GET['id']);

// Fetch movie details for header:
$movieStmt = $conn->prepare("SELECT title, time FROM movies WHERE movie_id = ?");
$movieStmt->bind_param("i", $movie_id);
$movieStmt->execute();
$movie = $movieStmt->get_result()->fetch_assoc();

if (!$movie) {
    $_SESSION['error'] = "Movie not found.";
    header("Location: bookings.php");
    exit;
}

// Fetch bookings
$bookingStmt = $conn->prepare("SELECT * FROM bookings WHERE movie_id = ? ORDER BY booking_id DESC");
$bookingStmt->bind_param("i", $movie_id);
$bookingStmt->execute();
$bookings = $bookingStmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Bookings - <?= htmlspecialchars($movie['title']) ?></title>
<link rel="stylesheet" href="../../public/css/dashboard.css">
<link rel="stylesheet" href="../../public/css/admin-movies.css">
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
        <li class="active"><a href="show-bookings.php?movie_id=<?= $movie_id ?>">Bookings</a></li>
        <li><a href="../configs/logout.php" class="logout">Logout</a></li>
    </ul>
</aside>

<!-- Main content -->
<div class="content">
    <button id="openSidebar" class="menu-btn">&#9776;</button>

    <div class="page-header">
        <h1>Bookings for: <?= htmlspecialchars($movie['title']); ?></h1>

        <div class="actions">
            <div class="actions" style="margin-bottom: 20px;">
    <a href="../configs/reset-seats.php?movie_id=<?php echo $movie_id; ?>" 
       class="btn reset-btn" 
       onclick="return confirm('Reset all seats and remove all bookings?')">
       Reset Seats
    </a>

    <a href="available-seats.php?movie_id=<?php echo $movie_id; ?>" 
       class="btn view-btn">
       View Available Seats
    </a>
</div>

        </div>
    </div>

    <?php
        if (isset($_SESSION['error'])) {
            echo "<div class='alert error'>".$_SESSION['error']."</div>";
            unset($_SESSION['error']);
        }
        if (isset($_SESSION['success'])) {
            echo "<div class='alert success'>".$_SESSION['success']."</div>";
            unset($_SESSION['success']);
        }
    ?>

    <!-- Booking List -->
    <div class="movie-table-container">
        <table class="movie-table">
            <thead>
                <tr>
                    <th>Booking ID</th>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Seats</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($bookings->num_rows > 0): ?>
                    <?php while ($row = $bookings->fetch_assoc()): ?>
                        <tr>
                            <td>#<?= $row['booking_id']; ?></td>
                            <td><?= htmlspecialchars($row['name']); ?></td>
                            <td><?= htmlspecialchars($row['email']); ?></td>
                            <td><?= htmlspecialchars($row['seat_number']); ?></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="5" class="no-data">No bookings for this movie yet.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script src="../../public/js/dashboard.js"></script>
</body>
</html>
