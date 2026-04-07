<?php
require('functions.php');
session_start();
include('../connection.php');

if (!isset($_GET['aid'])) {
    echo "<script>alert('Author ID not provided.'); window.location.href='manage_author.php';</script>";
    exit();
}

$author_id = $_GET['aid'];

$query = "DELETE FROM authors WHERE author_id = '$author_id'";
$result = mysqli_query($con, $query);

if ($result) {
    echo "<script>alert('Author deleted successfully.'); window.location.href='manage_author.php';</script>";
} else {
    echo "<script>alert('Failed to delete author: " . mysqli_error($con) . "'); window.location.href='manage_author.php';</script>";
}
?>
