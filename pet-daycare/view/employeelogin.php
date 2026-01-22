<?php $msg = $_GET['msg'] ?? ''; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Employee Login</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>
<h2>Employee Login</h2>

<?php
if ($msg=='empty')   echo "<p class='err'>Email & Password required!</p>";
if ($msg=='invalid') echo "<p class='err'>Invalid login!</p>";
?>

<form method="POST" action="../control/employeelogincontrol.php" class="box">
  Email: <input type="email" name="email"><br><br>
  Password: <input type="password" name="password"><br><br>
  <button type="submit">Login</button>
</form>

<p><a href="home.php">Back Home</a></p>
</body>
</html>
