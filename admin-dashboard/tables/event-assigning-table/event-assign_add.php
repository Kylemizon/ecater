<?php 
include '../../dbcon.php';

$message = "";
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
if (isset($_POST['addAssignment'])) {
    $booking_id = $_POST['booking_id'];
    $employee_id = $_POST['employee_id'];
    $role_assigned = $_POST['role_assigned'];

    $sql = "INSERT INTO event_assignment_tbl (booking_id, employee_id, role_assigned)
            VALUES (:booking_id, :employee_id, :role_assigned)";

    $data = [
        'booking_id' => $booking_id,
        'employee_id' => $employee_id,
        'role_assigned' => $role_assigned
    ];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $message = "<div class='alert alert-success'>Assignment successfully added!</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'include/head.php'; ?>

<body class="sb-nav-fixed">
<?php include 'include/nav.php'; ?>

<div id="layoutSidenav">
    <?php include 'include/sidebar.php'; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Add Event Assignment</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Add New Assignment</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                               <i class="fas fa-user-plus me-1"></i> Assign Employee to Event
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>

                                <?php                                   
                                    $booking_sql = "SELECT b.booking_id, e.event_name,CONCAT(u.firstName, ' ', u.lastName) AS user_name
                                                    FROM booking_tbl b
                                                    INNER JOIN event_tbl e ON b.event_id = e.event_id
                                                    INNER JOIN user_tbl u ON b.user_id = u.user_id
                                                    ORDER BY e.event_name ASC";
                                    $booking_stmt = $conn->prepare($booking_sql);
                                    $booking_stmt->execute();
                                    $bookings = $booking_stmt->fetchAll(PDO::FETCH_ASSOC);

                                    // Fetch employees
                                  $employee_sql = "SELECT employee_id, CONCAT(firstName, ' ', lastName) AS employee_name 
                                                     FROM employee_tbl 
                                                     ORDER BY firstName ASC";
                                    $employee_stmt = $conn->prepare($employee_sql);
                                    $employee_stmt->execute();
                                    $employees = $employee_stmt->fetchAll(PDO::FETCH_ASSOC);
                                ?>

                                <form action="event-assign_add.php" method="post">
                                    <label for="user_id" class="form-label fw-bold">Select Client</label>
                                    <select name="user_id" id="booking_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Client</option>
                                        <?php foreach ($bookings as $event): ?>
                                            <option value="<?= $event['booking_id'] ?>">
                                                <?= htmlspecialchars($event['user_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label for="booking_id" class="form-label fw-bold">Select Event</label>
                                    <select name="booking_id" id="booking_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Event</option>
                                        <?php foreach ($bookings as $event): ?>
                                            <option value="<?= $event['booking_id'] ?>">
                                                <?= htmlspecialchars($event['event_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label for="employee_id" class="form-label fw-bold">Select Employee</label>
                                    <select name="employee_id" id="employee_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Employee</option>
                                        <?php foreach ($employees as $emp): ?>
                                            <option value="<?= $emp['employee_id'] ?>">
                                                <?= htmlspecialchars($emp['employee_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label for="role_assigned" class="form-label fw-bold">Role Assigned</label>
                                    <input type="text" name="role_assigned" id="role_assigned"
                                           placeholder="e.g., Chef, Waiter, Coordinator" 
                                           class="form-control form-control-sm mb-3" required>

                                    <input type="submit" name="addAssignment" 
                                           value="Add Assignment" 
                                           class="form-control form-control-sm btn btn-success mb-2">

                                    <a href="event-assign.php" 
                                       class="btn btn-primary form-control form-control-sm">
                                       <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include 'include/footer.php'; ?>
    </div>
</div>

</body>
</html>
