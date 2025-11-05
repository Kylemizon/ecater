<?php
header('Content-Type: application/json');
include 'dbcon.php';

try {
    // Total Users
    $totalUsers = $conn->query("SELECT COUNT(*) FROM user_tbl")->fetchColumn();

    // Total Employees
    $totalEmployees = $conn->query("SELECT COUNT(*) FROM employee_tbl")->fetchColumn();

    // Total Bookings
    $totalBookings = $conn->query("SELECT COUNT(*) FROM booking_tbl")->fetchColumn();

    // Current Month Income
    $monthlyIncome = $conn->query("
        SELECT IFNULL(SUM(amount_paid),0) 
        FROM payment_tbl 
        WHERE MONTH(payment_date)=MONTH(CURDATE())
        AND YEAR(payment_date)=YEAR(CURDATE())
        AND payment_status='Completed'
    ")->fetchColumn();

    // Income per month for the current year
    $stmt = $conn->prepare("
        SELECT MONTH(payment_date) AS month, IFNULL(SUM(amount_paid),0) AS income
        FROM payment_tbl
        WHERE YEAR(payment_date)=YEAR(CURDATE())
          AND payment_status='Completed'
        GROUP BY MONTH(payment_date)
    ");
    $stmt->execute();
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $income_per_month = array_fill(0, 12, 0);
    foreach ($result as $row) {
        $monthIndex = (int)$row['month'] - 1;
        $income_per_month[$monthIndex] = (float)$row['income'];
    }

    echo json_encode([
        'success' => true,
        'total_users' => (int)$totalUsers,
        'total_employees' => (int)$totalEmployees,
        'total_bookings' => (int)$totalBookings,
        'monthly_income' => (float)$monthlyIncome,
        'income_per_month' => $income_per_month
    ]);

} catch (PDOException $e) {
    echo json_encode(['success'=>false,'message'=>$e->getMessage()]);
}
exit;
?>
