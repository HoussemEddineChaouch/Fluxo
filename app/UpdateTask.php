<?php
session_start();

include "../util/functions.php";
include "../controllers/Task/taskCtrls.php";
include "../config/db.php";

if (isset($_POST["id"], $_POST["title"], $_POST["description"], $_POST["assigned_to"], $_POST["status"], $_POST["due_date"])) {

    $id_task     = validate_input($_POST["id"]);
    $title       = validate_input($_POST["title"]);
    $description = validate_input($_POST["description"]);
    $assigned_to = validate_input($_POST["assigned_to"]);
    $status      = validate_input($_POST["status"]);
    $due_date      = validate_input($_POST["due_date"]);

    if (empty($id_task)) {
        $error = "Task ID is required!";
    } elseif (empty($title)) {
        $error = "Task Title is required!";
    } elseif (empty($description)) {
        $error = "Task Description is required!";
    } elseif (empty($assigned_to)) {
        $error = "Assigned employee is required!";
    } elseif (empty($status)) {
        $error = "Task status is required!";
    }elseif (empty($due_date)) {
        $error = "Due Date is required!";
    }

    if (!empty($error)) {
        header("Location: ../edit-task.php?id=$id_task&error=" . urlencode($error));
        exit();
    }

    $data = [
        "id"          => $id_task,
        "title"       => $title,
        "description" => $description,
        "assigned_to" => $assigned_to,
        "status"      => $status,
        "due_date"      => $due_date
    ];

    $updateResult = update_task_by_id($conn, $data);

    if ($updateResult["success"]) {
        header("Location: ../edit-task.php?id=$id_task&success=" . urlencode($updateResult["message"]));
    } else {
        header("Location: ../edit-task.php?id=$id_task&error=" . urlencode($updateResult["message"]));
    }
    exit();

} else {
    $error = "Unknown error occurred";
    header("Location: ../edit-task.php?error=" . urlencode($error));
    exit();
}
