<?php

require_once '../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $image = $_FILES['image'];
    $errors = [];

    if (empty($name)) {
        $errors[] = "Name Is Requierd";
    }

    $imageName = $image['name'];
    $imageTmpName = $image['tmp_name'];
    $imageError = $image['error'];
    $imageSize = $image['size'] / (1024 * 1024);
    $ext = pathinfo($imageName, PATHINFO_EXTENSION);
    $imageNewName = uniqid() . '.' . $ext;

    if (empty($image)) {
        $errors[] = "Image Is Requierd";
    } elseif ($imageError > 0) {
        $errors[] = "you image is broken";
    } elseif ($imageSize > 5) {
        $errors[] = "your image shoud be less than 5mb";
    } elseif (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
        $errors[] = "your image shoud be png or jpg or jpeg";
    }

    if (empty($errors)) {
        $query = "INSERT INTO Products (name , image) VALUES (? , ?)";
        $stmt = mysqli_prepare($connection, $query);
        mysqli_stmt_bind_param($stmt, 'ss', $name, $imageNewName);
        $result = mysqli_stmt_execute($stmt);

        if ($result) {
            echo json_encode(['seccess' => 'the post is inserted sucssFuly']);
            move_uploaded_file($imageTmpName, '../products/upload/' . $imageNewName);
        }
    } else {
        echo json_encode($errors);
    }
}
