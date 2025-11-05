<?php 

    include '../../dbcon.php';

if (isset($_GET['assignment_id'])) {
    $assignment_id = $_GET['assignment_id'];

    $sql = 'DELETE FROM event_assignment_tbl WHERE assignment_id = :assignment_id';
    $data = [
        'assignment_id' => $assignment_id
    ];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        header('Location: event-assign.php');
        exit();
    } catch (PDOException $e) {
        echo "Error deleting record: " . $e->getMessage();
    }
}
?>
