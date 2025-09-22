<?php
session_start(); // Always first

include "../util/functions.php";
include "../config/db.php";

if (isset($_POST["username"]) && isset($_POST["password"])) {
    $username = validate_input($_POST["username"]);
    $password = validate_input($_POST["password"]);

    if (empty($username)) {
        $error = "Username is required!";
        header("Location: ../login.php?error=" . urlencode($error));
        exit();
    } elseif (empty($password)) {
        $error = "Password is required!";
        header("Location: ../login.php?error=" . urlencode($error));
        exit();
    } else {
        $query = "SELECT * FROM users WHERE username = ?";
        $stmt = $conn->prepare($query);
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user["password"])) {
            $_SESSION['role'] = $user["role"];
            $_SESSION["id"] = $user["id"];
            $_SESSION['username'] = $user["username"];

            header("Location: ../index.php");
            exit();
        } else {
            $error = "Invalid username or password!";
            header("Location: ../login.php?error=" . urlencode($error));
            exit();
        }
    }
} else {
    $error = "Unknown error occurred";
    header("Location: ../login.php?error=" . urlencode($error));
    exit();
}
