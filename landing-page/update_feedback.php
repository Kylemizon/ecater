<?php
session_start();
include '../admin-dashboard/dbcon.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: profile.php');
    exit;
}

$feedback_id = $_POST['feedback_id'] ?? null;
$rating = $_POST['rating'] ?? null;
$comments = $_POST['comments'] ?? '';

if ($feedback_id && $rating && $comments) {
    $stmt = $conn->prepare("UPDATE feedback_tbl SET rating = ?, comments = ? WHERE feedback_id = ?");
    $stmt->execute([$rating, $comments, $feedback_id]);
    header('Location: profile.php');
} else {
    echo "Invalid input.";
}
