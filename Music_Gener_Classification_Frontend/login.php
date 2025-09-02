<?php
session_start();

require_once 'include/connection.php';

if (isset($_POST['login'])) {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "SELECT * FROM registration WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password'])) { 
            $_SESSION['isLogin'] = true;
            $_SESSION['username'] = $row['username'];

            echo "<script>alert('Login successful!'); location.href = 'home.php';</script>";
        } else {
            echo "<script>alert('Incorrect password. Please try again.'); location.href = 'login.php';</script>";
        }
    } else {
        echo "<script>alert('No user found with the provided username.'); location.href = 'login.php';</script>";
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
          <i class="fas tm-fa-big fa-sign-in-alt tm-fa-mb-big"></i>
          <h1 class="text-uppercase mb-3 tm-site-name">Login</h1>
          <p class="tm-site-description">Access your account below</p>
        </div>
      </div>
    </div>

    <div class="container tm-mt-big">
      <div class="row justify-content-center">
        <div class="col-md-8">
          <div class="tm-bg-gray p-5">
            <form action="" method="POST">
              <div class="form-group mb-4">
                <input type="text" id="username" name="username" class="form-control" placeholder="Username" required>
              </div>
              <div class="form-group mb-4">
                <input type="password" id="password" name="password" class="form-control" placeholder="Password" required>
              </div>
              <div class="form-group mb-4">
                <button type="submit" name="login" class="btn btn-secondary btn-block">Login</button>
              </div>
              <div class="text-center">
                <p>Don't have an account? <a href="registration.php" class="tm-link-gray" title="Register here">Register here</a></p>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div> 

  <script src="js/jquery-3.2.1.slim.min.js"></script>
  <script src="js/bootstrap.min.js"></script>
</body>

</html>
