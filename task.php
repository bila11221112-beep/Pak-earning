<?php
include 'config.php';
$id=$_SESSION['uid'];
$conn->query("UPDATE users SET balance=balance+50 WHERE id=$id");
header("Location: dashboard.php");
?>