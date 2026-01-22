<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
  header("Location: customerlogin.php"); exit;
}

require_once __DIR__ . "/../model/customer_model.php";

$res = getCustomerByEmail($_SESSION['email']);
$u = $res ? mysqli_fetch_assoc($res) : null;
if(!$u){ echo "Profile not found"; exit; }

$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Profile</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<h2>Edit Profile</h2>

<?php
if($msg=='empty') echo "<p class='err'>Phone and DOB required!</p>";
if($msg=='ok') echo "<p class='ok'>Profile updated!</p>";
if($msg=='fail') echo "<p class='err'>Update failed!</p>";
?>

<form method="POST"
      action="../control/update_profile.php"
      class="box"
      onsubmit="return validateProfileUpdateForm();">

  Phone:
  <input type="text" name="phone" id="upd_phone" value="<?php echo htmlspecialchars($u['phone']); ?>"><br><br>

  DOB:
  <input type="date" name="dob" id="upd_dob" value="<?php echo htmlspecialchars($u['dob']); ?>"><br><br>

  <button type="submit">Update</button>
</form>

<p><a href="customerDashboard.php">Back Dashboard</a></p>

<script src="../js/validation.js"></script>
</body>
</html>
