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
                    <li class="breadcrumb-item active">Package Details List</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-box me-1"></i> Package Details
                        <a href="package-details_add.php" class="btn btn-sm btn-success float-end">
                            <i class="fas fa-plus me-1"></i> Add New Package
                        </a>
                    </div>
                    <div class="card-body">
                        <?php 
                            $sql = 'SELECT * FROM package_details_tbl';
                            $stmt = $conn->prepare($sql);
                            $stmt->execute();
                            $packages = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                        ?>

                        <?php if (!empty($packages)): ?>
                        <table id="datatablesSimple" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <?php foreach (array_keys($packages[0]) as $column): ?>
                                        <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                    <?php endforeach; ?>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <tr>
                                    <?php foreach (array_keys($packages[0]) as $column): ?>
                                        <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                    <?php endforeach; ?>
                                    <th>Actions</th>
                                </tr>
                            </tfoot>
                            <tbody>
                                <?php foreach ($packages as $package): ?>
                                    <tr>
                                        <?php foreach ($package as $key => $value): ?>
                                            <?php if ($key === 'price'): ?>
                                                <td>₱<?= number_format($value, 2) ?></td>
                                            <?php else: ?>
                                                <td><?= htmlspecialchars($value) ?></td>
                                            <?php endif; ?>
                                        <?php endforeach; ?>

                                        <td>
                                            <a href="package-details_edit.php?package_id=<?= $package['package_id'] ?>" 
                                               class="btn btn-sm btn-primary mb-1">
                                               <i class="fas fa-edit"></i> Edit
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php else: ?>
                            <p class="text-center mt-3">No package records found.</p>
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
