<?php
include '../configs/db.php';

if (!isset($_GET['booking_id'])) {
    die("Invalid booking request.");
}

$booking_id = intval($_GET['booking_id']);

// Fetch booking details
$stmt = $conn->prepare("
    SELECT b.booking_id, b.name, b.email, b.seat_number, b.booking_date, 
           m.title, m.time 
    FROM bookings b 
    JOIN movies m ON b.movie_id = m.movie_id 
    WHERE b.booking_id = ?
");
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$booking = $stmt->get_result()->fetch_assoc();

if (!$booking) {
    die("Booking not found.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Booking Success - LiteCinema</title>
    <link rel="stylesheet" href="../../public/css/home-styles.css">
    <link rel="stylesheet" href="../../public/css/success.css">
</head>
<body>

<header class="header">
    <div class="container">
        <div class="logo">LiteCinema</div>

        <nav class="nav">
            <ul>
                <li><a href="../../index.php">Home</a></li>
                <li><a href="movies.php">Movies</a></li>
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
    <section class="success-section">
        <div class="container">

            <div class="success-wrapper">
                <div class="icon-circle">
                    <span class="checkmark">✔</span>
                </div>

                <h1 class="success-title">Booking Confirmed</h1>
                <p class="success-message">Your seats have been successfully reserved. Enjoy your show!</p>

                <!-- Movie Info Card -->
                <div class="info-card">
                    <h2 class="info-title">Movie Details</h2>
                    <div class="info-row">
                        <span class="label">Movie</span>
                        <span class="value"><?php echo $booking['title']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Show Time</span>
                        <span class="value"><?php echo $booking['time']; ?></span>
                    </div>
                </div>

                <!-- Booking Info Card -->
                <div class="info-card">
                    <h2 class="info-title">Your Booking</h2>
                    <div class="info-row">
                        <span class="label">Booking ID</span>
                        <span class="value"><?php echo '#'.$booking_id; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Name</span>
                        <span class="value"><?php echo $booking['name']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Email</span>
                        <span class="value"><?php echo $booking['email']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Seat(s)</span>
                        <span class="value"><?php echo $booking['seat_number']; ?></span>
                    </div>
                    <div class="info-row">
                        <span class="label">Date</span>
                        <span class="value"><?php echo $booking['booking_date']; ?></span>
                    </div>
                </div>

                <a href="movies.php" class="btn back-btn">Browse More Movies</a>
            </div>

        </div>
    </section>
</main>

</body>
</html>
