<?php 
include '../../dbcon.php';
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
                            <li class="breadcrumb-item active">Catering Menu List</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-utensils me-1"></i> Catering Menu
                                <a href="menu_add.php" class="btn btn-sm btn-success float-end">
                                    <i class="fas fa-plus me-1"></i> Add New Menu
                                </a>
                            </div>

                            <div class="card-body">
                                <?php 
                                    $sql = 'SELECT * FROM menu_tbl';
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $menus = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                                ?>

                                <?php if (!empty($menus)): ?>
                                <table id="datatablesSimple" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($menus[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <?php foreach (array_keys($menus[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php foreach ($menus as $menu): ?>
                                            <tr>
                                                <?php foreach ($menu as $key => $value): ?>
                                                    <?php if ($key === 'image_path'): ?>
                                                        <td>
                                                            <?php if (!empty($value)): ?>
                                                                <img src="../<?= htmlspecialchars($value) ?>" 
                                                                     alt="Menu Image" width="60" height="60" class="rounded">
                                                            <?php else: ?>
                                                                <span class="text-muted">No image</span>
                                                            <?php endif; ?>
                                                        </td>
                                                    <?php elseif ($key === 'price'): ?>
                                                        <td>₱<?= number_format($value, 2) ?></td>
                                                    <?php else: ?>
                                                        <td><?= htmlspecialchars($value) ?></td>
                                                    <?php endif; ?>
                                                <?php endforeach; ?>

                                                <td>
                                                    <a href="menu_edit.php?menu_id=<?= $menu['menu_id'] ?>" 
                                                       class="btn btn-sm btn-primary mb-1">
                                                       <i class="fas fa-edit"></i> Edit
                                                    </a>                                              
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                    <p class="text-center mt-3">No menu items found.</p>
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
