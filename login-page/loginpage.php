
<?php

include_once '../admin-dashboard/dbcon.php';
session_start();
if(!empty($_POST)){
   
   // exit();
   $query = "SELECT * FROM user_tbl WHERE username= ?";
   
   $stmt = $conn->prepare($query);
   
   $stmt->execute([$_POST['username']]);
   
   $user = $stmt->fetch(PDO::FETCH_ASSOC);
   
   if($user){
      if(password_verify($_POST['password'], $user['password'])){
         $_SESSION['username'] = $user['username'];
         $_SESSION['role'] = $user['role'];
         $_SESSION['firstName'] = $user['firstName'];
         $_SESSION['user_id'] = $user['user_id'];
 
         if($_SESSION['username']){
            switch ($_SESSION['role']) {
               case 'admin':
                  header("location: ../admin-dashboard/index.php");
                  break;
               case 'user':
                  header("location: ../landing-page/index.php");
                  break;        
            }
         }
      }else {
      $_SESSION['msg'] = "Wrong password or username";
      header("location: index.php");
   }
   }else if(empty($_SESSION['username'])) {
      
      $_SESSION['msg'] = 'Please login first';
      header('location: index.php');
   }else {
      $_SESSION['msg'] = "Wrong password or username";
      header("location: index.php");
   }
   
   
   // $_SESSION['username'] = $_POST['username'];
   
   // if (! empty($_SESSION['username'])) {
      //    header('location: index.php');
      // }
      // validate
      
   }else {
      $_SESSION['msg'] = "Wrong password or username";
      header("location: index.php");
   }
   
   
   // die();