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
                        <h1 class="mt-4">Feedback Management</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Feedback List</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                                <i class="fas fa-comments me-1"></i>
                                Feedback List
                            </div>

                            <div class="card-body">
                                <?php                                   
                                    $sql = "SELECT * FROM feedback_tbl ORDER BY date_submitted DESC";
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $feedbacks = $stmt->fetchAll(PDO::FETCH_ASSOC);
                                ?>

                                <?php if (!empty($feedbacks)): ?>
                                <table id="datatablesSimple" class="table table-bordered table-striped align-middle text-center">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($feedbacks[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <?php foreach (array_keys($feedbacks[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php foreach ($feedbacks as $fb): ?>
                                            <tr>
                                                <?php foreach ($fb as $key => $value): ?>
                                                    <td>
                                                        <?php if ($key === 'rating'): ?>
                                                            <?php for ($i = 0; $i < $value; $i++): ?>
                                                                ⭐
                                                            <?php endfor; ?>
                                                            (<?= $value ?>/5)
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
                                    <p class="text-center mt-3">No feedback records found.</p>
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
