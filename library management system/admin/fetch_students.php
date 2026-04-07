<?php
include('../connection.php');
header('Content-Type: application/json');

$sql = "SELECT id, name FROM users";
$result = mysqli_query($con, $sql);

$data = [];
while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
?>
