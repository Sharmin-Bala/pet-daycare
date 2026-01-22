<?php
session_start();
require_once __DIR__ . "/../model/mydb.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
    header("Location: ../view/customerlogin.php"); 
    exit;
}

$phone = trim($_POST['phone'] ?? '');
$dob   = trim($_POST['dob'] ?? '');

if ($phone=='' || $dob=='') {
    header("Location: ../view/edit_profile.php?msg=empty");
    exit;
}

// Server-side phone validation: 11 digit, start with 01
if (!preg_match("/^01[0-9]{9}$/", $phone)) {
    header("Location: ../view/edit_profile.php?msg=fail");
    exit;
}

$conn = getConnection();
$email = $conn->real_escape_string($_SESSION['email']);
$phone = $conn->real_escape_string($phone);
$dob   = $conn->real_escape_string($dob);

$ok = mysqli_query($conn, "UPDATE customers SET phone='$phone', dob='$dob' WHERE email='$email'");

header("Location: ../view/edit_profile.php?msg=" . ($ok ? "ok" : "fail"));
exit;
?>
