<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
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
                    <h1 class="mt-4">Catering Service Management</h1>
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item active">Event Assignment List</li>
                    </ol>

                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-users-cog me-1"></i>
                            Event Assignments
                            <a href="event-assign_add.php" class="btn btn-sm btn-success float-end">
                                <i class="fas fa-user-plus me-1"></i> Add New Assignment
                            </a>
                        </div>

                        <div class="card-body">
                            <?php                               
                                $sql = "SELECT ea.assignment_id,CONCAT(u.firstName, ' ', u.lastName) AS user_name,e.event_name,                                           
                                        CONCAT(emp.firstName, ' ', emp.lastName) AS employee_name,ea.role_assigned,ea.date_assigned
                                    FROM event_assignment_tbl ea
                                    INNER JOIN booking_tbl b ON ea.booking_id = b.booking_id
                                    INNER JOIN event_tbl e ON b.event_id = e.event_id
                                    INNER JOIN employee_tbl emp ON ea.employee_id = emp.employee_id
                                    INNER JOIN user_tbl u ON b.user_id = u.user_id
                                    ORDER BY ea.assignment_id DESC;";

                                $stmt = $conn->prepare($sql);
                                $stmt->execute();
                                $assignments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                            ?>

                            <?php if (!empty($assignments)): ?>
                                <table id="datatablesSimple" class="table table-bordered table-striped align-middle text-center">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($assignments[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <?php foreach (array_keys($assignments[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php foreach ($assignments as $row): ?>
                                            <tr>
                                                <?php foreach ($row as $value): ?>
                                                    <td><?= htmlspecialchars($value) ?></td>
                                                <?php endforeach; ?>
                                                <td>
                                                    <a href="event-assign_edit.php?assignment_id=<?= $row['assignment_id'] ?>" 
                                                       class="btn btn-sm btn-primary mb-1">
                                                       <i class="fas fa-edit"></i> Edit
                                                    </a>                                              
                                                    <a href="event-assign_delete.php?assignment_id=<?= $row['assignment_id'] ?>" 
                                                       class="btn btn-sm btn-danger mb-1"
                                                       onclick="return confirm('Are you sure you want to delete this assignment?');">
                                                        <i class="fas fa-trash"></i> Delete
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            <?php else: ?>
                                <p class="text-center mt-3">No assignment records found.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </main>
            <?php include 'include/footer.php'; ?>
        </div>
    </div>
</body>
</html>
