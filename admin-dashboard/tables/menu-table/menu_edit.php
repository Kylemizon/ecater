<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$menu = null;
$error = "";

if (isset($_GET['menu_id'])) {
    $menu_id = $_GET['menu_id'];

    $sql = 'SELECT * FROM menu_tbl WHERE menu_id = :menu_id';
    $data = ['menu_id' => $menu_id];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $menu = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$menu) {
            header('Location: menu.php?error=notfound');
            exit;
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

if (isset($_POST['updateMenu'])) {
    $menu_id = $_POST['menu_id'];
    $menu_name = trim($_POST['menu_name']);
    $menu_description = trim($_POST['menu_description']);
    $category = trim($_POST['category']);
    $price = trim($_POST['price']);
    $status = $_POST['status'];

   
    $image_path = $menu['image_path'];


    if (!empty($_FILES['image_path']['name'])) {
        $target_dir = "../images/menu/"; 
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true); 
        }

        $file_name = basename($_FILES["image_path"]["name"]);
        $target_file = $target_dir . $file_name;
        $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];
        if (in_array($imageFileType, $allowed_types)) {
            if (move_uploaded_file($_FILES["image_path"]["tmp_name"], $target_file)) {
              
                if (!empty($menu['image_path']) && file_exists("../../../" . $menu['image_path'])) {
                    unlink("../../../" . $menu['image_path']);
                }    
                $image_path = "images/menu/" . $file_name;
            } else {
                $error = "Error uploading image file. Please check folder permissions.";
            }
        } else {
            $error = "Invalid image format. Allowed: JPG, PNG, GIF.";
        }
    }

    if (empty($error) && !empty($menu_name) && !empty($category) && !empty($price)) {
        $sql = 'UPDATE menu_tbl 
                SET menu_name = :menu_name,
                    menu_description = :menu_description,
                    category = :category,
                    price = :price,
                    image_path = :image_path,
                    status = :status
                WHERE menu_id = :menu_id';

        $data = [
            ':menu_name' => $menu_name,
            ':menu_description' => $menu_description,
            ':category' => $category,
            ':price' => $price,
            ':image_path' => $image_path,
            ':status' => $status,
            ':menu_id' => $menu_id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            header('Location: menu.php?updated=success');
            exit;
        } catch (PDOException $e) {
            die("Error updating: " . $e->getMessage());
        }
    } else {
        if (empty($error)) {
            $error = "You must fill in all required fields!";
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
                <h1 class="mt-4">Edit Menu Item</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Menu Information</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-utensils me-1"></i> Update Menu Item
                            </div>
                            <div class="card-body">
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                                <?php endif; ?>

                                <?php if ($menu): ?>
                                <form action="menu_edit.php?menu_id=<?= $menu['menu_id'] ?>" method="post" enctype="multipart/form-data">
                                    <input type="hidden" name="menu_id" value="<?= $menu['menu_id']; ?>">

                                    <input type="text" name="menu_name" placeholder="Menu Name" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($menu['menu_name']); ?>" required>

                                    <textarea name="menu_description" placeholder="Description" 
                                              class="form-control form-control-sm mb-3"><?= htmlspecialchars($menu['menu_description']); ?></textarea>

                                    <select name="category" class="form-control form-control-sm mb-3" required>
                                        <option value="" disabled>Select Category</option>
                                        <option value="Main Dish" <?= ($menu['category'] === 'Main Dish') ? 'selected' : '' ?>>Main Dish</option>
                                        <option value="Appetizer" <?= ($menu['category'] === 'Appetizer') ? 'selected' : '' ?>>Appetizer</option>
                                        <option value="Dessert" <?= ($menu['category'] === 'Dessert') ? 'selected' : '' ?>>Dessert</option>
                                        <option value="Drink" <?= ($menu['category'] === 'Drink') ? 'selected' : '' ?>>Drink</option>
                                    </select>

                                    <input type="number" step="0.01" name="price" placeholder="Price (₱)" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($menu['price']); ?>" required>

                                    <div class="mb-3">
                                        <label>Current Image:</label><br>
                                        <?php if (!empty($menu['image_path'])): ?>
                                            <img src="../<?= htmlspecialchars($menu['image_path']); ?>" width="100" height="100" class="rounded mb-2 border">
                                        <?php else: ?>
                                            <p class="text-muted">No image uploaded</p>
                                        <?php endif; ?>
                                        <input type="file" name="image_path" class="form-control form-control-sm">
                                    </div>

                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available" <?= ($menu['status'] === 'Available') ? 'selected' : '' ?>>Available</option>
                                        <option value="Unavailable" <?= ($menu['status'] === 'Unavailable') ? 'selected' : '' ?>>Unavailable</option>
                                    </select>

                                    <input type="submit" name="updateMenu" value="Update Menu" 
                                           class="form-control form-control-sm btn btn-success mb-2">
                                </form>
                                <?php endif; ?>

                                <a href="menu.php" class="btn btn-secondary form-control form-control-sm">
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
