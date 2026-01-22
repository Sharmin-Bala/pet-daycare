<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
  header("Location: customerlogin.php");
  exit;
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Customer Dashboard</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<h2>Customer Dashboard</h2>
<p>Logged in as: <b><?php echo htmlspecialchars($_SESSION['email']); ?></b></p>

<div class="box">
  <a href="customer_profile.php">View Profile</a><br><br>
  <a href="edit_profile.php">Edit Profile</a><br><br>

  <a href="create_booking.php">Create Booking</a><br><br>
  <a href="customer_bookings.php">My Bookings</a><br><br>

  <a href="update_password.php">Change/Reset Password</a><br><br>

  <form method="POST" action="../control/delete_account.php"
        onsubmit="return confirm('Are you sure? Your account and all bookings will be deleted!');">
    <button type="submit">Delete My Account</button>
  </form>

  <br>
  <a href="../control/logout.php">Logout</a>
</div>

<p><a href="home.php">Back Home</a></p>

</body>
</html>
