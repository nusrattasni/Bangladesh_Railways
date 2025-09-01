<?php
session_start();
include 'db_connection.php'; // your DB connection file

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'])) {
    $userId = $_SESSION['user_id'];
    $bookingId = intval($_POST['booking_id']);

    // Ensure booking belongs to the logged-in user
    $sql = "DELETE FROM booking WHERE id = ? AND user_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $bookingId, $userId);
    $stmt->execute();

    if ($stmt->affected_rows > 0) {
        $_SESSION['msg'] = "Booking cancelled successfully.";
    } else {
        $_SESSION['msg'] = "Unable to cancel booking or booking not found.";
    }

    $stmt->close();
    $conn->close();

    header("Location: booking_history.php");
    exit;
}
?>
