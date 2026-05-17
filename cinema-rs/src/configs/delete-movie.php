<?php
session_start();
include '../configs/db.php';

if (!isset($_GET['id'])) {
    header("Location: ../admin/movies.php");
    exit;
}

$movie_id = intval($_GET['id']);

// Fetch poster path so we can delete file if it is in uploads
$stmt = $conn->prepare("SELECT poster FROM movies WHERE movie_id = ?");
$stmt->bind_param("i", $movie_id);
$stmt->execute();
$res = $stmt->get_result()->fetch_assoc();
$poster = $res['poster'] ?? null;

$conn->begin_transaction();
try {
    // delete bookings referencing this movie
    $delBookings = $conn->prepare("DELETE FROM bookings WHERE movie_id = ?");
    $delBookings->bind_param("i", $movie_id);
    $delBookings->execute();

    // delete seats
    $delSeats = $conn->prepare("DELETE FROM seats WHERE movie_id = ?");
    $delSeats->bind_param("i", $movie_id);
    $delSeats->execute();

    // delete movie
    $delMovie = $conn->prepare("DELETE FROM movies WHERE movie_id = ?");
    $delMovie->bind_param("i", $movie_id);
    $delMovie->execute();

    $conn->commit();

    // attempt to delete poster file if it exists in uploads (and is a local path)
    if ($poster && strpos($poster, '/uploads/') === 0) {
        $local = $_SERVER['DOCUMENT_ROOT'] . $poster;
        if (file_exists($local)) unlink($local);
    }

    $_SESSION['success'] = "Movie deleted.";
    header("Location: ../admin/movies.php");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    $_SESSION['error'] = "Delete failed: " . $e->getMessage();
    header("Location: ../admin/movies.php");
    exit;
}
