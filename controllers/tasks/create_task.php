<?php

if($_SERVER['REQUEST_METHOD'] == "POST"){

    $title = $_POST['title'];
    $priority = $_POST['priority'];
}

$errors = validateTask($title , $priority);

if($error !== true ){
    setMessage("danger" , $error)
    header("Location : index.php?page=create-task");
    exit;
}
    if (createProduct($title, $priority)) {
        setMessage("success", "Task added successfully");
        header("Location: index.php?page=create-task");
        exit;
    }