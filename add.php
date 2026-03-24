<?php
include 'config.php';
$id=$_GET['id'];
$conn->query("UPDATE users SET balance=balance+100 WHERE id=$id");
header("Location: admin.php");
?>