<?php
include_once '../admin-dashboard/dbcon.php';

if (isset($_POST['addUser'])) {
   $firstName = $_POST['firstName'];
   $lastName = $_POST['lastName'];
   $email = $_POST['email'];
   $mobile_number = $_POST['mobile_number'];
   $username = $_POST['username'];
   $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

   $query = "INSERT INTO user_tbl 
      (firstName, lastName, email_address, mobile_number, username, password)
      VALUES 
      (:first_name, :last_name, :email, :mobile_number, :username, :password)";

   $data = [
      'first_name' => $firstName,
      'last_name' => $lastName,
      'email' => $email,
      'mobile_number' => $mobile_number,
      'username' => $username,
      'password' => $password,
   ];

   $stmt = $conn->prepare($query);
   $inserted = $stmt->execute($data);

   if ($inserted) {
      session_start();
      $_SESSION['msg_success'] = 'Registered successfully, you may now login.';
      header("Location: index.php");
      exit;
   } else {
      echo "Registration failed. Please try again.";
   }
}
?>
