<?php
include '../connection.php';
header('Content-Type: application/json');

$sql = "SELECT cat_id, cat_name FROM category";
$result = mysqli_query($con, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
