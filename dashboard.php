<?php
include 'config.php';
if(!isset($_SESSION['uid'])) die("Login first");
$u=$conn->query("SELECT * FROM users WHERE id=".$_SESSION['uid'])->fetch_assoc();
?>
<h2>Welcome <?php echo $u['name']; ?></h2>
<p>Balance: PKR <?php echo $u['balance']; ?></p>
<form method="post" action="task.php">
<button>Daily Task Claim</button>
</form>
<form method="post" action="withdraw.php">
<input name="amount" placeholder="Withdraw Amount">
<button>Withdraw</button>
</form>
<a href="https://wa.me/923016508835">Send Payment Proof on WhatsApp</a>