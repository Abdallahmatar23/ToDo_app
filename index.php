<?php
session_start();
// Prevent Unauthorized Access
define("APP", true);

// includes
include_once "core/functions.php";
include_once "core/validations.php";
include_once "core/config.php";
include_once "database/migration.php";


$page = $_GET['page'] ?? "home";
$view = "";

switch ($page) {
  case "home":
    $view =  "./views/home.php";
    $pageTitle = 'Todo List - Eraasoft';
    $sheetPath = './assets/index.css';
    $icon = 'fas fa-list-check me-3';
    $title = 'Todo List Management';
    $description = 'Manage your tasks efficiently and stay organized';
    break;
  case "create-task":
    $view =  "./views/create_task.php";
    $pageTitle = "Create Task - Eraasoft";
    $sheetPath = "./assets/create_task.css";
    $icon = "fas fa-plus-circle me-3";
    $title = "Create New Task";
    $description = "Add a new task to your todo list and stay organized";
    break;
  case "edit-task":
    $view =  "./views/update_task.php";
    $pageTitle = 'Update Task - Eraasoft';
    $sheetPath = './assets/update_task.css';
    $icon = "fas fa-edit me-3";
    $title = "Update Task";
    $description = "Modify your existing task details and keep everything up to date";
    break;
  case "maintenance":
    include  "./views/maintenance.php";
    exit;
  case "create-task-controller":
    include "./controllers/tasks/create_task.php";
    exit;
  case "edit-task-controller":
    include  "./controllers/tasks/update_task.php";
    exit;
  case "delete-task-controller":
    include  "./controllers/tasks/delete_task.php";
    exit;
  case "store-task-controller":
    include  "./controllers/tasks/store_task.php";
    exit;
  default:
    $view = "./views/404.php";
    $pageTitle = "404";
    $icon = "fas fa-exclamation-triangle";
    $title = "Page Not Found";
    $description = "Invalid route";
    exit;
}

// var_dump($pageTitle);
include "./inc/nav.php";
include "./inc/header.php";
showMessage();
include "$view";
include "./inc/footer.php";
