<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

require('includes/db.php');
$user_id = $_SESSION['user_id'];

$query = "SELECT username FROM users WHERE user_id = ?";
$stmt = $pdo->prepare($query);
$stmt->execute([$user_id]);
$user = $stmt->fetch();
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1" />
  <title>Home</title>
  <meta content='width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0' name='viewport' />
  <meta name="viewport" content="width=device-width" />

  <!-- Stylesheets -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-SgOJa3DmI69IUzQ2PVdRZhwQ+dy64/BUtbMJw1MZ8t5HZApcHrRKUc4W0kG879m7" crossorigin="anonymous">
  <link href="http://netdna.bootstrapcdn.com/font-awesome/4.0.3/css/font-awesome.css" rel="stylesheet">
  <link href="http://fonts.googleapis.com/css?family=Grand+Hotel" rel="stylesheet" type="text/css">
  
  <!-- Custom styles -->
  <link href="assets/css/nav.css?v=1" rel="stylesheet">
  <link href="assets/css/styles.css?v=1" rel="stylesheet"> 
  <link href="assets/css/Smenu.css?v=1" rel="stylesheet">
</head>

<body>
  <!-- HEADER -->
  <nav class="navbar navbar-expand-lg navbar-light" id="main-navbar">
      <div class="container">
          <a class="navbar-brand" href="home.php">Career Path Test</a>
          <div class="d-flex align-items-center ms-auto" id="navButtons">
              <ul class="navbar-nav d-flex flex-row">
                  <li class="nav-item">
                      <a class="nav-link" href="#home-section">Home</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="#about-section">About</a>
                  </li>
                  <li class="nav-item">
                      <a class="nav-link" href="#test-section">Test</a>
                  </li>
              </ul>
              <button id="menuToggle" class="menu-toggle" aria-label="Toggle navigation">
                  <img src="assets/images/open-menu.png" alt="Menu Button" class="menu-logo">
              </button>
          </div>
      </div>
  </nav>

<!-- SLIDING MENU -->
<div id="slidingMenu" class="sliding-menu">
    <div class="logo-container">
        <a href="profile.php">
            <img src="assets/images/AccLogo.png" alt="Menu Logo" class="menu-logo-centered">
        </a>
    </div>
    <ul>
        <li><a href="login.php">Login</a></li>
        <li><a href="register.php">Register</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>


  <!-- INTRO SECTION -->
  <div id="home-section" class="intro-section">
    <div class="overlay"></div>
    <div class="container">
      <h1 class="display-4">Career Path Test</h1>
      <p>A Senior High School Tool to help them decide on their college course path</p>
    </div>
  </div>

<!-- TEST SECTION -->
<div id="test-section" class="test bg-white">
    <div class="container d-flex flex-wrap align-items-center py-5">
        <!-- Text Content -->
        <div class="col-md-6 text-container">
            <h1 class="text-center text-md-start">Discover the Right Course Path for You<br></h1>
            <p>This Course Path Test helps Senior High School students identify the ideal college courses that align with their interests and personality traits—all through an engaging and intelligent testing experience.</p>
            <div class="text-center text-md-start">
              <a href="career_test.php" class="btn btn-lg custom-start-btn">Start the Test</a>
            </div>
        </div>
        
        <!-- Image -->
        <div class="col-md-6 d-flex justify-content-end align-items-center">
          <img src="assets/images/Courses.png" alt="Courses Logo" class="test-logo-right">
        </div>
    </div>
</div>


  <!-- ABOUT SECTION -->
  <div id="about-section" class="about-section py-5">
    <div class="container text-center">
      <h2>About Career Path Test</h2>
      <p class="mt-3">
        This platform is designed to help Senior High School students discover their ideal college paths 
        through a series of expertly crafted questions. Powered by intelligent algorithms, it provides personalized 
        suggestions to suit each student's traits and interests. Our goal is to make career decisions easy and fun, while 
        ensuring that every student receives recommendations tailored to their unique preferences and potential.
      </p>
    </div>
  </div>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="container text-center">
      <p>&copy; 2025 Career Path Test. All Rights Reserved.</p>
    </div>
  </footer>

  <!-- Scripts -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.5/dist/js/bootstrap.bundle.min.js" integrity="sha384-k6d4wzSIapyDyv1kpU366/PK5hCdSbCRGRCMv+eplOQJWyd1fbcAu9OCUj5zNLiq" crossorigin="anonymous"></script>
  <script src="assets/js/menuControl.js?v=<?php echo time(); ?>"></script>
</body>
</html>