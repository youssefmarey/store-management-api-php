<?php

require_once '../config/connection.php';

$query = "SELECT * FROM products";

$result = mysqli_query($connection , $query);

$products = mysqli_fetch_all($result , MYSQLI_ASSOC);
echo json_encode($products);