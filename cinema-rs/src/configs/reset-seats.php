<?php
session_start();
require_once "db.php";

if (!isset($_GET['movie_id'])) {
    $_SESSION['error'] = "Movie ID missing.";
    header("Location: ../admin/show-bookings.php?id=$movie_id");
    exit;
}

$movie_id = intval($_GET['movie_id']);

try {
    // Delete all bookings related to the movie
    $deleteBookings = $conn->prepare("DELETE FROM bookings WHERE movie_id = ?");
    $deleteBookings->execute([$movie_id]);

    // Reset all seats to 'available'
    $resetSeats = $conn->prepare("UPDATE seats SET status = 'available' WHERE movie_id = ?");
    $resetSeats->execute([$movie_id]);

    $_SESSION['success'] = "All seats reset and bookings removed.";
    header("Location: ../admin/show-bookings.php?id=$movie_id");
    exit;

} catch (Exception $e) {
    $_SESSION['error'] = "Error: " . $e->getMessage();
    header("Location: ../admin/show-bookings.php?id=$movie_id");
    exit;
}
?>
