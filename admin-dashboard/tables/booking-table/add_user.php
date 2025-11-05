<?php
include '../../dbcon.php';
header('Content-Type: application/json');

try {
    $firstName = trim($_POST['first_name'] ?? '');
    $lastName = trim($_POST['last_name'] ?? '');
    $email = trim($_POST['email_address'] ?? '');
    $mobile = trim($_POST['mobile_number'] ?? '');

    if ($firstName === '' || $lastName === '' || $email === '' || $mobile === '') {
        echo json_encode(['success' => false, 'message' => 'All fields are required.']);
        exit;
    }
  
    $baseUsername = strtolower(preg_replace('/\s+/', '', $firstName . $lastName));
    if ($baseUsername === '') {
        $baseUsername = 'user' . rand(1000, 9999);
    }

    $username = $baseUsername;
    do {
        $check = $conn->prepare("SELECT COUNT(*) FROM user_tbl WHERE username = :username");
        $check->bindParam(':username', $username);
        $check->execute();
        $exists = $check->fetchColumn();

        if ($exists > 0) {
            $username = $baseUsername . rand(100, 999);
        }
    } while ($exists > 0);


    $defaultPassword = password_hash('12345', PASSWORD_DEFAULT);

  
    $sql = "INSERT INTO user_tbl (username, password, firstName, lastName, email_address, mobile_number)
            VALUES (:username, :password, :firstName, :lastName, :email, :mobile)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([
        ':username' => $username,
        ':password' => $defaultPassword,
        ':firstName' => $firstName,
        ':lastName' => $lastName,
        ':email' => $email,
        ':mobile' => $mobile
    ]);


    $user_id = $conn->lastInsertId();
    $user_name = "$firstName $lastName";

    echo json_encode([
        'success' => true,
        'user_id' => $user_id,
        'user_name' => $user_name
    ]);

} catch (PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
