<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $movie_id = intval($_POST['movie_id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $selectedSeats = trim($_POST['selected_seats']);

    if (empty($selectedSeats)) {
        die("No seats selected");
    }

    // Convert string to array
    $seatArray = explode(",", $selectedSeats);

    $conn->begin_transaction();

    try {
        // Check seats availability first
        foreach ($seatArray as $seat) {
            $check = $conn->prepare("SELECT status FROM seats 
                                     WHERE movie_id = ? AND seat_number = ?");
            $check->bind_param("is", $movie_id, $seat);
            $check->execute();
            $res = $check->get_result()->fetch_assoc();

            if ($res && $res['status'] === 'booked') {
                $conn->rollback();
                die("Seat $seat is already booked!");
            }
        }

        // Insert only ONE booking row
        $sql = "INSERT INTO bookings (name, email, movie_id, seat_number, booking_date)
                VALUES (?, ?, ?, ?, NOW())";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssis", $name, $email, $movie_id, $selectedSeats);
        $stmt->execute();

        $booking_id = $conn->insert_id;  // Get single booking ID

        // Update each seat
        foreach ($seatArray as $seat) {
            $update = $conn->prepare("UPDATE seats SET status='booked' 
                                      WHERE movie_id=? AND seat_number=?");
            $update->bind_param("is", $movie_id, $seat);
            $update->execute();
        }

        $conn->commit();

        header("Location: ../users/success.php?booking_id=" . $booking_id);
        exit();

    } catch (Exception $e) {
        $conn->rollback();
        die("Error processing booking: " . $e->getMessage());
    }
}
