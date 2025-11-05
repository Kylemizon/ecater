<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$event = null;
$error = "";

if (isset($_GET['event_id'])) {
    $event_id = $_GET['event_id'];

    $sql = 'SELECT * FROM event_tbl WHERE event_id = :event_id';
    $data = ['event_id' => $event_id];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $event = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$event) {
            header('Location: events.php?error=notfound');
            exit;
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

if (isset($_POST['updateEvents'])) {
    $event_id = $_POST['event_id'];
    $eventName = trim($_POST['eventName']);
    $eventDiscription = trim($_POST['eventDiscription']);
    $eventGuestCount = trim($_POST['eventGuestCount']);
    $status = $_POST['status'];
    
    // Handle image upload
    $eventImage = $_FILES['eventImage']['name'] ?? '';
    $uploadDir = '../images/';
    $uploadPath = $uploadDir . basename($eventImage);

    // Only update image if a new one was uploaded
    if (!empty($eventImage)) {
        move_uploaded_file($_FILES['eventImage']['tmp_name'], $uploadPath);
    } else {
        $eventImage = $_POST['oldImage']; // keep existing image
    }

    if (!empty($eventName) && !empty($eventDiscription) && !empty($eventGuestCount)) {
        $sql = 'UPDATE event_tbl 
                SET event_name = :eventName,
                    event_description = :eventDiscription,
                    max_guests = :eventGuestCount,
                    event_image = :eventImage,
                    status = :status
                WHERE event_id = :event_id';

        $data = [
            'eventName' => $eventName,
            'eventDiscription' => $eventDiscription,
            'eventGuestCount' => $eventGuestCount,
            'eventImage' => $eventImage,
            'status' => $status,
            'event_id' => $event_id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            header('Location: events.php?updated=success');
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
                <h1 class="mt-4">Edit Event</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Event Information</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-champagne-glasses me-1"></i> Update Event
                            </div>
                            <div class="card-body">
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                                <?php endif; ?>

                                <?php if ($event): ?>
                                <form action="events_edit.php?event_id=<?= $event['event_id'] ?>" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="event_id" value="<?= $event['event_id']; ?>">
                                    <input type="hidden" name="oldImage" value="<?= htmlspecialchars($event['event_image']); ?>">

                                    <input type="text" name="eventName" placeholder="Event Name" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($event['event_name']); ?>" required>

                                    <textarea name="eventDiscription" placeholder="Write Description" 
                                              class="form-control form-control-sm mb-3" required><?= htmlspecialchars($event['event_description']); ?></textarea>

                                    <input type="number" name="eventGuestCount" placeholder="Max Guest" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($event['max_guests']); ?>" required>                   

                                    <div class="mb-3">
                                        <label class="form-label">Current Image:</label><br>
                                        <img id="previewImage" 
                                             src="../images/<?= htmlspecialchars($event['event_image']); ?>" 
                                             alt="Event Image" 
                                             width="120" height="120" 
                                             class="rounded shadow-sm border mb-2">
                                        <input type="file" name="eventImage" class="form-control form-control-sm" 
                                               accept="image/*" onchange="previewNewImage(event)">
                                    </div>

                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available" <?= ($event['status'] === 'Available') ? 'selected' : '' ?>>Available</option>
                                        <option value="Unavailable" <?= ($event['status'] === 'Unavailable') ? 'selected' : '' ?>>Unavailable</option>
                                    </select>

                                    <input type="submit" name="updateEvents" value="Update Event" 
                                           class="form-control form-control-sm btn btn-success mb-2">
                                </form>
                                <?php endif; ?>

                                <a href="events.php" class="btn btn-secondary form-control form-control-sm">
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

<script>
function previewNewImage(event) {
    const preview = document.getElementById('previewImage');
    preview.src = URL.createObjectURL(event.target.files[0]);
}
</script>

</body>
</html>
