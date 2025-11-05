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
                        <h1 class="mt-4">Payment Management</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Payment List</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-money-bill-wave me-1"></i>
                                Payment Records
                            </div>

                            <div class="card-body">
                                <?php
                                    // ✅ Fetch all payments dynamically
                                    $sql = "SELECT * FROM payment_tbl ORDER BY payment_date DESC";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                ?>

                                <?php if (!empty($payments)): ?>
                                <table id="datatablesSimple" class="table table-bordered table-striped align-middle text-center">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($payments[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <?php foreach (array_keys($payments[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php foreach ($payments as $pay): ?>
                                            <tr>
                                                <?php foreach ($pay as $key => $value): ?>
                                                    <td>
                                                        <?php if ($key === 'amount_paid'): ?>
                                                            ₱<?= number_format($value, 2) ?>
                                                        <?php else: ?>
                                                            <?= htmlspecialchars($value) ?>
                                                        <?php endif; ?>
                                                    </td>
                                                <?php endforeach; ?>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                    <p class="text-center mt-3">No payment records found.</p>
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
