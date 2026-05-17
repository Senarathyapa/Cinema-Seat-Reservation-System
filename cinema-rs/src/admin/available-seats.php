<?php
session_start();
require_once "../configs/db.php";

if (!isset($_GET['movie_id'])) {
    $_SESSION['error'] = "Movie ID is missing.";
    header("Location: movies.php");
    exit;
}

$movie_id = intval($_GET['movie_id']);

$stmt = $conn->prepare("SELECT * FROM seats WHERE movie_id = ? ORDER BY seat_number ASC");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$result = $stmt->get_result();

$seats = [];
while ($row = $result->fetch_assoc()) {
    $seats[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Available Seats</title>
<link rel="stylesheet" href="../../public/css/dashboard.css">
<link rel="stylesheet" href="../../public/css/admin-movies.css">
<link rel="stylesheet" href="../../public/css/available-seats.css">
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
        <li class="active"><a href="bookings.php">Bookings</a></li>
        <li><a href="../configs/logout.php" class="logout">Logout</a></li>
    </ul>
</aside>

<!-- Main content -->
<div class="content">
    <button id="openSidebar" class="menu-btn">&#9776;</button>

    <div class="page-header">
        <h1>Available Seats</h1>
        <a href="show-bookings.php?id=<?php echo $movie_id; ?>" class="btn-back">← Back</a>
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

    <!-- Seats Grid -->
    <div class="seat-grid">
        <?php foreach ($seats as $seat): ?>
            <div class="seat-box <?php echo ($seat['status'] === 'available') ? 'seat-available' : 'seat-booked'; ?>">
                Seat <?php echo $seat['seat_number']; ?><br>
                <small>ID: <?php echo $seat['seat_number']; ?></small><br>
                <small><?php echo ucfirst($seat['status']); ?></small>
            </div>
        <?php endforeach; ?>
    </div>
</div>

<script src="../../public/js/dashboard.js"></script>

</body>
</html>
