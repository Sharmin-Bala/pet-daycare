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
  <title>Create Booking</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<h2>Create Booking</h2>

<?php if ($msg=='empty') echo "<p class='err'>All fields are required!</p>"; ?>

<form method="POST"
      action="../control/add_booking.php"
      onsubmit="return validateBookingForm();"
      class="box">

  Pet Name: <input type="text" name="pet_name" id="pet_name"><br><br>

  Service Type: <input type="text" name="service_type" id="service_type"><br><br>

  Booking Date: <input type="date" name="booking_date" id="booking_date"><br><br>

  <button type="submit">Submit</button>
</form>

<p><a href="customerDashboard.php">Back Dashboard</a></p>

<script src="../js/validation.js"></script>
</body>
</html>
