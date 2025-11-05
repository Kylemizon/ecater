<?php 
include '../../dbcon.php';
$message = "";
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}

if (isset($_POST['addPackage'])) {
    $packageName = $_POST['packageName'];
    $packageDescription = $_POST['packageDescription'];
    $minPersons = $_POST['minPersons'];
    $maxPersons = $_POST['maxPersons'];
    $price = $_POST['price'];
    $status = $_POST['status'];

    $sql = "INSERT INTO package_details_tbl 
            (package_name, package_description, min_persons, max_persons, price, status)
            VALUES (:packageName, :packageDescription, :minPersons, :maxPersons, :price, :status)";

    $data = [
        ':packageName' => $packageName,
        ':packageDescription' => $packageDescription,
        ':minPersons' => $minPersons,
        ':maxPersons' => $maxPersons,
        ':price' => $price,
        ':status' => $status
    ];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $message = "<div class='alert alert-success'>Package added successfully!</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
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
                <h1 class="mt-4">Add Package Details</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Add New Package</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                               <i class="fas fa-box me-1"></i> Package Registration
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>

                                <form action="package-details_add.php" method="post">
                                    <label>Package Name</label>
                                    <input type="text" name="packageName" class="form-control form-control-sm mb-3" required>

                                    <label>Description</label>
                                    <textarea name="packageDescription" class="form-control form-control-sm mb-3"></textarea>

                                    <label>Minimum Persons</label>
                                    <input type="number" name="minPersons" class="form-control form-control-sm mb-3" required>

                                    <label>Maximum Persons</label>
                                    <input type="number" name="maxPersons" class="form-control form-control-sm mb-3" required>

                                    <label>Price (₱)</label>
                                    <input type="number" name="price" step="0.01" class="form-control form-control-sm mb-3" required>

                                    <label>Status</label>
                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available">Available</option>
                                        <option value="Unavailable">Unavailable</option>
                                    </select>

                                    <input type="submit" name="addPackage" value="Add Package" class="form-control form-control-sm btn btn-success mb-2">
                                </form>

                                <a href="package-details.php" class="btn btn-primary form-control form-control-sm">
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
