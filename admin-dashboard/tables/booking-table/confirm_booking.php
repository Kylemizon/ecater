<?php
include '../../dbcon.php';

if (isset($_GET['booking_id'])) {
    $booking_id = $_GET['booking_id'];

    try {
        $sql = "UPDATE booking_tbl SET status = 'Confirmed' WHERE booking_id = :booking_id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
        $stmt->execute();

        // Redirect back with success message
        header("Location: booking.php?msg=Booking+confirmed+successfully");
        exit();
    } catch (PDOException $e) {
        die("Error confirming booking: " . $e->getMessage());
    }
} else {
    header("Location: booking.php?error=Invalid+booking+ID");
    exit();
}
?>
