<?php
session_start(); 

include "../util/functions.php";
include "../controllers/Task/taskCtrls.php";
include "../config/db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $task_title  = validate_input($_POST["title"] ?? '');
    $task_desc   = validate_input($_POST["description"] ?? '');
    $assigned_to = validate_input($_POST["assigned_to"] ?? '');
    $due_date = validate_input($_POST["due_date"] ?? '');

    if (empty($task_title)) {
        $error = "Task Title is required!";
        header("Location: ../add-task.php?error=" . urlencode($error));
        exit();
    } elseif (empty($task_desc)) {
        $error = "Task Description is required!";
        header("Location: ../add-task.php?error=" . urlencode($error));
        exit();
    }  
    elseif (empty($due_date)) {
        $error = "Due Date is required!";
        header("Location: ../add-task.php?error=" . urlencode($error));
        exit();
    }  
    elseif (empty($assigned_to)) {
        $error = "Assigned To is required!";
        header("Location: ../add-task.php?error=" . urlencode($error));
        exit();
    } else {
        $new_Task_Created = create_task($conn, [$task_title, $task_desc, $assigned_to, $due_date]);
        if ($new_Task_Created["success"]) {
            header("Location: ../add-task.php?success=" . urlencode($new_Task_Created["message"]));
            exit();
        } else {
            header("Location: ../add-task.php?error=" . urlencode($new_Task_Created["message"]));
            exit();
        }
    }
} else {
    $error = "Invalid request method";
    header("Location: ../add-task.php?error=" . urlencode($error));
    exit();
}
