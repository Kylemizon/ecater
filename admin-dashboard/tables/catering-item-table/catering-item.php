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
                            <li class="breadcrumb-item active">Catering Items List</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-utensils me-1"></i> Catering Items
                                <a href="catering-item_add.php" class="btn btn-sm btn-success float-end">
                                    <i class="fas fa-plus me-1"></i> Add New Item
                                </a>
                            </div>

                            <div class="card-body">
                                <?php 
                                    $sql = 'SELECT * FROM catering_items_tbl';
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $items = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                                ?>

                                <?php if (!empty($items)): ?>
                                <table id="datatablesSimple" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($items[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <?php foreach (array_keys($items[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php foreach ($items as $item): ?>
                                            <tr>
                                                <?php foreach ($item as $key => $value): ?>
                                                    <td><?= htmlspecialchars($value) ?></td>
                                                <?php endforeach; ?>

                                                <td>
                                                    <a href="catering-item_edit.php?item_id=<?= $item['item_id'] ?>" 
                                                       class="btn btn-sm btn-primary mb-1">
                                                       <i class="fas fa-edit"></i> Edit
                                                    </a>                                              
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                    <p class="text-center mt-3">No catering items found.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </main>
                <?php include 'include/footer.php';?>
            </div>
        </div>
    </body>
</html>
