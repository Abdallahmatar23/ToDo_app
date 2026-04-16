<?php
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: index.php?page=home");
    exit;
}

$id = $_POST['task_id'] ?? null;
if (!$id || !is_numeric($id)) {
    die("Invalid ID");
}
$title = sanitizeFields($_POST['title']);
$priority =  sanitizeFields($_POST['priority']);

// var_dump($id, $title, $priority);
// die;

$errors = validateTask($title, $priority);
if(isset($errors) !== true){
    setMessage("danger", $errors);
    header("Location: index.php?page=edit-task");
    exit;
}
if (updateTask($id,$title,$priority)) {
    setMessage("success", "Task Updated Successfully");
    header("Location: index.php?page=home");
    exit;
} else {
    setMessage("danger", "Failed To Update The Task");
    header("Location: index.php?page=home");
    exit;
}
