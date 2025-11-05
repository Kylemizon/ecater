<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$item = null;
$error = "";

if (isset($_GET['item_id'])) {
    $item_id = $_GET['item_id'];

    $sql = 'SELECT * FROM catering_items_tbl WHERE item_id = :item_id';
    $data = ['item_id' => $item_id];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $item = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$item) {
            header('Location: catering-item.php?error=notfound');
            exit;
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

if (isset($_POST['updateItem'])) {
    $item_id = $_POST['item_id'];
    $item_name = trim($_POST['item_name']);
    $item_category = trim($_POST['item_category']);
    $item_description = trim($_POST['item_description']);
    $quantity = trim($_POST['quantity']);
    $unit = trim($_POST['unit']);
    $item_status = $_POST['item_status'];

    if (!empty($item_name) && !empty($item_category) && !empty($quantity)) {
        $sql = 'UPDATE catering_items_tbl 
                SET item_name = :item_name,
                    item_category = :item_category,
                    item_description = :item_description,
                    quantity = :quantity,
                    unit = :unit,
                    item_status = :item_status
                WHERE item_id = :item_id';

        $data = [
            'item_name' => $item_name,
            'item_category' => $item_category,
            'item_description' => $item_description,
            'quantity' => $quantity,
            'unit' => $unit,
            'item_status' => $item_status,
            'item_id' => $item_id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            header('Location: catering-item.php?updated=success');
            exit;
        } catch (PDOException $e) {
            die("Error updating: " . $e->getMessage());
        }
    } else {
        $error = "You must fill in all required fields!";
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
                <h1 class="mt-4">Edit Catering Item</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Item Information</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-utensils me-1"></i> Update Catering Item
                            </div>
                            <div class="card-body">
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                                <?php endif; ?>

                                <?php if ($item): ?>
                                <form action="catering-item_edit.php?item_id=<?= $item['item_id'] ?>" method="post">
                                    <input type="hidden" name="item_id" value="<?= $item['item_id']; ?>">

                                    <input type="text" name="item_name" placeholder="Item Name" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($item['item_name']); ?>" required>

                                    <input type="text" name="item_category" placeholder="Category" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($item['item_category']); ?>" required>

                                    <textarea name="item_description" placeholder="Description" 
                                              class="form-control form-control-sm mb-3"><?= htmlspecialchars($item['item_description']); ?></textarea>

                                    <input type="number" name="quantity" placeholder="Quantity" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($item['quantity']); ?>" required>

                                    <input type="text" name="unit" placeholder="Unit (e.g. pcs, sets)" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($item['unit']); ?>">

                                    <select name="item_status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available" <?= ($item['item_status'] === 'Available') ? 'selected' : '' ?>>Available</option>
                                        <option value="In Use" <?= ($item['item_status'] === 'In Use') ? 'selected' : '' ?>>In Use</option>
                                        <option value="Damaged" <?= ($item['item_status'] === 'Damaged') ? 'selected' : '' ?>>Damaged</option>
                                        <option value="Out of Stock" <?= ($item['item_status'] === 'Out of Stock') ? 'selected' : '' ?>>Out of Stock</option>
                                    </select>

                                    <input type="submit" name="updateItem" value="Update Item" 
                                           class="form-control form-control-sm btn btn-success mb-2">
                                </form>
                                <?php endif; ?>

                                <a href="catering_items_list.php" class="btn btn-secondary form-control form-control-sm">
                                    <i class="fas fa-arrow-left"></i> Back
                                </a>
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
