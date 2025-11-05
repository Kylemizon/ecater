<?php 
include '../../dbcon.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../../logout.php');
    exit;
}
$message = "";

if (isset($_POST['addEmployee'])) {
    $firstName = trim($_POST['firstName']);
    $middleName = trim($_POST['middleName']);
    $lastName = trim($_POST['lastName']);
    $role = trim($_POST['role']);
    $contact_number = trim($_POST['contact_number']);
    $status = trim($_POST['status']);
    $email_address = trim($_POST['email_address']);

    if (!empty($firstName) && !empty($lastName) && !empty($role) && !empty($email_address)) {
        $sql = "INSERT INTO employee_tbl 
                (firstName, middleName, lastName, role, contact_number, status, email_address)
                VALUES (:firstName, :middleName, :lastName, :role, :contact_number, :status, :email_address)";
        
        $data = [
            ':firstName' => $firstName,
            ':middleName' => $middleName,
            ':lastName' => $lastName,
            ':role' => $role,
            ':contact_number' => $contact_number,
            ':status' => $status,
            ':email_address' => $email_address
        ];

        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute($data);
            $message = "<div class='alert alert-success'>Employee added successfully!</div>";
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>Error: " . $e->getMessage() . "</div>";
        }
    } else {
        $message = "<div class='alert alert-danger'>Please fill in all required fields.</div>";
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
                <h1 class="mt-4">Add Employee</h1>
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item active">Employee Registration</li>
                </ol>

                <div class="row d-flex justify-content-center">
                    <div class="col-md-6">
                        <div class="card mb-4 shadow-sm">
                            <div class="card-header bg-primary text-white">
                                <i class="fas fa-user-plus me-1"></i> Add New Employee
                            </div>
                            <div class="card-body">
                                <?php if (!empty($message)) echo $message; ?>

                                <form action="employee_add.php" method="post">
                                    <input type="text" name="firstName" placeholder="First Name" class="form-control form-control-sm mb-3" required>
                                    <input type="text" name="middleName" placeholder="Middle Name" class="form-control form-control-sm mb-3">
                                    <input type="text" name="lastName" placeholder="Last Name" class="form-control form-control-sm mb-3" required>
                                    <input type="text" name="role" placeholder="Role (e.g., Chef, Waiter, Manager)" class="form-control form-control-sm mb-3" required>
                                    <input type="text" name="contact_number" placeholder="Contact Number" class="form-control form-control-sm mb-3">
                                    <input type="email" name="email_address" placeholder="Email Address" class="form-control form-control-sm mb-3" required>

                                    <select name="status" class="form-control form-control-sm mb-3" required>
                                        <option value="Available">Available</option>
                                        <option value="Unavailable">Unavailable</option>
                                    </select>

                                    <input type="submit" name="addEmployee" value="Add Employee" class="form-control form-control-sm btn btn-success mb-2">
                                </form>

                                <a href="employee.php" class="btn btn-primary form-control form-control-sm">
                                    <i class="fas fa-arrow-left"></i> Back to Employee List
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
