<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
  header("Location: customerlogin.php"); exit;
}
require_once __DIR__ . "/../model/customer_model.php";

$res = getCustomerByEmail($_SESSION['email']);
$u = $res ? mysqli_fetch_assoc($res) : null;
if(!$u){ echo "Profile not found"; exit; }
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Profile</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<h2>My Profile</h2>

<div class="box">
  <p><b>Name:</b> <?php echo htmlspecialchars($u['name']); ?></p>
  <p><b>Email:</b> <?php echo htmlspecialchars($u['email']); ?></p>
  <p><b>Phone:</b> <?php echo htmlspecialchars($u['phone']); ?></p>
  <p><b>Gender:</b> <?php echo htmlspecialchars($u['gender']); ?></p>
  <p><b>Pet:</b> <?php echo htmlspecialchars($u['pet']); ?></p>
  <p><b>DOB:</b> <?php echo htmlspecialchars($u['dob']); ?></p>
</div>

<p><a href="customerDashboard.php">Back Dashboard</a></p>
</body>
</html>
