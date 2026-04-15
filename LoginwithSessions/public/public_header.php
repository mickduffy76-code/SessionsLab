<?php
session_start();

$success = "";
$error = "";

// Handle registration
if (isset($_POST['Register'])) {

    $newUser = trim($_POST['Username']);
    $newPass = trim($_POST['Password']);

    if ($newUser === "" || $newPass === "") {
        $error = "All fields are required.";
    } else {
        // Check if user already exists
        $users = file("users.txt", FILE_IGNORE_NEW_LINES);

        $exists = false;
        foreach ($users as $u) {
            list($storedUser, $storedPass) = explode(":", $u);
            if (strtolower($storedUser) === strtolower($newUser)) {
                $exists = true;
                break;
            }
        }

        if ($exists) {
            $error = "Username already taken.";
        } else {
            // Save new user
            $entry = $newUser . ":" . $newPass . "\n";
            file_put_contents("users.txt", $entry, FILE_APPEND);

            $success = "Registration successful! You can now log in.";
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

    <label>Choose a Password:</label>
    <input type="password" name="Password" required>

    <button type="submit" name="Register">Register</button>
</form>

<?php
if ($error !== "") echo "<p style='color:red;'>$error</p>";
if ($success !== "") echo "<p style='color:green;'>$success</p>";
?>

<p>Already have an account? <a href="login.php">Log in here</a>.</p>

</body>
</html>

