<?php
session_start(); 

include "../util/functions.php";
include "../controllers/User/getUsersCtrls.php";
include "../config/db.php";


if (isset($_POST["username"]) && isset($_POST["full_name"]) && isset($_POST["password"]) && isset($_POST["role"]) ) {
    $full_name = validate_input($_POST["full_name"]);
    $username = validate_input($_POST["username"]);
    $password = validate_input($_POST["password"]);
    $role = validate_input($_POST["role"]);

    if (empty($full_name)) {
        $error = "Full name is required!";
        header("Location: ../add-user.php?error=" . urlencode($error));
        exit();
    } elseif (empty($username)) {
        $error = "Username is required!";
        header("Location: ../add-user.php?error=" . urlencode($error));
        exit();
    } elseif (empty($role)) {
         $error = "Role is required!";
        header("Location: ../add-user.php?error=" . urlencode($error));
        exit();
    } elseif(empty($password)) {
        $error = "Password is required!";
        header("Location: ../add-user.php?error=" . urlencode($error));
        exit();
    }
     else {
           $newUserId = add_user($conn, $full_name, $username, $password, $role);
           if ($newUserId === 0) {
             $error = "Try Other Username";
             header("Location: ../add-user.php?error=" . urlencode($error));
             exit();
           } else {
             $success = "User added successfully! ID: $newUserId";
             header("Location: ../add-user.php?success=" . urlencode($success));
             exit();
          }

    }
} else {
    $error = "Unknown error occurred";
    header("Location: ../add-user.php?error=" . urlencode($error));
    exit();
}
