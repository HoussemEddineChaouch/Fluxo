<?php
session_start();

include "../util/functions.php";
include "../controllers/User/getUsersCtrls.php";
include "../config/db.php";

if (!isset($_SESSION['id']) || !isset($_SESSION['role'])) {
    header("Location: ../login.php?error=" . urlencode("Please log in first."));
    exit();
}

if (isset($_POST["username"]) && isset($_POST["full_name"])) {
    $userId = $_SESSION['id'];
    $full_name = validate_input($_POST["full_name"]);
    $username = validate_input($_POST["username"]);
    $old_password = !empty($_POST["old_password"]) ? validate_input($_POST["old_password"]) : null;
    $new_password = !empty($_POST["new_password"]) ? validate_input($_POST["new_password"]) : null;
    $confirm_password = !empty($_POST["confirm_password"]) ? validate_input($_POST["confirm_password"]) : null;

    if (empty($full_name) || empty($username)) {
        header("Location: ../profile.php?error=" . urlencode("Full name and username are required!"));
        exit();
    }

    $hashed_password = null;

    if ($new_password || $confirm_password) {
        if (!$old_password) {
            header("Location: ../profile.php?error=" . urlencode("Old password is required to change password."));
            exit();
        }
        if ($new_password !== $confirm_password) {
            header("Location: ../profile.php?error=" . urlencode("New password and confirm password do not match."));
            exit();
        }

        $current_user = get_profile($conn, [$userId, $_SESSION['role']]);
        if (!$current_user["success"]) {
            header("Location: ../profile.php?error=" . urlencode($current_user["message"]));
            exit();
        }

        $current_hashed_password = $current_user["user"]["password"];

        if (!password_verify($old_password, $current_hashed_password)) {
            header("Location: ../profile.php?error=" . urlencode("Old password is incorrect."));
            exit();
        }

        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    }

    $data = [
        "id" => $userId,
        "full_name" => $full_name,
        "username" => $username,
        "password" => $hashed_password
    ];

    $updated = update_user_profile($conn, $data);

    if (!$updated["success"]) {
        header("Location: ../profile.php?error=" . urlencode($updated["message"]));
        exit();
    } else {
        header("Location: ../profile.php?success=" . urlencode("Profile updated successfully!"));
        exit();
    }

} else {
    header("Location: ../profile.php?error=" . urlencode("Invalid request."));
    exit();
}
