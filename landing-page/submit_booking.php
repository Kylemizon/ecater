<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();


// DB using PDO
include '../admin-dashboard/dbcon.php';

$user_id = $_SESSION['user_id'] ?? null;
$event_id = $_POST['event_id'] ?? 0;
$location_id = $_POST['location_id'] ?? 0;
$event_date = $_POST['event_date'] ?? '';
$package_id = $_POST['package_id'] ?? 0;
$menu_ids = $_POST['menu_ids'] ?? [];

// Validate fields
if (!$user_id) { echo json_encode(["success"=>false,"message"=>"User not logged in"]); exit; }
if (!$event_id || !$location_id || !$event_date) { echo json_encode(["success"=>false,"message"=>"Missing required fields"]); exit; }

// Check date availability
$chk = $conn->prepare("
    SELECT COUNT(*) 
    FROM booking_tbl 
    WHERE location_id = ? 
      AND DATE(event_date) = ? 
      AND status IN ('Pending','Confirmed')
");
$chk->execute([$location_id, $event_date]);
if ($chk->fetchColumn() > 0) {
    echo json_encode(["success"=>false,"message"=>"Selected date is already booked."]);
    exit;
}

// Calculate total amount
$total_amount = 0;

// Package price
if ($package_id && $package_id != 0) {
    $stmt = $conn->prepare("SELECT price FROM package_details_tbl WHERE package_id = ?");
    $stmt->execute([$package_id]);
    $pkg = $stmt->fetch(PDO::FETCH_ASSOC);
    $total_amount += $pkg ? floatval($pkg['price']) : 0;
}

// Menu items price
if (!empty($menu_ids) && is_array($menu_ids)) {
    $placeholders = implode(',', array_fill(0, count($menu_ids), '?'));
    $stmt = $conn->prepare("SELECT SUM(price) as menu_total FROM menu_tbl WHERE menu_id IN ($placeholders)");
    $stmt->execute($menu_ids);
    $menu_total = $stmt->fetch(PDO::FETCH_ASSOC)['menu_total'];
    $total_amount += $menu_total ? floatval($menu_total) : 0;
}

try {
    $conn->beginTransaction();

    // Insert booking
    $stmt = $conn->prepare("
        INSERT INTO booking_tbl 
        (user_id, event_id, package_details_id, location_id, event_date, status, created_at) 
        VALUES (?, ?, ?, ?, ?, 'Pending', NOW())
    ");
    $stmt->execute([$user_id, $event_id, $package_id, $location_id, $event_date]);

    // Insert payment record
    $stmt = $conn->prepare("
        INSERT INTO payment_tbl 
        (booking_id, amount_paid, payment_status) 
        VALUES (?, ?, 'Completed')
    ");
    $stmt->execute([$booking_id, $total_amount]);

    $conn->commit();

    echo json_encode([
        "success" => true,
        "booking_id" => $booking_id,
        "total_amount" => $total_amount
    ]);
    exit;

} catch (Exception $e) {
    $conn->rollBack();
    echo json_encode([
        "success" => false,
        "message" => $e->getMessage()
    ]);
    exit;
}
?>
