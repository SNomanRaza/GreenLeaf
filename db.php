<?php
$conn = new mysqli("localhost", "root", "", "greenleaf");
session_start();
if (!$conn) {
    echo "Connection failed";
}
?>
