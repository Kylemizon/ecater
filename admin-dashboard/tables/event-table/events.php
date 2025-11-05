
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
    <?php include 'include/head.php';?>
    <body class="sb-nav-fixed">
        <?php include 'include/nav.php';?>
        <div id="layoutSidenav">
            <?php include 'include/sidebar.php';?>
            <div id="layoutSidenav_content">
               <main>
                    <div class="container-fluid px-4">
                        <h1 class="mt-4">Catering Service Management</h1>
                        <ol class="breadcrumb mb-4">
                            <li class="breadcrumb-item active">Events List</li>
                        </ol>

                        <div class="card mb-4">
                            <div class="card-header">
                              <i class="fas fa-champagne-glasses me-1"></i>
                                Event List
                                <a href="events_add.php" class="btn btn-sm btn-success float-end">
                                    <i class="fas fa-user-plus me-1"></i> Add New Event
                                </a>
                            </div>

                            <div class="card-body">
                                <?php 
                                    $sql = 'SELECT * FROM event_tbl';
                                    $stmt = $conn->prepare($sql);
                                    $stmt->execute();
                                    $event = $stmt->fetchAll(PDO::FETCH_ASSOC); 
                                ?>

                                <?php if (!empty($event)): ?>
                                <table id="datatablesSimple" class="table table-bordered table-striped">
                                    <thead>
                                        <tr>
                                            <?php foreach (array_keys($event[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tfoot>
                                        <tr>
                                            <?php foreach (array_keys($event[0]) as $column): ?>
                                                <th><?= htmlspecialchars(ucwords(str_replace('_', ' ', $column))) ?></th>
                                            <?php endforeach; ?>
                                            <th>Actions</th>
                                        </tr>
                                    </tfoot>
                                    <tbody>
                                        <?php foreach ($event as $events): ?>
                                            <tr>
                                             <?php foreach ($events as $key => $value): ?>
                                                <?php if ($key == 'event_image'): ?>
                                                    <?php 
                                                        $imagePath = "../images/" . htmlspecialchars($value);                                                       
                                                        if (!file_exists($imagePath) || empty($value)) {
                                                            $imagePath = "../images/no-image.png";
                                                        }
                                                        ?>
                                                        <td>
                                                            <img src="<?= $imagePath ?>" alt="Event Image" width="80" height="80" class="rounded shadow-sm border">
                                                        </td>
                                                        <?php else: ?>
                                                            <td><?= htmlspecialchars($value) ?></td>
                                                        <?php endif; ?>
                                                    <?php endforeach; ?>

                                                <td>
                                                    <a href="events_edit.php?event_id=<?= $events['event_id'] ?>" 
                                                    class="btn btn-sm btn-primary mb-1">
                                                    <i class="fas fa-edit"></i> Edit
                                                    </a>                                                                                             
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <?php else: ?>
                                    <p class="text-center mt-3">No events records found.</p>
                                <?php endif; ?>
                            </div>
                        </div>

                    </div>
                </main>
                <?php include 'include/footer.php';?>
    </body>
</html>
