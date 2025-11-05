<?php 
include '../../dbcon.php';
$message = "";
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
// Fetch all available packages
$packageSql = "SELECT package_id, package_name FROM package_details_tbl ORDER BY package_name ASC";
$packageStmt = $conn->prepare($packageSql);
$packageStmt->execute();
$packages = $packageStmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch all available menus
$menuSql = "SELECT menu_id, menu_name, category, price, status FROM menu_tbl ORDER BY menu_name ASC";
$menuStmt = $conn->prepare($menuSql);
$menuStmt->execute();
$menus = $menuStmt->fetchAll(PDO::FETCH_ASSOC);

if (isset($_POST['addOffer'])) {
    $package_id = $_POST['package_id'];
    $selectedMenus = $_POST['menus'] ?? [];

    if (!empty($package_id) && !empty($selectedMenus)) {
        try {
            $sql = "INSERT INTO package_offered_tbl (package_id, menu_id) VALUES (:package_id, :menu_id)";
            $stmt = $conn->prepare($sql);

            foreach ($selectedMenus as $menu_id) {
                $stmt->execute([
                    ':package_id' => $package_id,
                    ':menu_id' => $menu_id
                ]);
            }

            $message = "<div class='alert alert-success'>Menus successfully assigned to package!</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please select a package and at least one menu.</div>";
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
                <h1 class="mt-4">Assign Menus to Package</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Add New Package Offer</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-8">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                                <i class="fas fa-link me-1"></i> Package & Menu Assignment
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>

                                <form action="package-offered_add.php" method="post">
                                    <label>Select Package</label>
                                    <select name="package_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Choose a package...</option>
                                        <?php foreach ($packages as $pkg): ?>
                                            <option value="<?= $pkg['package_id']; ?>"><?= htmlspecialchars($pkg['package_name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label>Select Menus to Include</label>
                                    <div class="border rounded p-3 mb-3" style="max-height: 250px; overflow-y: auto;">
                                        <?php foreach ($menus as $menu): ?>
                                            <?php if($menu['status'] === "Available"): ?>                                        
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                        name="menus[]" value="<?= $menu['menu_id']; ?>" 
                                                        id="menu<?= $menu['menu_id']; ?>">
                                                    <label class="form-check-label" for="menu<?= $menu['menu_id']; ?>">
                                                        <?= htmlspecialchars($menu['menu_name']); ?> 
                                                        — <?= htmlspecialchars($menu['category']); ?> 
                                                        (₱<?= number_format($menu['price'], 2); ?>)
                                                        
                                                    </label>
                                                </div>
                                            <?php endif; ?>
                                        <?php endforeach; ?>
                                    </div>

                                    <input type="submit" name="addOffer" value="Assign Menus" 
                                           class="form-control form-control-sm btn btn-success mb-2">
                                </form>

                                <a href="package-offered.php" class="btn btn-primary form-control form-control-sm">
                                    <i class="fas fa-arrow-left"></i> Back to List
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
