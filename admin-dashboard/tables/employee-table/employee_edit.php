<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$employee = null;
$error = "";

if (isset($_GET['employee_id'])) {
    $employee_id = $_GET['employee_id'];
    $sql = 'SELECT * FROM employee_tbl WHERE employee_id = :employee_id';
    $data = ['employee_id' => $employee_id];

    try {
        $stmt = $conn->prepare($sql);
        $stmt->execute($data);
        $employee = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$employee) {
            header('Location: employee_list.php?error=notfound');
            exit;
        }
    } catch (PDOException $e) {
        die("Database Error: " . $e->getMessage());
    }
}

if (isset($_POST['updateEmployee'])) {
    $employee_id = $_POST['employee_id'];
    $firstName = trim($_POST['firstName']);
    $middleName = trim($_POST['middleName']);
    $lastName = trim($_POST['lastName']);
    $role = trim($_POST['role']);
    $contact_number = trim($_POST['contact_number']);
    $email_address = trim($_POST['email_address']);
    $status = $_POST['status'];

    if (!empty($firstName) && !empty($lastName) && !empty($role) && !empty($email_address)) {
        $sql = 'UPDATE employee_tbl 
                SET firstName = :firstName,
                    middleName = :middleName,
                    lastName = :lastName,
                    role = :role,
                    contact_number = :contact_number,
                    email_address = :email_address,
                    status = :status
                WHERE employee_id = :employee_id';

        $data = [
            'firstName' => $firstName,
            'middleName' => $middleName,
            'lastName' => $lastName,
            'role' => $role,
            'contact_number' => $contact_number,
            'email_address' => $email_address,
            'status' => $status,
            'employee_id' => $employee_id
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            header('Location: employee.php?updated=success');
            exit;
        } catch (PDOException $e) {
            $error = "Error updating record: " . $e->getMessage();
        }
    } else {
        $error = "Please fill in all required fields!";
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
                <h1 class="mt-4">Edit Employee</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Update Employee Information</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-user-edit me-1"></i> Edit Employee Record
                            </div>
                            <div class="card-body">
                                <?php if (!empty($error)): ?>
                                    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
                                <?php endif; ?>

                                <?php if ($employee): ?>
                                <form action="employee_edit.php?employee_id=<?= $employee['employee_id'] ?>" method="post">
                                    <input type="hidden" name="employee_id" value="<?= $employee['employee_id']; ?>">

                                    <input type="text" name="firstName" placeholder="First Name" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($employee['firstName']); ?>" required>

                                    <input type="text" name="middleName" placeholder="Middle Name" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($employee['middleName']); ?>">

                                    <input type="text" name="lastName" placeholder="Last Name" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($employee['lastName']); ?>" required>

                                    <input type="text" name="role" placeholder="Role" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($employee['role']); ?>" required>

                                    <input type="text" name="contact_number" placeholder="Contact Number" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($employee['contact_number']); ?>">

                                    <input type="email" name="email_address" placeholder="Email Address" 
                                           class="form-control form-control-sm mb-3" 
                                           value="<?= htmlspecialchars($employee['email_address']); ?>" required>

                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available" <?= ($employee['status'] === 'Available') ? 'selected' : '' ?>>Available</option>
                                        <option value="Unavailable" <?= ($employee['status'] === 'Unavailable') ? 'selected' : '' ?>>Unavailable</option>
                                    </select>

                                    <input type="submit" name="updateEmployee" value="Update Employee" 
                                           class="form-control form-control-sm btn btn-success mb-2">
                                </form>
                                <?php endif; ?>

                                <a href="employee.php" class="btn btn-secondary form-control form-control-sm">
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
