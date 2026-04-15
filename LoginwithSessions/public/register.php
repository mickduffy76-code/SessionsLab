<?php
session_start();

// Path to users file
$usersFile = __DIR__ . "/users.txt";

// Handle registration submission
if (isset($_POST['Register'])) {

    $newUser = trim($_POST['Username']);
    $newPass = trim($_POST['Password']);
    $confirmPass = trim($_POST['ConfirmPassword']);

    // Basic validation
    if ($newUser === "" || $newPass === "") {
        $error = "All fields are required.";
    } elseif ($newPass !== $confirmPass) {
        $error = "Passwords do not match.";
    } else {

        // Create file if it doesn't exist
        if (!file_exists($usersFile)) {
            file_put_contents($usersFile, "");
        }

        // Check if username already exists
        $users = file($usersFile, FILE_IGNORE_NEW_LINES);
        $exists = false;

        foreach ($users as $u) {
            list($storedUser, $storedPass) = explode(":", $u);
            if ($storedUser === $newUser) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = "Username already taken.";
        } else {
            // Append new user to file
            $entry = $newUser . ":" . $newPass . "\n";
            file_put_contents($usersFile, $entry, FILE_APPEND);

            // Redirect to login page
            header("location: login.php?registered=1");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Register</title>
    <link rel="stylesheet" type="text/css" href="../css/signin.css">
</head>
<body>

<h2>Create an Account</h2>

<form action="" method="post">
    <label>Choose a Username:</label>
    <input type="text" name="Username" required>

    <label>Create a Password:</label>
    <input type="password" name="Password" required>

    <label>Confirm Password:</label>
    <input type="password" name="ConfirmPassword" required>

    <button type="submit" name="Register">Register</button>
</form>

<?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>

<p>Already have an account? <a href="login.php">Sign in here</a></p>

</body>
</html>
