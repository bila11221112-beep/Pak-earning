<?php include 'config.php'; ?>
<form method="post">
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="login">Login</button>
</form>
<?php
if(isset($_POST['login'])){
 $email=$_POST['email'];
 $p=$_POST['password'];
 $q=$conn->query("SELECT * FROM users WHERE email='$email'");
 $u=$q->fetch_assoc();
 if(password_verify($p,$u['password'])){
  $_SESSION['uid']=$u['id'];
  header("Location: dashboard.php");
 }
}
?>