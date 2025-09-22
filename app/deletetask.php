<?php
session_start();

include "../util/functions.php";
include "../controllers/Task/taskCtrls.php";
include "../config/db.php";

if (isset($_SESSION["role"]) && isset($_SESSION['id'])) {
    if (!isset($_GET["id"])) {
        header("Location: ../task.php?error=" . urlencode("No task ID provided"));
        exit();
    }

    $task_id = intval($_GET["id"]);
    $task = get_task_by_id($conn, $task_id);

    if ($task == 0) {
        header("Location: ../task.php?error=" . urlencode("Task not found"));
        exit();
    }

    $deleted_task = delete_task_byId($conn, $task_id);

    if ($deleted_task["success"]) {
        header("Location: ../task.php?success=" . urlencode($deleted_task["message"]));
        exit();
    } else {
        header("Location: ../task.php?error=" . urlencode($deleted_task["message"]));
        exit();
    }
} else {
    $error = "Please log in first";
    header("Location: ../login.php?error=" . urlencode($error));
    exit();
}
