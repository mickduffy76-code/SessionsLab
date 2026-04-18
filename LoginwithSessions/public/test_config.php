<?php
echo "Testing...<br>";

echo "Current working directory: " . getcwd() . "<br>";

if (file_exists('../config.php')) {
    echo "FOUND config.php";
} else {
    echo "config.php NOT FOUND";
}
