<?php

require_once '../config/connection.php';

if(isset($_GET['id'])) {
    $id = $_GET['id'];

    $query = "SELECT * FROM products WHERE id = $id";
    $result = mysqli_query($connection , $query);
    $product = mysqli_fetch_assoc($result);

    echo json_encode($product);
    
} else {
    echo json_encode(['error' => 'Please Set The Id']);
}
