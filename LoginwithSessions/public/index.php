<?php
require_once "../config.php";

if (!isset($_SESSION['Active']) || $_SESSION['Active'] !== true) {
    header("Location: login.php");
    exit;
}
?>

<?php require_once('header.php'); ?>

<div class="mainarea">
    <h1>Status: You are logged in as <?php echo $_SESSION['Username']; ?></h1>

    <form action="logout.php" method="post">
        <button type="submit">Log out</button>
    </form>
</div>

<?php require_once('footer.php'); ?>
