<?php
session_start();

include "../util/functions.php";
include "../controllers/User/getUsersCtrls.php";
include "../config/db.php";

if (isset($_POST["id"]) && isset($_POST["full_name"]) && isset($_POST["username"]) && isset($_POST["role"])) {
    $id        = validate_input($_POST["id"]);
    $full_name = validate_input($_POST["full_name"]);
    $username  = validate_input($_POST["username"]);
    $password  = isset($_POST["password"]) ? validate_input($_POST["password"]) : "";
    $role      = validate_input($_POST["role"]);


    if (empty($id)) {
        $error = "User ID is required!";
        header("Location: ../edit-user.php?id=$id&error=" . urlencode($error));
        exit();
    } elseif (empty($full_name)) {
        $error = "Full name is required!";
        header("Location: ../edit-user.php?id=$id&error=" . urlencode($error));
        exit();
    } elseif (empty($username)) {
        $error = "Username is required!";
        header("Location: ../edit-user.php?id=$id&error=" . urlencode($error));
        exit();
    } elseif (empty($role)) {
        $error = "Role is required!";
        header("Location: ../edit-user.php?id=$id&error=" . urlencode($error));
        exit();
    } else {
        $data = [
            "id"       => $id,
            "full_name" => $full_name,
            "username" => $username,
            "password" => $password, 
            "role"     => $role
        ];

        $updateResult = update_user_byId($conn, $data);

        if ($updateResult === 1) {
            $success = "User updated successfully!";
            header("Location: ../edit-user.php?id=$id&success=" . urlencode($success));
            exit();
        } elseif (is_array($updateResult) && $updateResult["value"] === 0) {
            $error = $updateResult["Message"];
            header("Location: ../edit-user.php?id=$id&error=" . urlencode($error));
            exit();
        } else {
            $error = "Failed to update user!";
            header("Location: ../edit-user.php?id=$id&error=" . urlencode($error));
            exit();
        }
    }
} else {
    $error = "Unknown error occurred";
    header("Location: ../edit-user.php?error=" . urlencode($error));
    exit();
}
