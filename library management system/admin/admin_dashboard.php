<?php 
require('functions.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - Admin_Dashboard</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="../styling.css">
    
    <style>
    .dropdown-menu .dropdown-item:hover {
        background-color: #0d6efd; 
        color: white;
    }

    .dashboard-navbar {
        background-color: #2c2c2c;
        padding: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.2);
    }

    .dashboard-navbar .nav-link,
    .dashboard-navbar .dropdown-toggle {
        color: white !important;
        margin-right: 15px;
        font-weight: 500;
    }

    .dashboard-navbar .dropdown-menu {
        background-color: #3c3c3c;
    }

    .dashboard-navbar .dropdown-item {
        color: #ffffff;
    }

    .dashboard-navbar .dropdown-item:hover {
        background-color: #0d6efd;
    }

    .dashboard-title {
        color: white;
        font-weight: bold;
        font-size: 1.3rem;
        margin-right: 20px;
    }

    .card-button {
        background-color: #0d6efd;
        color: white;
        border: none;
        transition: background-color 0.3s ease;
    }

    .card-button:hover {
        background-color: #084298;
    }

    .card {
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        border-radius: 10px;
        margin-bottom: 20px;
    }

    .issueBook{
    background-color: transparent;
    border: 0.5px solid rgb(101, 95, 95);
    color: white;
    padding: 6px 16px;
    border-radius: 10px;
    font-weight: 500;
    transition: all 0.3s ease-in-out;
    box-shadow: 0 2px 6px rgba(255, 255, 255, 0.2);
}
    .issueBook:hover{
        background-color:rgb(0, 60, 255);
    border-color:rgb(0, 60, 255);
    color: #fff;
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.5);
    
    }

    </style>

</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="../index.php">📚 Library Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <div class="welcome-text text-white text-center mx-auto"
                     style="padding: 20px; border-radius: 15px; max-width: 500px; margin-top: 20px; font-size: 1.1rem; box-shadow: 0 4px 10px rgb(8, 8, 8);">
                     👨🏻‍💼Admin: <strong><?php echo $_SESSION['name']; ?></strong> |  
                     Admin's_Email: <strong><?php echo $_SESSION['email']; ?></strong>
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
                    <a href="logout.php" class="btn-logout">🚪 Logout</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Dashboard Navigation Bar -->
    <nav class="dashboard-navbar d-flex align-items-center">    
    <a href="admin_dashboard.php" class="dashboard-title">Dashboard |</a>
        <div class="dropdown">
            <a class="btn dropdown-toggle" href="#" data-bs-toggle="dropdown">Books</a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="add_book.php">Add New Book</a></li>
                <li><a class="dropdown-item" href="manage_book.php">Manage Books</a></li>
            </ul>
        </div>

        <div class="dropdown">
            <a class="btn dropdown-toggle" href="#" data-bs-toggle="dropdown">Category</a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="add_cat.php">Add New Category</a></li>
                <li><a class="dropdown-item" href="manage_cat.php">Manage Category</a></li>
            </ul>
        </div>

        <div class="dropdown">
            <a class="btn dropdown-toggle" href="#" data-bs-toggle="dropdown">Authors</a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="add_author.php">Add New Author</a></li>
                <li><a class="dropdown-item" href="manage_author.php">Manage Authors</a></li>
            </ul>
        </div>

        <a href="issue_book.php" class="btn text-white ms-auto issueBook">Issue Book</a>
    </nav>

    <!-- Dashboard Cards -->
    <div class="container mt-4">
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4">
            <!-- Card 1 -->
            <div class="col">
                <div class="card">
                    <div class="card-header fw-bold">Registered User</div>
                    <div class="card-body">
                        No. total users : <strong><?php echo get_user_count();?></strong>
                    </div>
                    <div class="card-footer">
                        <center><a href="regusers.php" class="btn btn-primary" target="_blank">View Registered Users</a></center>
                    </div>
                </div>
            </div>

            <!-- Card 2 -->
            <div class="col">
                <div class="card">
                    <div class="card-header fw-bold">Total Book</div>
                    <div class="card-body">
                        No. of books available : <strong><?php echo get_book_count();?></strong>
                    </div>
                    <div class="card-footer">
                    <center><a href="regbooks.php" class="btn btn-primary" target="_blank">View All Books</a></center>
                    </div>
                </div>
            </div>

            <!-- Card 3 -->
            <div class="col">
                <div class="card">
                    <div class="card-header fw-bold">Book Categories</div>
                    <div class="card-body">
                        No. of Book's Categories : <strong><?php echo get_category_count();?></strong>
                    </div>
                    <div class="card-footer">
                    <center><a href="regcat.php" class="btn btn-primary" target="_blank">View Categories</a></center>
                    </div>
                </div>
            </div>

            <!-- Card 4 -->
            <div class="col">
                <div class="card">
                    <div class="card-header fw-bold">No. of Authors</div>
                    <div class="card-body">
                        No. of Authors : <strong><?php echo get_author_count();?></strong>
                    </div>
                    <div class="card-footer">
                    <center><a href="regauth.php" class="btn btn-primary" target="_blank">View Authors</a></center>
                    </div>
                </div>
            </div>

            <!-- Card 5 -->
            <div class="col">
                <div class="card">
                    <div class="card-header fw-bold">Book Issued</div>
                    <div class="card-body">
                        No. of book issued : <strong><?php echo get_issue_book_count();?></strong>
                    </div>
                    <div class="card-footer">
                    <center><a href="view_issued_book.php" class="btn btn-primary" target="_blank">View Issued Books</a></center>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts (Popper + Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
