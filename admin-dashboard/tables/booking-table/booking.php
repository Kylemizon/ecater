<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">

<?php include 'include/head.php'; ?>

<body class="sb-nav-fixed">

<?php include 'include/nav.php'; ?>

<div id="layoutSidenav">
    <?php include 'include/sidebar.php'; ?>
    <?php if (isset($_GET['msg'])): ?>
    <div class="alert alert-success alert-dismissible fade show mt-2" role="alert">
        <?= htmlspecialchars($_GET['msg']) ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <?php elseif (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show mt-2" role="alert">
            <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">
                <h1 class="mt-4">Booking Management</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Booking List</li>
                </ol>

                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Booking List
                        <a href="booking_add.php" class="btn btn-sm btn-success float-end">
                            <i class="fas fa-plus-circle me-1"></i> Add Booking
                        </a>
                    </div>

                    <div class="card-body">
                        <?php 
                            $sql = "SELECT b.booking_id, 
                                        u.firstName,
                                        u.lastName, 
                                        e.event_name, 
                                        p.package_name,
                                        el.location_name, 
                                        b.event_date, 
                                        b.status, 
                                        b.created_at
                                    FROM booking_tbl b
                                    INNER JOIN user_tbl u ON b.user_id = u.user_id
                                    INNER JOIN event_tbl e ON b.event_id = e.event_id
                                    INNER JOIN package_details_tbl p ON b.package_details_id = p.package_id
                                    INNER JOIN event_location_tbl el ON b.location_id = el.location_id
                                    ORDER BY b.booking_id DESC";

                            $stmt = $conn->prepare($sql);
                            $stmt->execute();
                            $bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);
                        ?>

                        <?php if (!empty($bookings)): ?>
                            <table id="datatablesSimple" class="table table-bordered table-striped align-middle text-center">
                                <thead>
                                    <tr>
                                        <?php foreach (array_keys($bookings[0]) as $column): ?>
                                            <?php if ($column === 'booking_id') continue; ?>
                                            <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                        <?php endforeach; ?>
                                        <th>Actions</th>
                                        <th>Actions</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>                      
                                
                                <tbody>
                                    <?php foreach ($bookings as $b): ?>
                                        <tr>
                                            <?php foreach ($b as $key => $value): ?>
                                                <?php if ($key === 'booking_id') continue; ?>

                                                <?php if ($key === 'status'): ?>
                                                    <td>
                                                        <?php if ($value === 'Pending'): ?>
                                                            <span class="badge bg-warning text-dark"><?= htmlspecialchars($value) ?></span>
                                                        <?php elseif ($value === 'Confirmed'): ?>
                                                            <span class="badge bg-success"><?= htmlspecialchars($value) ?></span>
                                                        <?php else: ?>
                                                            <span class="badge bg-danger"><?= htmlspecialchars($value) ?></span>
                                                        <?php endif; ?>
                                                    </td>
                                                <?php else: ?>
                                                    <td><?= htmlspecialchars($value) ?></td>
                                                <?php endif; ?>
                                            <?php endforeach; ?>
                                  
                                            <td>
                                                <a href="booking_edit.php?booking_id=<?= $b['booking_id'] ?>" 
                                                   class="btn btn-sm btn-primary mb-1">
                                                   <i class="fas fa-edit"></i> Edit
                                                </a>

                                                <a href="booking_delete.php?booking_id=<?= $b['booking_id'] ?>" 
                                                   onclick="return confirm('Are you sure you want to delete this booking?')" 
                                                   class="btn btn-sm btn-danger mb-1">
                                                   <i class="fas fa-trash"></i> Delete
                                                </a>
                                            </td>
                                            <td>
                                                <?php if ($b['status'] === 'Pending'): ?>
                                                    <a href="confirm_booking.php?booking_id=<?= $b['booking_id'] ?>" 
                                                       class="btn btn-sm btn-success mb-1"
                                                       onclick="return confirm('Confirm this booking?')">
                                                       <i class="fas fa-check-circle"></i> Confirm
                                                    </a>
                                                <?php endif; ?>
                                            </td>

                                            <td>
                                                <?php if ($b['status'] === 'Pending' || $b['status'] === 'Confirmed'): ?>
                                                    <a href="cancel_booking.php?booking_id=<?= $b['booking_id'] ?>" 
                                                       class="btn btn-sm btn-warning mb-1"
                                                       onclick="return confirm('Cancel this booking?')">
                                                       <i class="fas fa-times-circle"></i> Cancel
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <p class="text-center mt-3">No booking records found.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </main>

        <?php include 'include/footer.php'; ?>
    </div>
</div>

</body>
</html>
