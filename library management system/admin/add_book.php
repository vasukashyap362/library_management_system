<?php 
include '../connection.php'; 
session_start();

if (isset($_POST['add_book'])) {
    $book_name = $_POST['book_name'];
    $author_id = $_POST['author_id'];
    $cat_id = $_POST['cat_id'];
    $book_no = $_POST['book_no'];
    $book_price = $_POST['book_price'];

    $insert = "INSERT INTO books (book_name, author_id, cat_id, book_no, book_price)
               VALUES ('$book_name', '$author_id', '$cat_id', '$book_no', '$book_price')";
    if (mysqli_query($con, $insert)) {
        echo "<script>alert('Book Added Successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - add_book</title>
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

    <!-- Updated Add Book Form -->
<div class="container d-flex justify-content-center align-items-center" style="min-height: 80vh;">
    <div class="card p-4" style="max-width: 600px; width: 100%; background-color: #f8f9fa;">
        <h3 class="text-center mb-4 text-primary">Add New Book</h3>
        <form method="post">
            <div class="mb-3">
                <label class="form-label">Book Name</label>
                <input type="text" class="form-control" name="book_name" required>
            </div>
            
            <div class="mb-3 d-flex align-items-center">
             <input type="text" class="form-control me-2" name="author_id" id="author_id" placeholder="Author ID" required>
                <button type="button" class="btn btn-sm btn-outline-primary" onclick="showAuthors()">📘 View Authors</button>
            </div>
            <div class="mb-3 d-flex align-items-center">
                <input type="text" class="form-control me-2" name="cat_id" id="cat_id" placeholder="Category ID" required>
                <button type="button" class="btn btn-sm btn-outline-success" onclick="showCategories()">📂 View Categories</button>
            </div>
            <div class="mb-3 d-flex align-items-center">
                <input type="text" class="form-control me-2" name="book_no" id="book_no" placeholder="Book No" required>
                <button type="button" class="btn btn-sm btn-outline-warning" onclick="showBooks()">📋 View Book Nos</button>
            </div>
            <div class="mb-3">
                <label class="form-label">Book Price</label>
                <input type="text" class="form-control" name="book_price" required>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary w-100" name="add_book">Add Book</button>
            </div>
        </form>

        <!-- ========== Author Modal ========== -->
<div class="modal fade" id="authorModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Available Authors</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <thead><tr><th>Author ID</th><th>Author Name</th></tr></thead>
          <tbody id="authorTableBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- ========== Category Modal ========== -->
<div class="modal fade" id="categoryModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Available Categories</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <table class="table table-bordered">
          <thead><tr><th>Category ID</th><th>Category Name</th></tr></thead>
          <tbody id="categoryTableBody"></tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- ========== Book No Modal ========== -->
<div class="modal fade" id="bookModal" tabindex="-1">
  <div class="modal-dialog modal-md">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Available Book Numbers</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <ul class="list-group" id="bookList"></ul>
      </div>
    </div>
  </div>
</div>

    </div>
</div>

    <!-- Scripts (Popper + Bootstrap JS) -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

    <script>
function showAuthors() {
    fetch('fetch_authors.php')
        .then(res => res.json())
        .then(data => {
            const body = document.getElementById('authorTableBody');
            body.innerHTML = '';
            data.forEach(author => {
                body.innerHTML += `<tr><td>${author.author_id}</td><td>${author.author_name}</td></tr>`;
            });
            new bootstrap.Modal(document.getElementById('authorModal')).show();
        });
}

function showCategories() {
    fetch('fetch_categories.php')
        .then(res => res.json())
        .then(data => {
            const body = document.getElementById('categoryTableBody');
            body.innerHTML = '';
            data.forEach(cat => {
                body.innerHTML += `<tr><td>${cat.cat_id}</td><td>${cat.cat_name}</td></tr>`;
            });
            new bootstrap.Modal(document.getElementById('categoryModal')).show();
        });
}

function showBooks() {
    fetch('fetch_books.php')
        .then(res => res.json())
        .then(data => {
            const list = document.getElementById('bookList');
            list.innerHTML = '';
            data.forEach(book => {
                list.innerHTML += `<li class="list-group-item">${book.book_no}</li>`;
            });
            new bootstrap.Modal(document.getElementById('bookModal')).show();
        });
}
</script>

</body>
</html>