<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$message = "";

if (isset($_POST['addEvents'])) {
    $eventName = $_POST['eventName'];
    $eventDiscription = $_POST['eventDiscription'];
    $eventGuestCount = $_POST['eventGuestCount'];
    $status = $_POST['status'];  
    $eventImage = $_FILES['eventImage']['name'];
    $tempname = $_FILES['eventImage']['tmp_name'];
    $folder = '../images/' . $eventImage;

    $sql = "INSERT INTO event_tbl (event_name, event_description, max_guests, event_image, status)
            VALUES (:eventName, :eventDiscription, :eventGuestCount, :eventImage, :status)";

    $data = [
        'eventName' => $eventName,
        'eventDiscription' => $eventDiscription,
        'eventGuestCount' => $eventGuestCount,
        'eventImage' => $eventImage,
        'status' => $status
    ];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        if (move_uploaded_file($tempname, $folder)) {
            $message = "<div class='alert alert-success'>Event added successfully with image!</div>";
        } else {
            $message = "<div class='alert alert-warning'>Event added, but image upload failed.</div>";
        }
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
                <h1 class="mt-4">Add Event</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Add New Event</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                               <i class="fas fa-champagne-glasses me-1"></i> Event Registration
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>
                             
                                <form action="events_add.php" method="post" enctype="multipart/form-data">
                                    <input type="text" name="eventName" placeholder="Event Name" class="form-control form-control-sm mb-3" required>
                                    <textarea name="eventDiscription" placeholder="Write Description" class="form-control form-control-sm mb-3" required></textarea>
                                    <input type="number" name="eventGuestCount" placeholder="Max Guests" class="form-control form-control-sm mb-3" required>                   
                                    <input type="file" name="eventImage" class="form-control form-control-sm mb-3" accept="image/*" required>

                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Status</option>
                                        <option value="Active">Active</option>
                                        <option value="Inactive">Inactive</option>
                                    </select>

                                    <input type="submit" name="addEvents" value="Add Event" class="form-control form-control-sm btn btn-success mb-2">
                                </form>

                                <a href="events.php" class="btn btn-primary form-control form-control-sm">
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
