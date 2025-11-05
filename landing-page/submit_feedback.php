<?php
session_start();
header('Content-Type: application/json');
include '../admin-dashboard/dbcon.php';

$user_id = $_SESSION['user_id'] ?? null;
$booking_id = $_POST['booking_id'] ?? 0;
$rating = $_POST['rating'] ?? 0;
$comments = $_POST['comments'] ?? '';

if (!$user_id) {
    echo json_encode(["success" => false, "message" => "User not logged in"]);
    exit;
}

if (!$booking_id || !$rating || !$comments) {
    echo json_encode(["success" => false, "message" => "Please complete all fields"]);
    exit;
}

try {
    $stmt = $conn->prepare("
        INSERT INTO feedback_tbl (booking_id, rating, comments)
        VALUES (?, ?, ?)
    ");
    $stmt->execute([$booking_id, $rating, $comments]);
    header('Location: profile.php');

    echo json_encode(["success" => true, "message" => "Feedback submitted successfully"]);
} catch (Exception $e) {
    echo json_encode(["success" => false, "message" => $e->getMessage()]);
}
?>
