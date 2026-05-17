<?php
include 'db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $title = trim($_POST['title']);
    $time = trim($_POST['time']);

    // Validate text inputs
    if (empty($title) || empty($time)) {
        $_SESSION['error'] = "Title and show time are required.";
        header("Location: ../admin/movies.php");
        exit();
    }

    /* -----------------------------------
       POSTER UPLOAD LOGIC
    -------------------------------------- */

    $upload_dir = "../../public/uploads/";

    // Create directory if missing
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Check if file exists
    if (!isset($_FILES['poster_file']) || $_FILES['poster_file']['error'] != 0) {
        $_SESSION['error'] = "Poster upload failed.";
        header("Location: ../admin/movies.php");
        exit();
    }

    $poster = $_FILES['poster_file'];

    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg', 'image/webp'];
    $max_size = 2 * 1024 * 1024; // 2MB

    // Validate file
    if (!in_array($poster['type'], $allowed_types)) {
        $_SESSION['error'] = "Only JPG, PNG, or WEBP images allowed.";
        header("Location: ../admin/movies.php");
        exit();
    }

    if ($poster['size'] > $max_size) {
        $_SESSION['error'] = "Image size must be under 2MB.";
        header("Location: ../admin/movies.php");
        exit();
    }

    // Generate unique filename
    $ext = pathinfo($poster['name'], PATHINFO_EXTENSION);
    $file_name = "poster_" . time() . "_" . rand(1000, 9999) . "." . $ext;

    $destination = $upload_dir . $file_name;

    // Upload file
    if (!move_uploaded_file($poster['tmp_name'], $destination)) {
        $_SESSION['error'] = "Failed to upload image.";
        header("Location: ../admin/movies.php");
        exit();
    }

    // Save path (relative for front-end)
    $poster_path = "../../public/uploads/" . $file_name;


    /* -----------------------------------
       INSERT MOVIE + AUTO-GENERATE SEATS
    -------------------------------------- */

    $stmt = $conn->prepare("INSERT INTO movies (title, time, poster) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $title, $time, $poster_path);
    $stmt->execute();

    $movie_id = $conn->insert_id;

    // Generate 40 seats
    $seatLetters = ['A','B','C','D','E'];
    $insertSeat = $conn->prepare("INSERT INTO seats (movie_id, seat_number, status) VALUES (?, ?, 'available')");

    foreach ($seatLetters as $letter) {
        for ($i = 1; $i <= 8; $i++) {
            $seat = $letter . $i;
            $insertSeat->bind_param("is", $movie_id, $seat);
            $insertSeat->execute();
        }
    }

    $_SESSION['success'] = "Movie added successfully!";
    header("Location: ../admin/movies.php");
    exit();
}
?>
