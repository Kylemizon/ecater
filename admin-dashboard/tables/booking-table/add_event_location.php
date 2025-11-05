<?php
include '../../dbcon.php';
header('Content-Type: application/json');

if (isset($_POST['location_name'])) {
    $location_name = trim($_POST['location_name']);
    $address_line = trim($_POST['address_line'] ?? '');
    $barangay = trim($_POST['barangay'] ?? '');
    $city = trim($_POST['city'] ?? '');
    $province = trim($_POST['province'] ?? '');
    $postal_code = trim($_POST['postal_code'] ?? '');
    $status = trim($_POST['status'] ?? 'Available');

    if (!empty($location_name)) {
        try {
            $sql = "INSERT INTO event_location_tbl 
                    (location_name, address_line, barangay, city, province, postal_code, status)
                    VALUES (:location_name, :address_line, :barangay, :city, :province, :postal_code, :status)";
            $stmt = $conn->prepare($sql);
            $stmt->execute([
                ':location_name' => $location_name,
                ':address_line' => $address_line,
                ':barangay' => $barangay,
                ':city' => $city,
                ':province' => $province,
                ':postal_code' => $postal_code,
                ':status' => $status
            ]);

            echo json_encode([
                'success' => true,
                'location_id' => $conn->lastInsertId(),
                'location_name' => $location_name
            ]);
            exit;
        } catch (PDOException $e) {
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Venue name is required']);
        exit;
    }
}

echo json_encode(['success' => false, 'message' => 'Invalid request']);
