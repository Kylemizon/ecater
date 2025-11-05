<?php
include '../../dbcon.php';
$message = "";
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
if (isset($_POST['addBooking'])) {
    $user_id = $_POST['user_id'] ?? null;
    $location_id = $_POST['location_id'] ?? null;
    $event_id = $_POST['event_id'] ?? null;
    $package_details_id = $_POST['package_details_id'] ?? null;
    $event_date = $_POST['event_date'] ?? null;

   if ($user_id && $event_id && $package_details_id && $event_date && $location_id) {
    $sql = "INSERT INTO booking_tbl (user_id, location_id, event_id, package_details_id, event_date)
            VALUES (:user_id, :location_id, :event_id, :package_details_id, :event_date)";
    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':location_id' => $location_id,
            ':event_id' => $event_id,
            ':package_details_id' => $package_details_id,
            ':event_date' => $event_date
        ]);
        $message = "<div class='alert alert-success'>New booking successfully added!</div>";
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Error: " . htmlspecialchars($e->getMessage()) . "</div>";
    }
    } else {
        $message = "<div class='alert alert-warning'>All fields are required.</div>";
    }

}
    $sql = "SELECT user_id, CONCAT(firstName, ' ', lastName) AS user_name 
            FROM user_tbl 
            ORDER BY user_name ASC";
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $sqlLocation = "SELECT location_id,location_name FROM event_location_tbl";
    $stmtLocation = $conn->prepare($sqlLocation);
    $stmtLocation->execute();
    
    $eventLocation = $stmtLocation->fetchAll(PDO:: FETCH_ASSOC);
    $events = $conn->query("SELECT event_id, event_name FROM event_tbl ORDER BY event_name ASC")->fetchAll(PDO::FETCH_ASSOC);
    $packages = $conn->query("SELECT package_id, package_name FROM package_details_tbl ORDER BY package_name ASC")->fetchAll(PDO::FETCH_ASSOC);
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
                <h1 class="mt-4">Add Booking</h1>
                <ol class="breadcrumb mb-4"><li class="breadcrumb-item active">Create New Booking</li></ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-success text-white"><i class="fas fa-plus-circle me-1"></i> Add Booking</div>
                            <div class="card-body">
                                <?= $message ?>

                                <form method="post" action="booking_add.php">
                                    <label class="form-label fw-bold">Customer</label>
                                    <select name="user_id" id="userSelect" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Customer</option>
                                        <?php foreach ($users as $u): ?>
                                            <option value="<?= $u['user_id'] ?>">
                                                <?= htmlspecialchars($u['user_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                        <option value="others">Add New Customer</option>
                                    </select>

                                    <?php include 'user_modal.php';?>

                                    <label class="form-label fw-bold">Event Venue</label>
                                    <select name="location_id" id="locationSelect" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Venue</option>
                                        <?php foreach ($eventLocation as $venue): ?>
                                            <option value="<?= $venue['location_id'] ?>"><?= htmlspecialchars($venue['location_name']) ?></option>
                                        <?php endforeach; ?>
                                        <option value="others">Others</option>
                                    </select>

                                    <?php include 'modal.php';?>

                                    <label class="form-label fw-bold">Event</label>
                                    <select name="event_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Location</option>
                                        <?php foreach ($events as $e): ?>
                                            <option value="<?= $e['event_id'] ?>"><?= htmlspecialchars($e['event_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label class="form-label fw-bold">Package</label>
                                    <select name="package_details_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Package</option>
                                        <?php foreach ($packages as $p): ?>
                                            <option value="<?= $p['package_id'] ?>"><?= htmlspecialchars($p['package_name']) ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <label class="form-label fw-bold">Event Date</label>
                                    <input type="date" name="event_date" class="form-control form-control-sm mb-3" required>

                                    <input type="submit" name="addBooking" value="Add Booking" class="btn btn-success form-control form-control-sm mb-2">
                                    <a href="booking.php" class="btn btn-primary form-control form-control-sm">
                                        <i class="fas fa-arrow-left"></i> Back
                                    </a>
                                </form>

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
