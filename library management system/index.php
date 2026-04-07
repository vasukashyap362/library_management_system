<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - Home</title>
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="styling.css">
   
</head>
<body>
  
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand " href="index.php">📚 Library Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item "><a class="nav-link text-light" href="admin/index.php">Admin Login</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="register.php">User Registration</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="login.php">User Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Marquee Tag -->
    <marquee direction="left">📢 Welcome to the Library Management System | Explore Books, Facilities & More! 📚</marquee>
    <br><br>

    <!-- Carousel in Center -->
    
    <div id="carouselExampleCaptions" class="carousel slide" data-bs-ride="carousel" >
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="1" aria-label="Slide 2"></button>
    <button type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide-to="2" aria-label="Slide 3"></button>
  </div>
  <div class="carousel-inner">
    
    <!-- Slide 1: Timing -->
    <div class="carousel-item active">
      <img src="images/1.jpg" class="d-block w-100" alt="Library Timings">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
        <h5>🕒 Library Timings</h5>
        <p>Open Monday to Saturday | 9:00 AM - 6:00 PM | Closed on Sundays</p>
      </div>
    </div>
    
    <!-- Slide 2: Facilities -->
    <div class="carousel-item">
      <img src="images/2.jpg" class="d-block w-100" alt="Library Facilities">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
        <h5>🪑 Modern Facilities</h5>
        <p>AC Reading Rooms, Group Study Spaces, Computer Labs, and Free Wi-Fi</p>
      </div>
    </div>
    
    <!-- Slide 3: Resources -->
    <div class="carousel-item">
      <img src="images/3.jpg" class="d-block w-100" alt="Library Resources">
      <div class="carousel-caption d-none d-md-block bg-dark bg-opacity-50 rounded p-2">
        <h5>📚 Extensive Resources</h5>
        <p>Over 50,000+ Books, e-Journals, Digital Library Access, and Research Support</p>
      </div>
    </div>

  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleCaptions" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>

<footer class="footer text-center">
  <div class="footer-header">
    📚 Library Management System
  </div>
  <div class="footer-body">
    <p>Explore books, enjoy modern facilities, and connect with knowledge.</p>
  </div>
  <div class="footer-footer">
    &copy; 2025 Library Management System | All rights reserved.
  </div>
</footer>
<script src="js/bootstrap.js"></script>
</body>
</html>