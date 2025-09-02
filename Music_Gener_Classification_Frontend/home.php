<?php
session_start();

if (!isset($_SESSION['isLogin']) || $_SESSION['isLogin'] !== true) {
    header('Location: login.php');
    exit;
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
  <style>
    .feature-box {
      height: 250px;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      margin-bottom: 20px;
    }

    .feature-box a {
      text-decoration: none;
      color: inherit;
      margin-top: 10px;
    }

    .btn-pink {
      background-color: #ff69b4;
      color: white !important;
      border: none;
      padding: 10px 20px;
      border-radius: 5px;
      text-transform: uppercase;
      font-weight: bold;
      cursor: pointer;
    }

    .btn-pink:hover {
      background-color: #ff85c1;
    }
  </style>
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
          <i class="fas tm-fa-big fa-music tm-fa-mb-big"></i>
          <h1 class="text-uppercase mb-3 tm-site-name">Music Features</h1>
          <p class="tm-site-description">Explore AI-based solutions for music analysis and classification!</p>
        </div>
      </div>
    </div>

    <div class="container tm-mt-big">
      <div class="row">
        <div class="col-md-4">
          <div class="tm-bg-gray p-4 text-center feature-box">
            <h3 class="tm-text-blue">Music Genre Classification</h3>
            <p>AI-powered classification to identify genres in music tracks with precision.</p>
            <a href="http://127.0.0.1:8000/" class="btn btn-pink" target="_blank">Genere</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="tm-bg-pink-light p-4 text-center feature-box">
            <h3 class="tm-text-pink">Instrument Identification</h3>
            <p>Identify instruments in any piece of music with advanced AI models.</p>
            <a href=" http://127.0.0.1:5001" class="btn btn-pink" target="_blank">Instrument</a>
          </div>
        </div>
        <div class="col-md-4">
          <div class="tm-bg-gray p-4 text-center feature-box">
            <h3 class="tm-text-blue">Music Scale Detection</h3>
            <p>Analyze and detect scales in compositions for better musical insights.</p>
            <a href="http://127.0.0.1:5002/" class="btn btn-pink" target="_blank">Scale</a>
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
