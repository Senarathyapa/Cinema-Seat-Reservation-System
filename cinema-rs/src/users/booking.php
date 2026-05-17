<?php
include '../configs/db.php';

$movie_id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($movie_id === 0) {
    die("Movie not found.");
}

// Fetch movie
$stmt = $conn->prepare("SELECT * FROM movies WHERE movie_id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$movie = $stmt->get_result()->fetch_assoc();

if (!$movie) {
    die("Invalid movie selected.");
}

// Fetch booked seats
$stmt2 = $conn->prepare("SELECT seat_number FROM seats WHERE movie_id = ? AND status='booked'");
$stmt2->bind_param("i", $movie_id);
$stmt2->execute();

$bookedSeats = array_column($stmt2->get_result()->fetch_all(MYSQLI_ASSOC), 'seat_number');


$rows = ['A','B','C','D','E'];
$cols = 8;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>LiteCinema - Booking</title>
    <link rel="stylesheet" href="../../public/css/home-styles.css" />
    <link rel="stylesheet" href="../../public/css/booking.css" />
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

<main class="booking-main">
    <section class="movie-detail">
        <h2><?php echo $movie['title']; ?></h2>
        <p>Show Time: <?php echo $movie['time']; ?></p>
    </section>

    <h3 class="seats-title">Book Your Seat</h3>

    <div class="booking-container">
        <!-- Seats Grid -->
        <div class="seats-grid" id="seatsGrid">
            <?php
            foreach ($rows as $r) {
                echo '<div class="seat-row">';
                for ($c = 1; $c <= $cols; $c++) {
                    $seatNumber = $r . $c;
                    $isBooked = in_array($seatNumber, $bookedSeats);
                    echo "<div class='seat " . ($isBooked ? 'booked' : '') . "' data-seat='$seatNumber'>
                            <span>$seatNumber</span>
                          </div>";
                }
                echo '</div>';
            }
            ?>
        </div>

        <!-- Booking Form -->
        <div class="booking-form">
            <form id="bookingForm" method="POST" action="../configs/confirm_booking.php">
                <input type="hidden" name="movie_id" value="<?php echo $movie_id; ?>">
                <input type="hidden" name="selected_seats" id="selectedSeats">

                <div class="form-group">
                    <label for="name">Your Name</label>
                    <input type="text" name="name" id="name" required class="input">
                </div>

                <div class="form-group">
                    <label for="email">Your Email</label>
                    <input type="email" name="email" id="email" required class="input">
                </div>

                <button type="submit" class="btn confirm-btn">Confirm Booking</button>
            </form>
        </div>
    </div>
</main>

<script src="../../public/js/booking.js"></script>
</body>
</html>
