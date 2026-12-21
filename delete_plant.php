<?php
include 'db.php';
if (!isset($_SESSION['id'])) {
    header("Location:login.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = $conn->prepare("delete from plants where id=?");
    $sql->bind_param('i', $id);
    $sql->execute();
}

header("Location:dashboard.php");
exit();
?>
