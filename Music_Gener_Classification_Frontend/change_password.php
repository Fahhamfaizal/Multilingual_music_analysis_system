<?php
session_start();

require_once 'include/connection.php';

if (!isset($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true) {
    header('Location: login.php');
    exit;
}

if (isset($_POST['change_password'])) {

    $current_password = mysqli_real_escape_string($conn, $_POST['current_password']);
    $new_password = mysqli_real_escape_string($conn, $_POST['new_password']);
    $confirm_password = mysqli_real_escape_string($conn, $_POST['confirm_password']);
    $username = $_SESSION['username'];

    if ($new_password !== $confirm_password) {
        echo "<script>alert('New password and confirm password do not match.'); location.href = 'change_password.php';</script>";
        exit;
    }

    $query = "SELECT password FROM registration WHERE username = '$username'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($current_password, $row['password'])) {

            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);

            $update_query = "UPDATE registration SET password = '$hashed_password' WHERE username = '$username'";
            if (mysqli_query($conn, $update_query)) {
                echo "<script>alert('Password updated successfully.'); location.href = 'home.php';</script>";
            } else {
                echo "<script>alert('Failed to update the password. Please try again.'); location.href = 'change_password.php';</script>";
            }
        } else {
            echo "<script>alert('Current password is incorrect.'); location.href = 'change_password.php';</script>";
        }
    } else {
        echo "<script>alert('User not found.'); location.href = 'login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Change Password</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Open+Sans:300,400">
  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/fontawesome-all.min.css">
  <link rel="stylesheet" href="css/tooplate-style.css">
</head>

<body>
  <div class="tm-main">
  <div class="tm-welcome-section">
      <div class="container tm-navbar-container">
        <div class="row">
          <div class="col-xl-12">
            <nav class="navbar navbar-expand-sm">
              <ul class="navbar-nav ml-auto">
                <li class="nav-item">
                  <a href="home.php" class="nav-link tm-nav-link tm-text-white">Home</a>
                </li>
                <li class="nav-item">
                  <a href="change_password.php" class="nav-link tm-nav-link tm-text-white">Change Password</a>
                </li>
                <li class="nav-item">
                  <a href="include/logout.php" class="nav-link tm-nav-link tm-text-white">Logout</a>
                </li>
              </ul>
            </nav>
          </div>
        </div>
      </div>

      <div class="container text-center tm-welcome-container">
        <div class="tm-welcome">
          <i class="fas tm-fa-big fa-shield-alt tm-fa-mb-big"></i>
          <h1 class="text-uppercase mb-3 tm-site-name">Change Password</h1>
          <p class="tm-site-description">Update your password securely</p>
        </div>
      </div>
    </div>

    <div class="container tm-mt-big">
      <div class="row justify-content-center">
        <div class="col-md-6">
          <div class="tm-bg-gray p-4">
            <form action="" method="post">
              <div class="form-group mb-4">
                <input type="password" name="current_password" class="form-control" placeholder="Current Password" required>
              </div>
              <div class="form-group mb-4">
                <input type="password" name="new_password" class="form-control" placeholder="New Password" required>
              </div>
              <div class="form-group mb-4">
                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm New Password" required>
              </div>
              <div class="form-group mb-4">
                <button type="submit" name="change_password" class="btn btn-secondary btn-block">Change Password</button>
              </div>
              <div class="text-center">
                <a href="home.php" class="tm-link-gray">Back to Home</a>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    <footer class="row tm-about-row">
      <div class="col-xl-12">
        <p class="text-center p-4">Copyright &copy; <span class="tm-current-year">2018</span> Web Design:  <a href="" class="tm-text-gray">Your Name</a></p>
      </div>
    </footer>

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