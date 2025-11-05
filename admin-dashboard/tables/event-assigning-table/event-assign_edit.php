<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$assignment = null;
$error = "";
$message = "";

if (isset($_GET['assignment_id'])) {
    $assignment_id = $_GET['assignment_id'];

    $sql = "SELECT 
            ea.assignment_id, 
            ea.booking_id, 
            ea.employee_id, 
            ea.role_assigned, 
            ea.date_assigned,
            e.event_name,
            CONCAT(emp.firstName, ' ', emp.lastName) AS employee_name,
            CONCAT(u.firstName, ' ', u.lastName) AS user_name
        FROM event_assignment_tbl ea
        INNER JOIN booking_tbl b ON ea.booking_id = b.booking_id
        INNER JOIN event_tbl e ON b.event_id = e.event_id
        INNER JOIN employee_tbl emp ON ea.employee_id = emp.employee_id
        INNER JOIN user_tbl u ON b.user_id = u.user_id
        WHERE ea.assignment_id = :assignment_id";


    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute(['assignment_id' => $assignment_id]);
        $assignment = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$assignment) {
            header('Location: event-assign.php?error=notfound');
            exit;
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

if (isset($_POST['updateAssignment'])) {
    $assignment_id = $_POST['assignment_id'];
    $booking_id = $_POST['booking_id'];
    $employee_id = $_POST['employee_id'];
    $role_assigned = trim($_POST['role_assigned']);

    if (!empty($booking_id) && !empty($employee_id) && !empty($role_assigned)) {
        $sql = "UPDATE event_assignment_tbl 
                SET booking_id = :booking_id,
                    employee_id = :employee_id,
                    role_assigned = :role_assigned
                WHERE assignment_id = :assignment_id";

        $data = [
            'booking_id' => $booking_id,
            'employee_id' => $employee_id,
            'role_assigned' => $role_assigned,
            'assignment_id' => $assignment_id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            header('Location: event-assign.php?updated=success');
            exit;
        } catch (PDOException $e) {
            $error = "Error updating: " . $e->getMessage();
        }
    } else {
        $error = "All fields are required!";
    }
}

try {  
    $booking_sql = "SELECT b.booking_id, e.event_name, CONCAT(u.firstName, ' ', u.lastName) AS user_name
                FROM booking_tbl b
                INNER JOIN event_tbl e ON b.event_id = e.event_id
                INNER JOIN user_tbl u ON b.user_id = u.user_id
                ORDER BY e.event_name ASC";

    $employee_sql = "SELECT employee_id, CONCAT(firstName, ' ', lastName) AS employee_name
                    FROM employee_tbl
                    ORDER BY firstName ASC";

    $booking_stmt = $conn->prepare($booking_sql);
    $booking_stmt->execute();
    $bookings = $booking_stmt->fetchAll(PDO::FETCH_ASSOC);

    $employee_stmt = $conn->prepare($employee_sql);
    $employee_stmt->execute();
    $employees = $employee_stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    die("Error fetching dropdown data: " . $e->getMessage());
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
                <h1 class="mt-4">Edit Event Assignment</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Assigned Employee</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-user-edit me-1"></i> Update Assignment
                            </div>
                            <div class="card-body">
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                                <?php endif; ?>

                                <?php if ($assignment): ?>
                                <form action="event-assign_edit.php?assignment_id=<?= $assignment['assignment_id']; ?>" method="post">
                                    <input type="hidden" name="assignment_id" value="<?= htmlspecialchars($assignment['assignment_id']); ?>">

                                    <label for="booking_id" class="form-label fw-bold">Event & Client</label>
                                    <select name="booking_id" id="booking_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled>Select Event & Client</option>
                                        <?php foreach ($bookings as $event): ?>
                                            <option value="<?= $event['booking_id']; ?>" 
                                                <?= ($event['booking_id'] == $assignment['booking_id']) ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($event['event_name'] . ' — ' . $event['user_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Employee -->
                                    <label class="form-label fw-bold">Employee</label>
                                    <select name="employee_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled>Select Employee</option>
                                        <?php foreach ($employees as $emp): ?>
                                            <option value="<?= $emp['employee_id']; ?>" 
                                                <?= ($emp['employee_id'] == $assignment['employee_id']) ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($emp['employee_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Role -->
                                    <label class="form-label fw-bold">Role Assigned</label>
                                    <input type="text" name="role_assigned" 
                                           class="form-control form-control-sm mb-3"
                                           value="<?= htmlspecialchars($assignment['role_assigned']); ?>" required>

                                    <input type="submit" name="updateAssignment" 
                                           value="Update Assignment" 
                                           class="form-control form-control-sm btn btn-success mb-2">

                                    <a href="event-assign.php" 
                                       class="btn btn-secondary form-control form-control-sm">
                                       <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </form>
                                <?php endif; ?>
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
