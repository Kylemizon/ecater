<?php
header('Content-Type: application/json');
include 'dbcon.php';

try {
    // Fetch monthly income for each month of the current year
    $stmt = $conn->prepare("
        SELECT MONTH(payment_date) AS month, 
               IFNULL(SUM(amount_paid), 0) AS income
        FROM payment_tbl
        WHERE YEAR(payment_date) = YEAR(CURDATE())
          AND payment_status = 'Completed'
        GROUP BY MONTH(payment_date)
    ");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Initialize 12 months with 0
    $incomeData = array_fill(0, 12, 0);

    foreach ($result as $row) {
        $monthIndex = (int)$row['month'] - 1; // 0-indexed for JS
        $incomeData[$monthIndex] = (float)$row['income'];
    }

    echo json_encode(['success' => true, 'income' => $incomeData]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
exit;
?>
