<?php
require_once "../config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = trim($_POST["username"]);
    $password = trim($_POST["password"]);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);

    if ($stmt->rowCount() == 1) {
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (password_verify($password, $user["password"])) {
            $_SESSION["Active"] = true;
            $_SESSION["Username"] = $user["username"];

            header("Location: index.php");
            exit;

        } else {
            $message = "Incorrect password.";
        }
    } else {
        $message = "User not found.";
    }
}
?>

<?php include "public_header.php"; ?>

<h2>Login</h2>

<?php if (!empty($message)) echo "<p style='color:red;'>$message</p>"; ?>
<?php if (isset($_GET["registered"])) echo "<p style='color:green;'>Registration successful. Please log in.</p>"; ?>

<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username"><br><br>

    <label>Password:</label><br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>
</form>

<?php include "public_footer.php"; ?>


