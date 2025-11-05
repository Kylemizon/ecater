<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$message = "";

if (isset($_POST['addMenu'])) {
    $menuName = $_POST['menuName'];
    $menuCategory = $_POST['menuCategory'];
    $menuDescription = $_POST['menuDescription'];
    $menuPrice = $_POST['menuPrice'];
    $menuStatus = $_POST['menuStatus'];

    // Handle image upload
    $image_path = null;
    if (!empty($_FILES['menuImage']['name'])) {
        $target_dir = "images/menu/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_name = basename($_FILES["menuImage"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["menuImage"]["tmp_name"], $target_file)) {
                $image_path = "images/menu/" . $file_name;
            } else {
                $message = "<div class='alert alert-danger'>Error uploading image file.</div>";
            }
        } else {
            $message = "<div class='alert alert-danger'>Invalid image format. Allowed: JPG, PNG, GIF.</div>";
        }
    }

    // Insert data if everything is valid
    if (empty($message)) {
        $sql = "INSERT INTO menu_tbl 
                (menu_name, menu_description, category, price, image_path, status)
                VALUES (:menu_name, :menu_description, :category, :price, :image_path, :status)";
        
        $data = [
            ':menu_name' => $menuName,
            ':menu_description' => $menuDescription,
            ':category' => $menuCategory,
            ':price' => $menuPrice,
            ':image_path' => $image_path,
            ':status' => $menuStatus
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            $message = "<div class='alert alert-success'>Menu item added successfully!</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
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
                <h1 class="mt-4">Add Menu Item</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Add New Menu for Catering Services</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header">
                               <i class="fas fa-utensils me-1"></i> Menu Item Registration
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>
                                
                                <form action="menu_add.php" method="post" enctype="multipart/form-data">
                                    <input type="text" name="menuName" placeholder="Menu Name" class="form-control form-control-sm mb-3" required>

                                    <select name="menuCategory" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Category</option>
                                        <option value="Main Dish">Main Dish</option>
                                        <option value="Appetizer">Appetizer</option>
                                        <option value="Dessert">Dessert</option>
                                        <option value="Drink">Drink</option>
                                    </select>

                                    <textarea name="menuDescription" placeholder="Menu Description" class="form-control form-control-sm mb-3"></textarea>

                                    <input type="number" step="0.01" name="menuPrice" placeholder="Price (₱)" class="form-control form-control-sm mb-3" required>

                                    <input type="file" name="menuImage" class="form-control form-control-sm mb-3" accept="image/*" required>

                                    <select name="menuStatus" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled selected>Select Status</option>
                                        <option value="Available">Available</option>
                                        <option value="Unavailable">Unavailable</option>
                                    </select>

                                    <input type="submit" name="addMenu" value="Add Menu" class="form-control form-control-sm btn btn-success mb-2">
                                </form>

                                <a href="menu.php" class="btn btn-primary form-control form-control-sm">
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
