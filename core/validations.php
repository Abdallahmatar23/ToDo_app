<?php


function validateRequired($value, $fieldName)
{
    return empty($value) ? "$fieldName Is Required" : null;
}

function sanitizeFields($field)
{
    return htmlspecialchars(trim($field));
}

function validateTitle($title)
{
    if (strlen($title) <= 1) {
        return "Title must be more than 1 char";
    } elseif (strlen($title) > 200) {
        return "title must be less than 200 chars";
    }else{
        return null;
    }
}
function validatePriority($priority){
    $allowedPriority = ['high' , 'medium', 'low'];
    return (!in_array($priority, $allowedPriority) ? "Task priority must be high or medium or low" : null ); 
}
function validateTask($title, $priority) {
    $fields = [
        'title' => $title,
        'priority' => $priority
    ];

    foreach($fields as $key => $val){
        if($error = validateRequired($val , $key)){
            return $error;
        }
    }

    if($error = validateTitle($title)){
        return $error;
    }

    if($error = validatePriority($priority)){
        return $error;
    }
    return true;
}
