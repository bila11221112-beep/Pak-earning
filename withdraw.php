<?php
include 'config.php';
$id=$_SESSION['uid'];
$amt=$_POST['amount'];
$conn->query("INSERT INTO withdraws(user_id,amount) VALUES($id,$amt)");
header("Location: dashboard.php");
?>