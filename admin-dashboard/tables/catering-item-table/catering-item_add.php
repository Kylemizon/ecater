<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$message = "";

if (isset($_POST['addItem'])) {
    $itemName = $_POST['itemName'];
    $itemCategory = $_POST['itemCategory'];
    $itemDescription = $_POST['itemDescription'];
    $itemQuantity = $_POST['itemQuantity'];
    $itemUnit = $_POST['itemUnit'];
    $itemStatus = $_POST['itemStatus'];

    $sql = "INSERT INTO catering_items_tbl 
            (item_name, item_category, item_description, quantity, unit, item_status)
            VALUES (:itemName, :itemCategory, :itemDescription, :itemQuantity, :itemUnit, :itemStatus)";
    
    $data = [
        ':itemName' => $itemName,
        ':itemCategory' => $itemCategory,
        ':itemDescription' => $itemDescription,
        ':itemQuantity' => $itemQuantity,
        ':itemUnit' => $itemUnit,
        ':itemStatus' => $itemStatus
    ];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $message = "<div class='alert alert-success'>Item added successfully!</div>";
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
                <h1 class="mt-4">Add Catering Item</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Add New Item for Catering Services</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                               <i class="fas fa-utensils me-1"></i> Catering Item Registration
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>
                                
                                <form action="catering-item_add.php" method="post">
                                    <input type="text" name="itemName" placeholder="Item Name" class="form-control form-control-sm mb-3" required>
                                    
                                    <select name="itemCategory" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Category</option>
                                        <option value="Food">Food</option>
                                        <option value="Utensil">Utensil</option>
                                        <option value="Equipment">Equipment</option>
                                        <option value="Decoration">Decoration</option>
                                    </select>

                                    <textarea name="itemDescription" placeholder="Item Description" class="form-control form-control-sm mb-3"></textarea>
                                    <input type="number" name="itemQuantity" placeholder="Quantity" class="form-control form-control-sm mb-3" required>
                                    
                                    <select name="itemUnit" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Unit</option>
                                        <option value="pcs">Pieces</option>
                                        <option value="sets">Sets</option>
                                        <option value="packs">Packs</option>
                                        <option value="trays">Trays</option>
                                    </select>

                                    <select name="itemStatus" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Status</option>
                                        <option value="Available">Available</option>
                                        <option value="In Use">In Use</option>
                                        <option value="Damaged">Damaged</option>
                                        <option value="Out of Stock">Out of Stock</option>
                                    </select>

                                    <input type="submit" name="addItem" value="Add Item" class="form-control form-control-sm btn btn-success mb-2">
                                </form>

                                <a href="catering-item.php" class="btn btn-primary form-control form-control-sm">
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
