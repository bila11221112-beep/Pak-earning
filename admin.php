<?php
include 'config.php';
$r=$conn->query("SELECT * FROM users");
while($u=$r->fetch_assoc()){
 echo $u['name']." | Balance: ".$u['balance'];
 echo " <a href='add.php?id=".$u['id']."'>+100</a><hr>";
}
?>