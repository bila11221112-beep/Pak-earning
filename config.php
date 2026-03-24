<?php
$conn = new mysqli("localhost","root","","task_reward");
if($conn->connect_error){ die("DB Error"); }
session_start();
?>