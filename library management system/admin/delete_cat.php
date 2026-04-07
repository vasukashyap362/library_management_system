<?php
require('functions.php');
session_start();
include('../connection.php');

if (!isset($_GET['cid'])) {
    echo "<script>alert('Category ID not provided.'); window.location.href='manage_cat.php';</script>";
    exit();
}

$cat_id = $_GET['cid'];

$query = "DELETE FROM category WHERE cat_id = '$cat_id'";
$result = mysqli_query($con, $query);

if ($result) {
    echo "<script>alert('Category deleted successfully.'); window.location.href='manage_cat.php';</script>";
} else {
    echo "<script>alert('Failed to delete category: " . mysqli_error($con) . "'); window.location.href='manage_cat.php';</script>";
}
?>
