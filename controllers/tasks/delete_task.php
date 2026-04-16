<?php

// echo "<pre>";
// print_r($_POST);
// echo "</pre>";
if ($_SERVER['REQUEST_METHOD'] !== "POST") {
    header("Location: index.php?page=home");
    exit;
}
$id = $_POST['task_id'] ?? null;

if (!is_numeric($id)) {
    die("Invalid Id");
}

if (deleteTask($id)) {
    setMessage("success", "Task Deleted Successfully");
    header("Location: index.php?page=home");
    exit;
} else {
    setMessage("danger", "Failed To Delete The Task");
    header("Location: index.php?page=home");
    exit;
}
