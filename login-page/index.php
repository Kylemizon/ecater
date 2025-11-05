<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Slider Sign In / Sign Up Form</title>
  <link rel="stylesheet" href="style.css">
  <link rel="stylesheet" href="nav.css">
</head>

<body>
  <div class="navbar">
    <h1>Catering System</h1>
    <a href="../landing-page/index.php">Return Home</a>
  </div>

  <div class="cont">
  
    <div class="form sign-in">
      <?php
session_start();

if (! empty($_SESSION['msg'])) {
  $alert = <<<MSG
  <div class="alert alert-warning alert-dismissible fade show" role="alert">
    <strong>{$_SESSION['msg']}</strong>.
  </div>
  MSG;
  echo $alert;
  session_destroy();
}

if (! empty($_SESSION['msg_success'])) {
  $alert = <<<MSG
  <div class="alert alert-success alert-dismissible fade show" role="alert">
    <strong>{$_SESSION['msg_success']}</strong>.
  </div>
  MSG;
  echo $alert;
  session_destroy();
}
?>
      <h2>Welcome</h2>
      <form action="loginpage.php" method="POST">
      <label>
        <span>Email</span>
        <input type="username" placeholder="Enter email" name="username"/>
      </label>
      <label>
        <span>Password</span>
        <input type="password" placeholder="Enter password" name="password"/>
      </label>
      <p class="forgot-pass">Forgot password?</p>
      <button type="submit" class="submit">Sign In</button>
    </form>
    </div>

    <div class="sub-cont">
      <div class="img">
        <div class="img__text m--up">
          <h3>Don't have an account? Please Sign up!</h3>
        </div>
        <div class="img__text m--in">
          <h3>If you already have an account, just sign in.</h3>
        </div>
        <div class="img__btn">
          <span class="m--up">Sign Up</span>
          <span class="m--in">Sign In</span>
        </div>
      </div>

      <div class="form sign-up">
        <h2>Create your Account</h2>

        <form action="register_insert.php" method="POST">
          <div class="name-row">
            <label>
              <span>First Name</span>
              <input type="text" placeholder="Enter first name" name="firstName" required>
            </label>
            <label>
              <span>Last Name</span>
              <input type="text" placeholder="Enter last name" name="lastName" required/>
            </label>
          </div>

          <div class="contact-row">
            <label>
              <span>Email</span>
              <input type="email" placeholder="Enter email" name="email" required/>
            </label>
            <label>
              <span>Mobile Number</span>
              <input type="text" placeholder="Enter mobile number" name="mobile_number" required/>
            </label>
          </div>

          <label>
            <span>Username</span>
            <input type="text" placeholder="Enter username" name="username" required/>
          </label>

          <label>
            <span>Password</span>
            <input type="password" placeholder="Enter password" name="password" required/>
          </label>

          <label>
            <span>Confirm Password</span>
            <input type="password" placeholder="Confirm password"/>
          </label>

          <button type="submit" class="submit" name="addUser">Sign Up</button>
        </form>
      </div>
    </div>
  </div>

<script>
document.querySelector('.img__btn').addEventListener('click', function () {
  document.querySelector('.cont').classList.toggle('s--signup');
});
</script>

</body>
</html>
