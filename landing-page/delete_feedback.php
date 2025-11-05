<?php
session_start();
include '../admin-dashboard/dbcon.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$feedback_id = $_POST['feedback_id'] ?? null;

if ($feedback_id) {
    $stmt = $conn->prepare("DELETE FROM feedback_tbl WHERE feedback_id = ?");
    $stmt->execute([$feedback_id]);
}

header('Location: profile.php');
exit;
