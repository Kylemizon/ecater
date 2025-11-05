<?php

include '../admin-dashboard/dbcon.php';



$action = $_GET['action'] ?? $_POST['action'] ?? '';

// ✅ Get Events
if ($action === 'get_events') {
    $stmt = $conn->prepare("SELECT event_id, event_name, max_guests 
                           FROM event_tbl 
                           WHERE status = 'Available' 
                           ORDER BY event_name");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ✅ Get Packages
if ($action === 'get_packages') {
    $stmt = $conn->prepare("SELECT package_id, package_name, package_description,price 
                           FROM package_details_tbl 
                           WHERE status='Available' 
                           ORDER BY package_name");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ✅ Get Locations (Venues)
if ($action === 'get_locations') {
    $stmt = $conn->prepare("SELECT location_id, location_name, city 
                           FROM event_location_tbl 
                           WHERE status='Available'
                           ORDER BY location_name");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ✅ Get Menus (Used for Catering Only / Both)
if ($action === 'get_menus') {
    $stmt = $conn->prepare("SELECT menu_id, menu_name, price, category 
                           FROM menu_tbl 
                           WHERE status='Available' 
                           ORDER BY category, menu_name");
    $stmt->execute();
    echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
    exit;
}

// ✅ Get Package Details (HTML Modal)
if ($action === 'get_package_details' && isset($_GET['package_id'])) {
    $package_id = (int)$_GET['package_id'];

    // Package Info
    $pstmt = $conn->prepare("SELECT package_name, package_description, price 
                            FROM package_details_tbl 
                            WHERE package_id = ?");
    $pstmt->execute([$package_id]);
    $pkg = $pstmt->fetch(PDO::FETCH_ASSOC);

    if (!$pkg) {
        echo "<div class='text-danger'>Package not found.</div>";
        exit;
    }

    // Included Menus (with image)
    $mstmt = $conn->prepare("
        SELECT m.menu_name, m.price, m.image_path
        FROM package_offered_tbl pm 
        JOIN menu_tbl m ON pm.menu_id = m.menu_id 
        WHERE pm.package_id = ?
    ");
    $mstmt->execute([$package_id]);
    $menus = $mstmt->fetchAll(PDO::FETCH_ASSOC);

    ob_start();
    ?>
    <h5><?= htmlspecialchars($pkg['package_name']); ?> — ₱<?= number_format($pkg['price'],2) ?></h5>
    <p><?= nl2br(htmlspecialchars($pkg['package_description'])); ?></p>

    <h6>Included Menus</h6>
    <ul class="list-unstyled">
        <?php foreach($menus as $m): ?>
            <li class="d-flex align-items-center mb-2">
                <img src="../admin-dashboard/tables/<?= htmlspecialchars($m['image_path']); ?>" 
                     alt="<?= htmlspecialchars($m['menu_name']); ?>"
                     style="width:50px;height:50px;object-fit:cover;border-radius:6px;margin-right:10px;">
                <span><?= htmlspecialchars($m['menu_name']); ?> — ₱<?= number_format($m['price'],2) ?></span>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php
    echo ob_get_clean();
    exit;
}


// ✅ Get Unavailable Dates (Prevent Double Booking)
if ($action === 'get_unavailable_dates' && isset($_GET['location_id'])) {
    $location_id = (int)$_GET['location_id'];

    $stmt = $conn->prepare("
        SELECT DISTINCT DATE(event_date) AS d 
        FROM booking_tbl 
        WHERE location_id = ? 
        AND status IN ('Pending', 'Confirmed')
    ");
    $stmt->execute([$location_id]);

    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $dates = array_column($rows, 'd');

    echo json_encode($dates);
    exit;
}

// ✅ Default Empty Response
echo json_encode([]);
exit;
