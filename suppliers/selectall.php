<?php

require_once '../config/connection.php';

$query = "SELECT * FROM suppliers";

$result = mysqli_query($connection , $query);
$suppliers = mysqli_fetch_all($result , MYSQLI_ASSOC);

echo json_encode($suppliers);