<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$package = null;
$error = "";

if (isset($_GET['package_id'])) {
    $package_id = $_GET['package_id'];
    $sql = 'SELECT * FROM package_details_tbl WHERE package_id = :package_id';
    $data = ['package_id' => $package_id];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $package = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$package) {
            header('Location: package-details.php?error=notfound');
            exit;
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

if (isset($_POST['updatePackage'])) {
    $package_id = $_POST['package_id'];
    $package_name = trim($_POST['package_name']);
    $package_description = trim($_POST['package_description']);
    $min_persons = trim($_POST['min_persons']);
    $max_persons = trim($_POST['max_persons']);
    $price = trim($_POST['price']);
    $status = $_POST['status'];

    if (!empty($package_name) && !empty($price)) {
        $sql = 'UPDATE package_details_tbl 
                SET package_name = :package_name,
                    package_description = :package_description,
                    min_persons = :min_persons,
                    max_persons = :max_persons,
                    price = :price,
                    status = :status
                WHERE package_id = :package_id';

        $data = [
            'package_name' => $package_name,
            'package_description' => $package_description,
            'min_persons' => $min_persons,
            'max_persons' => $max_persons,
            'price' => $price,
            'status' => $status,
            'package_id' => $package_id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            header('Location: package-details.php?updated=success');
            exit;
        } catch (PDOException $e) {
            $error = "Error updating record: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields!";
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
                <h1 class="mt-4">Edit Package Details</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Package Information</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-edit me-1"></i> Edit Package
                            </div>
                            <div class="card-body">
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                                <?php endif; ?>

                                <?php if ($package): ?>
                                <form action="package-details_edit.php?package_id=<?= $package['package_id'] ?>" method="post">
                                    <input type="hidden" name="package_id" value="<?= $package['package_id']; ?>">

                                    <label>Package Name</label>
                                    <input type="text" name="package_name" class="form-control form-control-sm mb-3"
                                           value="<?= htmlspecialchars($package['package_name']); ?>" required>

                                    <label>Description</label>
                                    <textarea name="package_description" class="form-control form-control-sm mb-3"><?= htmlspecialchars($package['package_description']); ?></textarea>

                                    <label>Minimum Persons</label>
                                    <input type="number" name="min_persons" class="form-control form-control-sm mb-3"
                                           value="<?= htmlspecialchars($package['min_persons']); ?>" required>

                                    <label>Maximum Persons</label>
                                    <input type="number" name="max_persons" class="form-control form-control-sm mb-3"
                                           value="<?= htmlspecialchars($package['max_persons']); ?>" required>

                                    <label>Price (₱)</label>
                                    <input type="number" name="price" step="0.01" class="form-control form-control-sm mb-3"
                                           value="<?= htmlspecialchars($package['price']); ?>" required>

                                    <label>Status</label>
                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available" <?= ($package['status'] === 'Available') ? 'selected' : '' ?>>Available</option>
                                        <option value="Unavailable" <?= ($package['status'] === 'Unavailable') ? 'selected' : '' ?>>Unavailable</option>
                                    </select>

                                    <input type="submit" name="updatePackage" value="Update Package"
                                           class="form-control form-control-sm btn btn-success mb-2">
                                </form>
                                <?php endif; ?>

                                <a href="package-details.php" class="btn btn-secondary form-control form-control-sm">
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
