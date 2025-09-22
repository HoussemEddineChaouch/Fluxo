<?php
session_start();

$_SESSION = [];
session_unset();
session_destroy();

$success = "You have logged out successfully!";

header("Location: ../login.php?success=" . urlencode($success));
exit();