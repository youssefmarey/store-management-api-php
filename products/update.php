<?php

require_once '../config/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_GET['id'])) {
    $id = $_GET['id'];
    $name = $_POST['name'];
    $image = $_FILES['image'];
    $errors = [];

    if (empty($name)) {
        $errors[] = "Name Is Requierd";
    }

    $query = "SELECT image FROM products WHERE id = $id";
    $result = mysqli_query($connection, $query);
    $oldImage = mysqli_fetch_assoc($result)['image'];

    if (isset($_FILES['image']) && $_FILES['image']['name']) {
        $image_name = $image['name'];
        $image_tmp_name = $image['tmp_name'];
        $image_error = $image['error'];
        $image_size = $image['size'] / (1024 * 1024);
        $ext = pathinfo($image_name, PATHINFO_EXTENSION);
        $image_new_name = uniqid() . '.' . $ext;

        if (empty($image)) {
            $errors[] = "Image Is Requierd";
        } elseif ($image_error > 0) {
            $errors[] = "you image is broken";
        } elseif ($image_size > 5) {
            $errors[] = "your image shoud be less than 5mb";
        } elseif (!in_array($ext, ['jpg', 'jpeg', 'png'])) {
            $errors[] = "your image shoud be png or jpg or jpeg";
        }
    }else {
        $image_new_name = $oldImage;
    }

    if(empty($errors)) {
        $query = "UPDATE products SET name = ? , image = ? WHERE id = ?";
        $stmt = mysqli_prepare($connection , $query);
        mysqli_stmt_bind_param($stmt , 'ssi' , $name , $image_new_name , $id);
        $result = mysqli_stmt_execute($stmt);
        if($result) {
             echo json_encode(['message' => 'Customer Updated SuccssFuly']);
             if($image_name) {
                move_uploaded_file($image_tmp_name , '../products/upload/'.$image_new_name);
                unlink('../products/upload/'.$oldImage);
             }
        }
    }else {
        echo json_encode($errors);
    }
}else {
    echo json_encode(['error' => 'Please Set The Id']);
}
