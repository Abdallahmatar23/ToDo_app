<?php
try{
    $conn = mysqli_connect("localhost", "root", "");
}catch(Exception $e){
    echo "Error : " . $e->getMessage();
}
// طريقه تانيه لل error handling
if (!$conn) {
    echo "Connect Error " .  mysqli_connect_error($conn);
}

$sql = "CREATE DATABASE IF NOT EXISTS todoapp;";

$result = mysqli_query($conn, $sql);

mysqli_close($conn);


try{
    $conn = mysqli_connect("localhost", "root", "", "todoapp");
}catch(Exception $e){
    // echo "Error : " . $e->getMessage();
    include "./views/maintenance.php";
}
// create tasks table

$sql = "CREATE TABLE IF NOT EXISTS tasks(
    id INT PRIMARY KEY AUTO_INCREMENT,
    title VARCHAR(255) NOT NULL,
    priority enum('low', 'medium', 'high'),
    created_at TIMESTAMP  DEFAULT CURRENT_TIMESTAMP
    );";

$result = mysqli_query($conn, $sql);

echo mysqli_error($conn);

