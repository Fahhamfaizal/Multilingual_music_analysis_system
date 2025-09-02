<?php
require_once 'include/connection.php';

if (isset($_POST['register'])) {
  
    $u_name = mysqli_real_escape_string($conn, $_POST['username']);
    $u_email = mysqli_real_escape_string($conn, $_POST['email']);
    $u_phone = mysqli_real_escape_string($conn, $_POST['phone']);
    $u_password = password_hash($_POST['password'], PASSWORD_BCRYPT); 

    $check_email = "SELECT * FROM registration WHERE email = '$u_email'";
    $email_result = mysqli_query($conn, $check_email);

    if (mysqli_num_rows($email_result) > 0) {
        echo "<script>alert('Email already registered. Please use a different email.');</script>";
    } else {
        $sql = "INSERT INTO registration (username, email, phone, password, user_type, status, created_at) 
                VALUES ('$u_name', '$u_email', '$u_phone', '$u_password', 'User', 'Active', NOW())";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            echo "<script>alert('You have registered successfully'); location.href='login.php';</script>";
        } else {
            echo "<script>alert('Unable to process your request');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <title>Music Genere Classification</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/fontawesome-all.min.css">
  <link rel="stylesheet" href="css/tooplate-style.css">

</head>

<body>
  <div class="tm-main">

    <div class="tm-welcome-section">
      <div class="container text-center tm-welcome-container">
        <div class="tm-welcome">
          <i class="fas tm-fa-big fa-user-plus tm-fa-mb-big"></i>
          <h1 class="text-uppercase mb-3 tm-site-name">Register</h1>
          <p class="tm-site-description">Create your account below</p>
        </div>
      </div>
    </div>

    <div class="container tm-mt-big">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="tm-bg-gray p-5">
          <form action="" method="POST">
            <div class="form-group mb-4">
              <label for="username" class="form-label">Username</label>
              <input type="text" id="username" name="username" class="form-control" placeholder="Enter your username" required>
            </div>
            <div class="form-group mb-4">
              <label for="email" class="form-label">Email Address</label>
              <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email" required>
            </div>
            <div class="form-group mb-4">
              <label for="phone" class="form-label">Phone Number</label>
              <input type="text" id="phone" name="phone" class="form-control" placeholder="Enter your phone number" pattern="^[0-9]{10}$" title="Please enter a valid 10-digit phone number" required>
            </div>
            <div class="form-group mb-4">
              <label for="password" class="form-label">Password</label>
              <!-- <input type="password" id="password" name="password" class="form-control" placeholder="Enter a secure password" minlength="8" required> -->
              <input type="password" id="password" name="password" class="form-control" placeholder="Enter a secure password" required>
            </div>
            <div class="form-group mb-4">
              <button type="submit" name = "register" class="btn btn-secondary btn-block">Register</button>
            </div>
            <div class="text-center">
              <p>Already have an account? <a href="login.php" class="tm-link-gray">Login here</a></p>
            </div>
          </form>
          </div>
        </div>
      </div>
    </div>
  </div> 

  <script src="js/jquery-3.2.1.slim.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
  <script>
    $(function () {
      $('.tm-current-year').text(new Date().getFullYear());
    });
  </script>
</body>

</html>
