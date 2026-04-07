<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - Admin login</title>
    <link rel="stylesheet" href="../css/bootstrap.css">
    <link rel="stylesheet" type="text/css" href="../styling.css">
</head>
<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand " href="../index.php">📚 Library Management System</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                <ul class="navbar-nav">
                    <li class="nav-item "><a class="nav-link text-light" href="index.php">Admin Login</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="../register.php">User Registration</a></li>
                    <li class="nav-item"><a class="nav-link text-light" href="../login.php">User Login</a></li>
                </ul>
            </div>
        </div>
    </nav>

<br><br>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 form-container">
            <h3 class="form-heading">👨🏻‍💼 Admin Login Form</h3>
            <form method="POST" action="">
                <div class="mb-3">
                    <label>Email:</label>
                    <input type="email" class="form-control" name="email" required>
                </div>
                <div class="mb-3">
                    <label>PIN:</label>
                    <input type="password" class="form-control" name="pin" required>
                </div>
                <div class="row">
                    <div class ="col-md-9">
                        <br>
                <input type="submit" class="btn btn-primary" name="login" value="Login"/>
                    </div>
                </div>     
            </form>

            <?php
session_start();
include '../connection.php';

if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $pin = $_POST['pin'];

    $query = "SELECT * FROM admins WHERE email = '$email'";
    $query_run = mysqli_query($con, $query);

    if(mysqli_num_rows($query_run) > 0) {
        
        $row = mysqli_fetch_assoc($query_run);
        if($row['password'] == $pin) {
            
            $_SESSION['name'] = $row['name'];
            $_SESSION['email'] = $row['email'];
            header("Location: admin_dashboard.php");
            exit();
        } else {
            
            echo "<script>alert('Wrong password. Try again');</script>";
        }
    } else {
        
        echo "<script>alert('No admin available with this email');</script>";
    }
}
?>

        </div>
    </div>
</div>

    <script src="../js/bootstrap.js"></script>

</body>
</html>
