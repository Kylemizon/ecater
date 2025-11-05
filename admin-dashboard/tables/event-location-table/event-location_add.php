<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$message = "";

if (isset($_POST['addLocation'])) {
    $location_name = trim($_POST['location_name']);
    $address_line = trim($_POST['address_line']);
    $barangay = trim($_POST['barangay']);
    $city = trim($_POST['city']);
    $province = trim($_POST['province']);
    $postal_code = trim($_POST['postal_code']);
    $status = trim($_POST['status']);

    if (!empty($location_name) && !empty($address_line)) {
        $sql = "INSERT INTO event_location_tbl 
                (location_name, address_line, barangay, city, province, postal_code, status)
                VALUES (:location_name, :address_line, :barangay, :city, :province, :postal_code, :status)";
        
        $data = [
            ':location_name' => $location_name,
            ':address_line' => $address_line,
            ':barangay' => $barangay,
            ':city' => $city,
            ':province' => $province,
            ':postal_code' => $postal_code,
            ':status' => $status
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            $message = "<div class='alert alert-success'>Event location added successfully!</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Please fill in all required fields.</div>";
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
                <h1 class="mt-4">Add Event Location</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Add New Location</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-map-marker-alt me-1"></i> Add Location
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>

                                <form action="event-location_add.php" method="post">
                                    <input type="text" name="location_name" placeholder="Location Name" class="form-control form-control-sm mb-3" required>
                                    <input type="text" name="address_line" placeholder="Address Line" class="form-control form-control-sm mb-3" required>
                                    <input type="text" name="barangay" placeholder="Barangay" class="form-control form-control-sm mb-3">
                                    <input type="text" name="city" placeholder="City" class="form-control form-control-sm mb-3">
                                    <input type="text" name="province" placeholder="Province" class="form-control form-control-sm mb-3">
                                    <input type="text" name="postal_code" placeholder="Postal Code" class="form-control form-control-sm mb-3">
                                    
                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available">Available</option>
                                        <option value="Unavailable">Unavailable</option>
                                    </select>

                                    <input type="submit" name="addLocation" value="Add Location" class="form-control form-control-sm btn btn-success mb-2">
                                </form>

                                <a href="event-location.php" class="btn btn-primary form-control form-control-sm">
                                    <i class="fas fa-arrow-left"></i> Back to Location List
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
