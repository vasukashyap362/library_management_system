<?php 
session_start();
include 'connection.php';
$name="";
$email="";
$mobile="";
$address="";
$query="select * from users where email = '$_SESSION[email]'";
$query_run=mysqli_query($con,$query);
while($row=mysqli_fetch_assoc($query_run)){
    $name=$row['name'];
    $email=$row['email'];
    $mobile=$row['mobile'];
    $address=$row['address'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LMS - view_profile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="styling.css">
    
    <style>
    .dropdown-menu .dropdown-item:hover {
        background-color: #0d6efd; 
        color: white;
    }

    .profile-card {
        background: #fff;
        border-radius: 15px;
        padding: 30px;
        width: 100%;
        max-width: 500px;
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }
    .profile-card h2 {
        margin-bottom: 25px;
        text-align: center;
        font-weight: bold;
        color: #333;
    }
    .form-control[readonly] {
        background-color: rgb(168, 159, 159);
        font-weight: 500;
        color: #333;
    }
    .profile-card label {
        color: #333;
        font-weight: 600;
    }

    .center-wrapper {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 40px 15px;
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

    <!-- Profile Card -->
<div class="center-wrapper">
    <div class="profile-card">
        <h2>👤 User Profile</h2>
        <form>
            <div class="mb-3">
                <label class="form-label">Name:</label>
                <input type="text" readonly class="form-control" value="<?php echo $name; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Email:</label>
                <input type="email" readonly class="form-control" value="<?php echo $email; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Mobile:</label>
                <input type="text" readonly class="form-control" value="<?php echo $mobile; ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Address:</label>
                <textarea readonly class="form-control" rows="3"><?php echo $address; ?></textarea>
            </div>
            <div class="text-center">
                <a href="user_dashboard.php" class="btn btn-primary">Back to Dashboard</a>
            </div>
        </form>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>
</html>
