<?php
header('Content-Type: application/json');
include 'dbcon.php';

try {
    // Get count of each package_details_id
    $stmt = $conn->prepare("
        SELECT package_details_id, COUNT(*) AS total
        FROM booking_tbl
        GROUP BY package_details_id
        ORDER BY total DESC
    ");
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Prepare dynamic labels and data
    $labels = [];
    $counts = [];
    foreach ($results as $row) {
        $labels[] = 'Package ' . $row['package_details_id'];
        $counts[] = (int)$row['total'];
    }

    // Find most used package (first one since ordered DESC)
    $mostUsed = $labels[0] ?? 'No Data';

    echo json_encode([
        'success' => true,
        'labels' => $labels,
        'counts' => $counts,
        'most_used' => $mostUsed
    ]);
} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
exit;
?>
