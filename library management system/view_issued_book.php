<?php 
session_start();
include('connection.php');
$uid = $_SESSION['id'];
$query = "SELECT * FROM issued_books WHERE student_id = '$uid'";
$result = mysqli_query($con, $query);
?> 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - view_issued_book</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styling.css">
    
    <style>
    .dropdown-menu .dropdown-item:hover {
        background-color: #0d6efd; 
        color: white;
    }

    .issued-table-box {
      max-width: 1000px;
      margin: auto;
      margin-top: 60px;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }

    </style>

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php">📚 Library Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">

                <div class="welcome-text text-white text-center mx-auto"
                     style="bg-transparent text-dark; color: white; padding: 20px; border-radius: 15px; max-width: 500px; margin-top: 20px; font-size: 1.1rem; box-shadow: 0 4px 10px rgb(8, 8, 8);">
                     👤Welcome: <strong><?php echo $_SESSION['name']; ?></strong> |  
                     ✉️ Email: <strong><?php echo $_SESSION['email']; ?></strong>
                </div>

                <div class="d-flex align-items-center gap-2">

                        <div class="dropdown">
                <a class="btn btn-secondary dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                My Profile
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="view_profile.php">View Profile</a></li>
                    <li><a class="dropdown-item" href="edit_profile.php">Edit Profile</a></li>
                    <li><a class="dropdown-item" href="change_password.php">Change Password</a></li>
                </ul>
             </div>

                    <a href="logout.php" class="btn-logout">
                        🚪 Logout
                    </a>
                    </div>
            </div>
        </div>
    </nav>

    <div class="issued-table-box">
  <h4 class="text-center text-primary mb-4">Your Issued Books</h4>
  <div class="table-responsive">
    <table class="table table-bordered table-striped text-center">
      <thead class="table-primary">
        <tr>
          <th>Book No</th>
          <th>Book Name</th>
          <th>Author</th>
          <th>Issue Date</th>
        </tr>
      </thead>
      <tbody>
        <?php
        if (mysqli_num_rows($result) > 0) {
          while ($row = mysqli_fetch_assoc($result)) {
            echo "<tr>
              <td>{$row['book_no']}</td>
              <td>{$row['book_name']}</td>
              <td>{$row['book_author']}</td>
              <td>{$row['issue_date']}</td>
            </tr>";
          }
        } else {
          echo "<tr><td colspan='4'>No books issued yet.</td></tr>";
        }
        ?>
      </tbody>
    </table>
  </div>
</div>

    <!-- Scripts (Popper + Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
