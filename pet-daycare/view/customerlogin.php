<?php $msg = $_GET['msg'] ?? ''; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Customer Login</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>
<h2>Customer Login</h2>

<?php
if ($msg=='empty')   echo "<p class='err'>Email & Password required!</p>";
if ($msg=='invalid') echo "<p class='err'>Invalid login!</p>";
if ($msg=='regok')   echo "<p class='ok'>Registration successful! Please login.</p>";
?>

<form method="POST" action="../control/customerlogincontrol.php" class="box">
  Email: <input type="email" name="email"><br><br>
  Password: <input type="password" name="password"><br><br>
  <button type="submit">Login</button>
</form>

<p><a href="customer_registration.php">Create Account</a></p>
<p><a href="home.php">Back Home</a></p>
</body>
</html>
