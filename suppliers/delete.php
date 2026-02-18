<?php

require_once '../config/connection.php';

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "DELETE FROM suppliers WHERE id = $id";
    $result = mysqli_query($connection , $query);
    if($result) {
        echo json_encode(['message' => 'Customer Deleted SuccssFuly']);
    }
}else {
    echo json_encode(['error' => 'Please Set The Id']);
}