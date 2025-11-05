<?php
header('Content-Type: application/json');
include 'dbcon.php';

try {
    $stmt = $conn->query("SELECT COUNT(*) AS total_users FROM user_tbl");
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    echo json_encode([
        'success' => true,
        'total_users' => (int)$row['total_users']
    ]);
} catch (PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}
exit; // make sure nothing else is printed
?>
