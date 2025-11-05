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
    <?php include 'include/head.php';?>
    <body class="sb-nav-fixed">
        <?php include 'include/nav.php';?>
        <div id="layoutSidenav">
            <?php include 'include/sidebar.php';?>
            <div id="layoutSidenav_content">
               <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Catering Service Management</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Employee List</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                              <i class="fas fa-users me-1"></i>
                                Employee List
                                <a href="employee_add.php" class="btn btn-sm btn-success float-end">
                                    <i class="fas fa-user-plus me-1"></i> Add New Employee
                                </a>
                            </div>

                            <div class="card-body">
                                <?php 
                                    $sql = 'SELECT * FROM employee_tbl';
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                                ?>

                                <?php if (!empty($employees)): ?>
                                <table id="datatablesSimple" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($employees[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <?php foreach (array_keys($employees[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php foreach ($employees as $employee): ?>
                                            <tr>
                                                <?php foreach ($employee as $key => $value): ?>
                                                    <td><?= htmlspecialchars($value) ?></td>
                                                <?php endforeach; ?>
                                                <td>
                                                    <a href="employee_edit.php?employee_id=<?= $employee['employee_id'] ?>" 
                                                       class="btn btn-sm btn-primary mb-1">
                                                       <i class="fas fa-edit"></i> Edit
                                                    </a>     
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                    <p class="text-center mt-3">No employee records found.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </main>
                <?php include 'include/footer.php';?>
    </body>
</html>
