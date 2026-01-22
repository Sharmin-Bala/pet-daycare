<?php
session_start();
require_once __DIR__ . "/../model/customer_model.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
    header("Location: ../view/customerlogin.php");
    exit;
}

$new = trim($_POST['new_password'] ?? '');
$confirm = trim($_POST['confirm_password'] ?? '');

if ($new=='' || $confirm=='') {
    header("Location: ../view/update_password.php?msg=empty");
    exit;
}

if (strlen($new) < 6) {
    header("Location: ../view/update_password.php?msg=short");
    exit;
}

if ($new !== $confirm) {
    header("Location: ../view/update_password.php?msg=mismatch");
    exit;
}

$email = $_SESSION['email'];
$ok = updateCustomerPassword($email, $new);

header("Location: ../view/update_password.php?msg=" . ($ok ? "ok" : "fail"));
exit;
?>
