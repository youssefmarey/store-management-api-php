<?php

require_once '../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
}

$query = "INSERT INTO suppliers (name) VALUES (?)";

$stmt = mysqli_prepare($connection, $query);
mysqli_stmt_bind_param($stmt, 's', $name);
$result = mysqli_stmt_execute($stmt);

if ($result) {
    echo json_encode(['message' => 'Customar Inserted successFuly']);
}
