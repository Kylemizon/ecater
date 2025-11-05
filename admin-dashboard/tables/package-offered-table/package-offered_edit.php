<?php
include '../../dbcon.php';
$message = "";

session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}

// Fetch all packages for selection
$packageSql = "SELECT package_id, package_name FROM package_details_tbl ORDER BY package_name ASC";
$packageStmt = $conn->prepare($packageSql);
$packageStmt->execute();
$packages = $packageStmt->fetchAll(PDO::FETCH_ASSOC);

// Determine which package is being edited
$edit_package_id = $_GET['package_id'] ?? null;

if ($edit_package_id) {
    // Fetch all menus
    $menuSql = "SELECT menu_id, menu_name, category, price FROM menu_tbl ORDER BY menu_name ASC";
    $menuStmt = $conn->prepare($menuSql);
    $menuStmt->execute();
    $menus = $menuStmt->fetchAll(PDO::FETCH_ASSOC);

    // Fetch currently assigned menus for this package
    $assignedSql = "SELECT menu_id FROM package_offered_tbl WHERE package_id = :package_id";
    $assignedStmt = $conn->prepare($assignedSql);
    $assignedStmt->execute([':package_id' => $edit_package_id]);
    $assignedMenus = $assignedStmt->fetchAll(PDO::FETCH_COLUMN);
}

// Handle form submission
if (isset($_POST['updateOffer'])) {
    $package_id = $_POST['package_id'];
    $selectedMenus = $_POST['menus'] ?? [];

    if (!empty($package_id)) {
        try {
            // Remove existing links
            $deleteSql = "DELETE FROM package_offered_tbl WHERE package_id = :package_id";
            $deleteStmt = $conn->prepare($deleteSql);
            $deleteStmt->execute([':package_id' => $package_id]);

            // Insert new links
            if (!empty($selectedMenus)) {
                $insertSql = "INSERT INTO package_offered_tbl (package_id, menu_id) VALUES (:package_id, :menu_id)";
                $insertStmt = $conn->prepare($insertSql);

                foreach ($selectedMenus as $menu_id) {
                    $insertStmt->execute([
                        ':package_id' => $package_id,
                        ':menu_id' => $menu_id
                    ]);
                }
            }

            $message = "<div class='alert alert-success'>Package menus updated successfully!</div>";
            // Refresh assigned menus
            $assignedMenus = $selectedMenus;
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>Please select a package.</div>";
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
                <h1 class="mt-4">Edit Package Menus</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Menus for a Package</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-8">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                                <i class="fas fa-edit me-1"></i> Edit Package Menu Assignment
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>

                                <form action="package-offered_edit.php?package_id=<?= $edit_package_id ?>" method="post">
                                    <label>Select Package</label>
                                    <select name="package_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled <?= !$edit_package_id ? 'selected' : ''; ?>>Choose a package...</option>
                                        <?php foreach ($packages as $pkg): ?>
                                            <option value="<?= $pkg['package_id']; ?>" <?= $pkg['package_id'] == $edit_package_id ? 'selected' : ''; ?>>
                                                <?= htmlspecialchars($pkg['package_name']); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <?php if ($edit_package_id): ?>
                                        <label>Select Menus to Include</label>
                                        <div class="border rounded p-3 mb-3" style="max-height: 250px; overflow-y: auto;">
                                            <?php foreach ($menus as $menu): ?>
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" 
                                                           name="menus[]" value="<?= $menu['menu_id']; ?>" 
                                                           id="menu<?= $menu['menu_id']; ?>"
                                                           <?= in_array($menu['menu_id'], $assignedMenus) ? 'checked' : ''; ?>>
                                                    <label class="form-check-label" for="menu<?= $menu['menu_id']; ?>">
                                                        <?= htmlspecialchars($menu['menu_name']); ?> 
                                                        — <?= htmlspecialchars($menu['category']); ?> 
                                                        (₱<?= number_format($menu['price'], 2); ?>)
                                                    </label>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <input type="submit" name="updateOffer" value="Update Menus" 
                                               class="form-control form-control-sm btn btn-success mb-2">
                                    <?php else: ?>
                                        <p class="text-muted">Please select a package to edit its menus.</p>
                                    <?php endif; ?>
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
