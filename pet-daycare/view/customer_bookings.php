<?php
session_start();
if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
  header("Location: customerlogin.php"); exit;
}
require_once __DIR__ . "/../model/booking_model.php";

$list = getBookingsByCustomerEmail($_SESSION['email']);
$msg = $_GET['msg'] ?? '';
?>
<!DOCTYPE html>
<html>
<head>
  <title>My Bookings</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>
<h2>My Bookings</h2>

<?php
if ($msg=='ok')   echo "<p class='ok'>Booking created!</p>";
if ($msg=='fail') echo "<p class='err'>Booking failed!</p>";
?>

<table border="1" cellpadding="8" class="tbl">
  <tr>
    <th>ID</th><th>Pet</th><th>Service</th><th>Date</th><th>Status</th><th>Refresh</th>
  </tr>

  <?php while($r = mysqli_fetch_assoc($list)) { ?>
  <tr>
    <td><?php echo (int)$r['id']; ?></td>
    <td><?php echo htmlspecialchars($r['pet_name']); ?></td>
    <td><?php echo htmlspecialchars($r['service_type']); ?></td>
    <td><?php echo htmlspecialchars($r['booking_date']); ?></td>
    <td id="st<?php echo (int)$r['id']; ?>"><?php echo htmlspecialchars($r['status']); ?></td>
    <td><button onclick="refreshStatus(<?php echo (int)$r['id']; ?>)">Refresh</button></td>
  </tr>
  <?php } ?>
</table>

<script src="../js/booking_status.js"></script>

<p><a href="customerDashboard.php">Back Dashboard</a></p>
</body>
</html>
