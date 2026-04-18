<?php
session_start();

// Block access unless logged in
if (!isset($_SESSION['Active']) || $_SESSION['Active'] !== true) {
    header("location:login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>My Web App</title>
    <link rel="stylesheet" type="text/css" href="../css/stylesheet.css">
</head>
<body>
