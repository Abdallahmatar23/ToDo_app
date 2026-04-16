<?php
function setMessage($type, $alert)
{
    $_SESSION['alert'] = [
        'type' => $type,
        'alert' => $alert
    ];
}
function showMessage()
{
    if (isset($_SESSION['alert'])) {
        $type = $_SESSION['alert']['type'];
        $alert = $_SESSION['alert']['alert'];
        echo "
        <div class='alert alert-$type alert-dismissible fade show text-center' role='alert'>
        $alert
        <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
        </div>
        ";
        unset($_SESSION['alert']);
    }
}

// function createTask($title, $priority) {}
function saveTask($title, $priority)
{
    global $conn;
    // $sql = "INSERT INTO tasks(`title` , `priority`) VALUES ('$title','$priority')";
    // $result = mysqli_query($conn,$sql);
    $sql = "INSERT INTO tasks(`title` , `priority`) VALUES (?,?)";
    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "ss", $title, $priority);
        return mysqli_stmt_execute($stmt);
    }
    return false;
}
function getTask($id)
{
    global $conn;
    $sql = "SELECT `id`,`title` , `priority`,`created_at` FROM `tasks` WHERE `id` = ? ";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($result);
    }
    return false;
}
function updateTask($id,$title,$priority) {
    global $conn;
    $sql = "UPDATE `tasks` SET `title` = ? , `priority` = ? , `created_at` = NOW() WHERE `id` = ? ";
    if($stmt = mysqli_prepare($conn,$sql)){
        mysqli_stmt_bind_param($stmt,"ssi",$title,$priority,$id);
        return mysqli_stmt_execute($stmt);
    }
    return false;
}

function deleteTask($id)
{
    global $conn;
    $sql = "DELETE FROM tasks WHERE id = ? ";

    if ($stmt = mysqli_prepare($conn, $sql)) {
        mysqli_stmt_bind_param($stmt, "i", $id);
        return mysqli_stmt_execute($stmt);
    }
    return false;
}

function priorityState($priority)
{
    switch ($priority) {
        case "high":
            return "danger";
            break;
        case "medium":
            return "warning";
            break;
        case "low":
            return "success";
            break;
    };
    // حل اخر 
    // return match ($priority) {
    //     "high" => "danger",
    //     "medium" => "warning",
    //     "low" => "success"
    // };
}