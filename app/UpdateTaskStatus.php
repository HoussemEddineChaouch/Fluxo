<?php
session_start(); 

include "../util/functions.php";
include "../controllers/Task/taskCtrls.php";
include "../config/db.php";


if (isset($_POST["status"]) && isset($_POST["id"])) {
    $task_id= validate_input($_POST["id"]);
    $task_status= validate_input($_POST["status"]);
    if (empty($task_id)) {
        $error = "Task info is required!";
         header("Location: ../edit-my-task.php?id=" . urlencode($task_id) . "&error=" . urlencode($error));
        exit();
    } elseif(empty($task_status)) {
        $error = "Task status is required!";
        header("Location: ../edit-my-task.php?id=" . urlencode($task_id) . "&error=" . urlencode($error));
        exit();
    }
     else {
          $data = ["id"=> $task_id , "status"=>$task_status];
           $updated_task = update_task_status($conn ,  $data );
           if (!$updated_task["success"]) {
             header("Location: ../edit-my-task.php?id=" . urlencode($task_id) . "&error=" . urlencode($updated_task["message"]));
             exit();
           } else {
             header("Location: ../edit-my-task.php?id=" . urlencode($task_id) . "&success=" . urlencode($updated_task["message"]));
             exit();
          }
        }
}
 else {
    $error = "Unknown error occurred";
    header("Location: ../edit-my-task.php?id=" . urlencode($task_id) . "&error=" . urlencode($error));
    exit();
}
