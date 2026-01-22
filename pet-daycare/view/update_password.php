<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
  header("Location: customerlogin.php");
  exit;
}
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Update Password</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<h2>Update Password</h2>

<?php
if ($msg=='empty') echo "<p class='err'>All fields required!</p>";
if ($msg=='mismatch') echo "<p class='err'>New & Confirm password not matched!</p>";
if ($msg=='short') echo "<p class='err'>Password must be at least 6 characters!</p>";
if ($msg=='ok') echo "<p class='ok'>Password updated successfully!</p>";
if ($msg=='fail') echo "<p class='err'>Update failed!</p>";
?>

<form method="POST"
      action="../control/update_password.php"
      class="box"
      onsubmit="return validatePasswordUpdateForm();">

  New Password:
  <input type="password" name="new_password" id="new_password"><br><br>

  Confirm Password:
  <input type="password" name="confirm_password" id="confirm_password"><br><br>

  <button type="submit">Update</button>
</form>

<p><a href="customerDashboard.php">Back Dashboard</a></p>

<script src="../js/validation.js"></script>
</body>
</html>
