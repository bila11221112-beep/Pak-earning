<?php include 'config.php'; ?>
<form method="post">
<input name="name" placeholder="Name">
<input name="email" placeholder="Email">
<input type="password" name="password" placeholder="Password">
<button name="signup">Signup</button>
</form>
<?php
if(isset($_POST['signup'])){
 $name=$_POST['name'];
 $email=$_POST['email'];
 $pass=password_hash($_POST['password'],PASSWORD_DEFAULT);
 $conn->query("INSERT INTO users(name,email,password) VALUES('$name','$email','$pass')");
 echo "Account Created";
}
?>