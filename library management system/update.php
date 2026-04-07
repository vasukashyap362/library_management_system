<?php
session_start();
include 'connection.php';

if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $mobile = $_POST['mobile'];
    $address = $_POST['address'];
    $email = $_SESSION['email']; 

    $query = "UPDATE users SET name='$name', mobile='$mobile', address='$address' WHERE email='$email'";
    $query_run = mysqli_query($con, $query);

    if($query_run) {
        $_SESSION['name'] = $name; 
        echo "<script>
            alert('Data updated successfully');
            window.location.href = 'edit_profile.php';
        </script>";
    } else {
        echo "<script>
            alert('Update failed. Please try again.');
            window.location.href = 'edit_profile.php';
        </script>";
    }
}
?>
