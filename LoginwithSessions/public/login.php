<?php
require_once(__DIR__ . '/../config.php');
session_start();

// Handle login submission
if (isset($_POST['Submit'])) {

    $inputUser = $_POST['Username'];
    $inputPass = $_POST['Password'];

    $loginSuccess = false;

    // 1. Check hardcoded credentials (from config.php)
    if ($inputUser === $Username && $inputPass === $Password) {
        $loginSuccess = true;
    }

    // 2. Check registered users file
    if (file_exists(__DIR__ . "/users.txt")) {
        $users = file(__DIR__ . "/users.txt", FILE_IGNORE_NEW_LINES);

        foreach ($users as $u) {
            list($storedUser, $storedPass) = explode(":", $u);

            if ($storedUser === $inputUser && $storedPass === $inputPass) {
                $loginSuccess = true;
                break;
            }
        }
    }

    // 3. If login successful
    if ($loginSuccess) {
        $_SESSION['Username'] = $inputUser;
        $_SESSION['Active'] = true;
        header("location:index.php");
        exit;
    } else {
        $error = "Incorrect Username or Password";
    }
}
?>

