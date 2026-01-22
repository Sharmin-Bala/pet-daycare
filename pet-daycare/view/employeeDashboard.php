<?php
session_start();
if (!isset($_SESSION['employee_id'])) {
  header("Location: employeelogin.php"); exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Employee Dashboard</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>
<h2>Employee Dashboard</h2>

<p>Logged in as: <b><?php echo htmlspecialchars($_SESSION['employee_email']); ?></b></p>

<div class="box">
  <a href="employee_bookings.php">Manage Bookings</a><br><br>
  <a href="../control/logout.php">Logout</a>
</div>

<p><a href="home.php">Back Home</a></p>
</body>
</html>
