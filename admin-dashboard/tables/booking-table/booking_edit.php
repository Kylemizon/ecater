<?php
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}

if (!isset($_GET['booking_id'])) {
    header("Location: booking.php?error=No+booking+ID+provided");
    exit();
}

$booking_id = $_GET['booking_id'];


$sql = "SELECT * FROM booking_tbl WHERE booking_id = :booking_id";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':booking_id', $booking_id, PDO::PARAM_INT);
$stmt->execute();
$booking = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$booking) {
    header("Location: booking.php?error=Booking+not+found");
    exit();
}


$users = $conn->query("SELECT user_id, CONCAT(firstName, ' ', lastName) AS user_name FROM user_tbl ORDER BY user_name")->fetchAll(PDO::FETCH_ASSOC);
$events = $conn->query("SELECT event_id, event_name FROM event_tbl ORDER BY event_name")->fetchAll(PDO::FETCH_ASSOC);
$packages = $conn->query("SELECT package_id, package_name FROM package_details_tbl ORDER BY package_name")->fetchAll(PDO::FETCH_ASSOC);
$eventLocation = $conn->query("SELECT location_id, location_name FROM event_location_tbl ORDER BY location_name")->fetchAll(PDO::FETCH_ASSOC);


$message = "";
if (isset($_POST['updateBooking'])) {
    $user_id = $_POST['user_id'];
    $event_id = $_POST['event_id'];
    $package_details_id = $_POST['package_details_id'];
    $location_id = $_POST['location_id'];
    $event_date = $_POST['event_date'];
    $status = $_POST['status'];

    try {
        $sql = "UPDATE booking_tbl 
                SET user_id = :user_id, 
                    event_id = :event_id, 
                    package_details_id = :package_details_id,
                    location_id = :location_id, 
                    event_date = :event_date, 
                    status = :status
                WHERE booking_id = :booking_id";
        $stmt = $conn->prepare($sql);
        $stmt->execute([
            ':user_id' => $user_id,
            ':event_id' => $event_id,
            ':package_details_id' => $package_details_id,
            ':location_id' => $location_id,
            ':event_date' => $event_date,
            ':status' => $status,
            ':booking_id' => $booking_id
        ]);

        header("Location: booking.php?msg=Booking+updated+successfully");
        exit();
    } catch (PDOException $e) {
        $message = "<div class='alert alert-danger'>Error updating booking: " . htmlspecialchars($e->getMessage()) . "</div>";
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
                <h1 class="mt-4">Edit Booking</h1>
                <ol class="breadcrumb mb-4"><li class="breadcrumb-item active">Update Booking Details</li></ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-edit me-1"></i> Edit Booking
                            </div>
                            <div class="card-body">
                                <?= $message ?>

                                <form method="POST">
                                    <!-- Customer -->
                                    <label class="form-label fw-bold">Customer</label>
                                    <select name="user_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled>Select Customer</option>
                                        <?php foreach ($users as $u): ?>
                                            <option value="<?= $u['user_id'] ?>" <?= $u['user_id'] == $booking['user_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($u['user_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Event -->
                                    <label class="form-label fw-bold">Event</label>
                                    <select name="event_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled>Select Event</option>
                                        <?php foreach ($events as $e): ?>
                                            <option value="<?= $e['event_id'] ?>" <?= $e['event_id'] == $booking['event_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($e['event_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Package -->
                                    <label class="form-label fw-bold">Package</label>
                                    <select name="package_details_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled>Select Package</option>
                                        <?php foreach ($packages as $p): ?>
                                            <option value="<?= $p['package_id'] ?>" <?= $p['package_id'] == $booking['package_details_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($p['package_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Event Venue -->
                                    <label class="form-label fw-bold">Event Venue</label>
                                    <select name="location_id" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled>Select Venue</option>
                                        <?php foreach ($eventLocation as $venue): ?>
                                            <option value="<?= $venue['location_id'] ?>" <?= $venue['location_id'] == $booking['location_id'] ? 'selected' : '' ?>>
                                                <?= htmlspecialchars($venue['location_name']) ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>

                                    <!-- Event Date -->
                                    <label class="form-label fw-bold">Event Date</label>
                                    <input type="date" name="event_date" class="form-control form-control-sm mb-3"
                                           value="<?= htmlspecialchars($booking['event_date']) ?>" required>

                                    <!-- Status -->
                                    <label class="form-label fw-bold">Status</label>
                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Pending" <?= $booking['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                        <option value="Confirmed" <?= $booking['status'] === 'Confirmed' ? 'selected' : '' ?>>Confirmed</option>
                                        <option value="Cancelled" <?= $booking['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                    </select>

                                    <!-- Buttons -->
                                    <input type="submit" name="updateBooking" value="Update Booking" class="btn btn-primary form-control form-control-sm mb-2">
                                    <a href="booking.php" class="btn btn-secondary form-control form-control-sm">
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
