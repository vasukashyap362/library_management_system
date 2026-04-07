<?php
include('../connection.php');
header('Content-Type: application/json');

$sql = "SELECT book_name, author_id, book_no FROM books";
$result = mysqli_query($con, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
