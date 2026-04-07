<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - user registration</title>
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

<br><br>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 form-container">
            <h3 class="form-heading">📝 User Registration</h3>
            <form method="POST" action="">
                <div class="mb-3">
                    <label>Name:</label>
                    <input type="text" class="form-control" name="name" required>
                </div>
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label>PIN:</label>
                    <input type="password" class="form-control" name="pin" required>
                </div>
                <div class="mb-3">
                    <label>Mobile:</label>
                    <input type="text" class="form-control" name="mobile" required>
                </div>
                <div class="mb-3">
                    <label>Address:</label>
                    <textarea class="form-control" name="address" rows="3" required></textarea>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-4">
    <input type="submit" class="btn btn-primary" name="submit" value="Register"/>
    
    <div class="text-end">
        <p class="mb-1 text-light">Already have an account?</p>
        <a href="login.php" class="btn btn-primary">Login Instead</a>
    </div>
</div>
</form>
        </div>
    </div>
</div>

    <script src="js/bootstrap.js"></script>
</body>
</html>

<?php
include 'connection.php';
if(isset($_POST['submit'])){

    $name=$_POST['name'];
    $email=$_POST['email'];
    $pin=$_POST['pin'];
    $mobile=$_POST['mobile'];
    $address=$_POST['address'];

    $query="insert into users(name,email,pin,mobile,address) values(
    '$name','$email','$pin','$mobile','$address')";

    $result=mysqli_query($con,$query);

    if($result){
        echo "<script>
            alert('User Registered Successfully...You may login now');
            window.location.href = 'login.php';
        </script>";
        exit();
    }   
}
?>