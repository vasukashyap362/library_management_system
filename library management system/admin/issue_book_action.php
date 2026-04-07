<?php
include('../connection.php');

if (isset($_POST['issue_book'])) {
    $book_name = $_POST['book_name'];
    $author_name = $_POST['author_name'];
    $book_number = $_POST['book_number'];
    $student_id = $_POST['student_id'];
    $status = $_POST['status']; // default: 1
    $issue_date = $_POST['issue_date'];

    $sql = "INSERT INTO issued_books (book_no, book_name, book_author, student_id, status, issue_date)
            VALUES ('$book_number', '$book_name', '$author_name', '$student_id', '$status', '$issue_date')";

    if (mysqli_query($con, $sql)) {
        echo "<script>alert('Book Issued Successfully!'); window.location.href='issue_book.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "'); window.location.href='issue_book.php';</script>";
    }
}
?>
