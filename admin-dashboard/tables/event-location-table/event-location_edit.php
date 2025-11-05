<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$location = null;
$error = "";

if (isset($_GET['location_id'])) {
    $location_id = $_GET['location_id'];
    $sql = 'SELECT * FROM event_location_tbl WHERE location_id = :location_id';
    $data = ['location_id' => $location_id];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $location = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$location) {
            header('Location: event-location.php?error=notfound');
            exit;
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

if (isset($_POST['updateLocation'])) {
    $location_id = $_POST['location_id'];
    $location_name = trim($_POST['location_name']);
    $address_line = trim($_POST['address_line']);
    $barangay = trim($_POST['barangay']);
    $city = trim($_POST['city']);
    $province = trim($_POST['province']);
    $postal_code = trim($_POST['postal_code']);
    $status = trim($_POST['status']);

    if (!empty($location_name) && !empty($address_line)) {
        $sql = 'UPDATE event_location_tbl 
                SET location_name = :location_name,
                    address_line = :address_line,
                    barangay = :barangay,
                    city = :city,
                    province = :province,
                    postal_code = :postal_code,
                    status = :status
                WHERE location_id = :location_id';

        $data = [
            'location_name' => $location_name,
            'address_line' => $address_line,
            'barangay' => $barangay,
            'city' => $city,
            'province' => $province,
            'postal_code' => $postal_code,
            'status' => $status,
            'location_id' => $location_id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            header('Location: event-location.php?updated=success');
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
                <h1 class="mt-4">Edit Event Location</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Location Information</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-edit me-1"></i> Edit Location
                            </div>
                            <div class="card-body">
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                                <?php endif; ?>

                                <?php if ($location): ?>
                                <form action="event-location_edit.php?location_id=<?= $location['location_id'] ?>" method="post">
                                    <input type="hidden" name="location_id" value="<?= $location['location_id']; ?>">

                                    <label for="location_name" class="form-label fw-bold">Location Name</label>
                                    <input type="text" id="location_name" name="location_name" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($location['location_name']); ?>" required>

                                    <label for="address_line" class="form-label fw-bold">Address Line</label>
                                    <input type="text" id="address_line" name="address_line" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($location['address_line']); ?>" required>

                                    <label for="barangay" class="form-label fw-bold">Barangay</label>
                                    <input type="text" id="barangay" name="barangay" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($location['barangay']); ?>">

                                    <label for="city" class="form-label fw-bold">City</label>
                                    <input type="text" id="city" name="city" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($location['city']); ?>">

                                    <label for="province" class="form-label fw-bold">Province</label>
                                    <input type="text" id="province" name="province" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($location['province']); ?>">

                                    <label for="postal_code" class="form-label fw-bold">Postal Code</label>
                                    <input type="text" id="postal_code" name="postal_code" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($location['postal_code']); ?>">

                                    <label for="status" class="form-label fw-bold">Status</label>
                                    <select id="status" name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available" <?= ($location['status'] === 'Available') ? 'selected' : '' ?>>Available</option>
                                        <option value="Unavailable" <?= ($location['status'] === 'Unavailable') ? 'selected' : '' ?>>Unavailable</option>
                                    </select>

                                    <input type="submit" name="updateLocation" value="Update Location" 
                                           class="form-control form-control-sm btn btn-success mb-2">
                                </form>
                                <?php endif; ?>

                                <a href="event-location.php" class="btn btn-secondary form-control form-control-sm">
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
