<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "cinema_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Database Connection Failed: " . $conn->connect_error);
}

// Optional: Set UTF-8 encoding
$conn->set_charset("utf8");
?>
