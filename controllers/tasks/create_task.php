<?php

if ($_SERVER['REQUEST_METHOD'] == "POST") {

    $title = sanitizeFields($_POST['title']);
    $priority =  sanitizeFields($_POST['priority']);
}

// var_dump($title,$priority);
// die;

$errors = validateTask($title , $priority);

if ($errors !== true) {
    setMessage("danger", $errors);
    header("Location: index.php?page=create-task");
    exit;
}
if (saveTask($title, $priority)) {
    setMessage("success", "Task added successfully");
    header("Location: index.php?page=home");
    exit;
}
