<?php
session_start();

include "../util/functions.php";
include "../controllers/User/getUsersCtrls.php";
include "../config/db.php";

if (isset($_SESSION["role"]) && isset($_SESSION['id'])) {
    if (!isset($_GET["id"])) {
        header("Location: ../user.php?error=" . urlencode("No user ID provided"));
        exit();
    }

    $id = intval($_GET["id"]);
    $user = get_user_byId($conn, $id);

    if ($user == 0) {
        header("Location: ../user.php?error=" . urlencode("User not found"));
        exit();
    }

    $deleted_user = delete_user_byId($conn, [$id, "employee"]);

    if ($deleted_user["success"]) {
        $success = $deleted_user["message"];
        header("Location: ../user.php?success=" . urlencode($success));
        exit();
    } else {
        $error = $deleted_user["message"];
        header("Location: ../user.php?error=" . urlencode($error));
        exit();
    }
} else {
    $error = "Please log in first";
    header("Location: ../login.php?error=" . urlencode($error));
    exit();
}
