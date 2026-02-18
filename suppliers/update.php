<?php

require_once '../config/connection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $name = $_POST['name'];

    $query = "UPDATE suppliers SET name = ? WHERE id = ?";
    $stmt = mysqli_prepare($connection , $query);
    mysqli_stmt_bind_param($stmt , 'si' , $name , $id);
    $result = mysqli_stmt_execute($stmt);
    if ($result) {
        echo json_encode(['message' => 'Customer Updated SuccssFuly']);
    }
    
} else {
    echo json_encode(['error' => 'Please Set The Id']);
}