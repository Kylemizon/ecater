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
                    <li class="breadcrumb-item active">Package Offered List</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-link me-1"></i> Packages and Their Menus
                        <a href="package-offered_add.php" class="btn btn-sm btn-success float-end">
                            <i class="fas fa-plus me-1"></i> Add New Offer
                        </a>
                    </div>

                    <div class="card-body">
                        <?php 
                            $sql = "SELECT 
                                        po.package_offered_id,                             
                                        pd.package_name,
                                        pd.status AS package_status,
                                        m.menu_id,
                                        m.menu_name,
                                        m.category,
                                        m.price AS menu_price
                                    FROM package_offered_tbl po
                                    JOIN package_details_tbl pd ON po.package_id = pd.package_id
                                    JOIN menu_tbl m ON po.menu_id = m.menu_id
                                    ORDER BY pd.package_name ASC, m.menu_name ASC";

                            $stmt = $conn->prepare($sql);
                            $stmt->execute();
                            $records = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                        ?>

                        <?php if (!empty($records)): ?>
                        <table id="datatablesSimple" class="table table-bordered table-striped">
                            <thead class="table-light">
                                 <tr>
                                    <?php foreach (array_keys($records[0]) as $column): ?>
                                        <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                    <?php endforeach; ?>
                                    <th>Actions</th>
                                </tr>
                            </thead>        
                            <tbody>
                                <?php foreach ($records as $row): ?>
                                    <tr>
                                      <?php foreach ($row as $key => $value): ?>
                                            <td><?= htmlspecialchars($value) ?></td>
                                        <?php endforeach; ?>                                                                                
                                        </td> 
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
                            <p class="text-center mt-3">No package-offered records found.</p>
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
