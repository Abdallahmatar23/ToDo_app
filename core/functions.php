<?php
function setMessage() {}
function showMessage() {}

function saveTask() {}
function updateTask() {}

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
