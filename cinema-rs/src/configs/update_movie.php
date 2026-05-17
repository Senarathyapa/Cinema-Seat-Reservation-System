<?php
session_start();
include '../configs/db.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: movies.php");
    exit;
}

$movie_id = intval($_POST['movie_id']);
$title = trim($_POST['title'] ?? '');
$time = trim($_POST['time'] ?? '');
$poster_url = trim($_POST['poster'] ?? '');

if ($title === '' || $time === '') {
    $_SESSION['error'] = "Title and time are required.";
    header("Location: ../admin/edit-movie.php?id=" . $movie_id);
    exit;
}

$uploadDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

// Determine final poster (either new upload, provided URL, or keep existing)
$finalPoster = null;

// Check if a new file uploaded
if (!empty($_FILES['poster_file']) && $_FILES['poster_file']['error'] === UPLOAD_ERR_OK) {
    $file = $_FILES['poster_file'];
    $allowed = ['image/jpeg','image/png','image/webp','image/gif'];
    if (!in_array($file['type'], $allowed)) {
        $_SESSION['error'] = "Invalid poster file type.";
        header("Location: ../admin/edit-movie.php?id=" . $movie_id);
        exit;
    }
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'poster_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $dest = $uploadDir . $filename;
    if (!move_uploaded_file($file['tmp_name'], $dest)) {
        $_SESSION['error'] = "Failed to upload poster.";
        header("Location: ../admin/edit-movie.php?id=" . $movie_id);
        exit;
    }
    $finalPoster = '/uploads/' . $filename;
}

// If no upload but poster_url provided, use it
if ($finalPoster === null && !empty($poster_url)) {
    if (filter_var($poster_url, FILTER_VALIDATE_URL)) {
        $finalPoster = $poster_url;
    } else {
        $_SESSION['error'] = "Invalid poster URL.";
        header("Location: ../admin/edit-movie.php?id=" . $movie_id);
        exit;
    }
}

// Build update query
if ($finalPoster !== null) {
    $stmt = $conn->prepare("UPDATE movies SET title = ?, time = ?, poster = ? WHERE movie_id = ?");
    $stmt->bind_param("sssi", $title, $time, $finalPoster, $movie_id);
} else {
    // do not update poster
    $stmt = $conn->prepare("UPDATE movies SET title = ?, time = ? WHERE movie_id = ?");
    $stmt->bind_param("ssi", $title, $time, $movie_id);
}

if ($stmt->execute()) {
    $_SESSION['success'] = "Movie updated.";
    header("Location: ../admin/movies.php");
    exit;
} else {
    $_SESSION['error'] = "Update failed.";
    header("Location: ../admin/edit-movie.php?id=" . $movie_id);
    exit;
}
