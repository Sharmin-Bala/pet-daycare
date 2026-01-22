<?php
session_start();
if (!isset($_SESSION['employee_id'])) {
  header("Location: employeelogin.php"); exit;
}
require_once __DIR__ . "/../model/booking_model.php";
$res = getAllBookings();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Employee - Bookings</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>
<h2>All Bookings</h2>

<table border="1" cellpadding="8" class="tbl">
<tr>
  <th>ID</th><th>Customer</th><th>Pet</th><th>Service</th><th>Date</th><th>Status</th><th>Update</th>
</tr>

<?php while($b = mysqli_fetch_assoc($res)) { ?>
<tr>
  <td><?php echo (int)$b['id']; ?></td>
  <td><?php echo htmlspecialchars($b['customer_email']); ?></td>
  <td><?php echo htmlspecialchars($b['pet_name']); ?></td>
  <td><?php echo htmlspecialchars($b['service_type']); ?></td>
  <td><?php echo htmlspecialchars($b['booking_date']); ?></td>
  <td><?php echo htmlspecialchars($b['status']); ?></td>
  <td>
    <form method="POST" action="../control/update_status.php">
      <input type="hidden" name="id" value="<?php echo (int)$b['id']; ?>">
      <select name="status" required>
        <option value="pending">pending</option>
        <option value="approved">approved</option>
        <option value="in_care">in_care</option>
        <option value="completed">completed</option>
        <option value="cancelled">cancelled</option>
      </select>
      <button type="submit">Save</button>
    </form>
  </td>
</tr>
<?php } ?>
</table>

<p><a href="employeeDashboard.php">Back Dashboard</a></p>
</body>
</html>
