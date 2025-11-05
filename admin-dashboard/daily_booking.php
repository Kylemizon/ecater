<?php
header('Content-Type: application/json');
include 'dbcon.php';

try {
    $daysInMonth = date('t'); // total days in current month

    // Initialize arrays
    $createdBookings = array_fill(1, $daysInMonth, 0);
    $eventBookings = array_fill(1, $daysInMonth, 0);

    // Bookings created this month
    $stmt1 = $conn->prepare("
        SELECT DAY(created_at) AS day, COUNT(*) AS total
        FROM booking_tbl
        WHERE MONTH(created_at) = MONTH(CURDATE())
          AND YEAR(created_at) = YEAR(CURDATE())
        GROUP BY DAY(created_at)
    ");
    $stmt1->execute();
    foreach ($stmt1->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $createdBookings[(int)$row['day']] = (int)$row['total'];
    }

    // Events scheduled this month
    $stmt2 = $conn->prepare("
        SELECT DAY(event_date) AS day, COUNT(*) AS total
        FROM booking_tbl
        WHERE MONTH(event_date) = MONTH(CURDATE())
          AND YEAR(event_date) = YEAR(CURDATE())
        GROUP BY DAY(event_date)
    ");
    $stmt2->execute();
    foreach ($stmt2->fetchAll(PDO::FETCH_ASSOC) as $row) {
        $eventBookings[(int)$row['day']] = (int)$row['total'];
    }

    echo json_encode([
        'success' => true,
        'days_in_month' => $daysInMonth,
        'created_bookings' => $createdBookings,
        'event_bookings' => $eventBookings
    ]);
} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
exit;
?>
