<?php
session_start();
include '../connection.php';

if(isset($_POST['update'])) {
    $old_password = $_POST['old_password'];
    $new_password = $_POST['new_password'];
    $email = $_SESSION['email']; 

    $query = "SELECT password FROM admins WHERE email='$email'";
    $result = mysqli_query($con, $query);

    if(mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        $current_password = $row['password'];

        if($old_password == $current_password) {
           
            $update_query = "UPDATE admins SET password='$new_password' WHERE email='$email'";
            $update_result = mysqli_query($con, $update_query);

            if($update_result) {
                echo "<script>
                    alert('Password updated successfully!');
                    window.location.href = 'change_password.php';
                </script>";
            } else {
                echo "<script>
                    alert('Something went wrong while updating. Try again!');
                    window.location.href = 'change_password.php';
                </script>";
            }

        } else {
            echo "<script>
                alert('Current password is incorrect!');
                window.location.href = 'change_password.php';
            </script>";
        }

    } else {
        echo "<script>
            alert('User not found!');
            window.location.href = 'change_password.php';
        </script>";
    }
}
?>
