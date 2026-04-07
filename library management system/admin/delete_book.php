<?php
require('functions.php');
session_start();
include('../connection.php');

if (!isset($_GET['bn'])) {
    echo "<script>alert('Book number not provided.'); window.location.href='manage_book.php';</script>";
    exit();
}

$book_no = $_GET['bn'];

$sql = "DELETE FROM books WHERE book_no = '$book_no'";
$result = mysqli_query($con, $sql);

if ($result) {
    echo "<script>alert('Book deleted successfully.'); window.location.href='manage_book.php';</script>";
} else {
    echo "<script>alert('Failed to delete book. " . mysqli_error($con) . "'); window.location.href='manage_book.php';</script>";
}
?>
