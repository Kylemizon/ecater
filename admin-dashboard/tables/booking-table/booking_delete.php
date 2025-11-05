<?php
include '../../dbcon.php';

if (!isset($_GET['booking_id'])) {
    header("Location: booking.php?error=No+booking+ID+provided");
    exit();
}

$booking_id = $_GET['booking_id'];

try {
    $sql = "DELETE FROM booking_tbl WHERE booking_id = :booking_id";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
    $stmt->execute();

    header("Location: booking.php?msg=Booking+deleted+successfully");
    exit();
} catch (PDOException $e) {
    header("Location: booking.php?error=Error+deleting+booking");
    exit();
}
?>
