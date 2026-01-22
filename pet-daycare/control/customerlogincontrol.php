<?php
session_start();
require_once __DIR__ . "/../model/customer_model.php";

$email = trim($_POST['email'] ?? '');
$pass  = trim($_POST['password'] ?? '');

if ($email=='' || $pass=='') {
    header("Location: ../view/customerlogin.php?msg=empty"); exit;
}

$res = getCustomerByEmail($email);
$row = $res ? mysqli_fetch_assoc($res) : null;

if ($row && password_verify($pass, $row['password'])) {
    $_SESSION['logged_in'] = true;
    $_SESSION['role_id'] = 'customer';
    $_SESSION['email'] = $row['email'];
    header("Location: ../view/customerDashboard.php");
} else {
    header("Location: ../view/customerlogin.php?msg=invalid");
}
exit;
?>
