<?php $msg = $_GET['msg'] ?? ''; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Customer Registration</title>
  <link rel="stylesheet" href="../css/mystyle.css">
</head>
<body>

<h2>Customer Registration</h2>

<?php
if ($msg=='empty') echo "<p class='err'>All fields required!</p>";
if ($msg=='pass')  echo "<p class='err'>Password mismatch!</p>";
if ($msg=='fail')  echo "<p class='err'>Registration failed!</p>";
?>

<form method="POST"
      action="../control/customer_controller.php"
      onsubmit="return validateCustomerForm();"
      class="box">

  Name:
  <input type="text" name="name" id="name"><br><br>

  Email:
  <input type="text" name="email" id="email" onkeyup="checkEmailExists();">
  <span id="emailMsg" class="err"></span>
  <br><br>

  Phone:
  <input type="text" name="phone" id="phone"><br><br>

  Gender:
  <select name="gender" id="gender">
    <option value="">Select</option>
    <option value="Male">Male</option>
    <option value="Female">Female</option>
  </select><br><br>

  Pet Type:
  <input type="text" name="pet" id="pet"><br><br>

  DOB:
  <input type="date" name="dob" id="dob"><br><br>

  Password:
  <input type="password" name="password" id="password"><br><br>

  Confirm Password:
  <input type="password" name="confirm" id="confirm"><br><br>

  <button type="submit">Register</button>
</form>

<p><a href="customerlogin.php">Already have an account? Login</a></p>
<p><a href="home.php">Back Home</a></p>

<script src="../js/validation.js"></script>
</body>
</html>
