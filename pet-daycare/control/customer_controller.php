<?php
require_once __DIR__ . "/../model/customer_model.php";

$name     = trim($_POST['name'] ?? '');
$email    = trim($_POST['email'] ?? '');
$phone    = trim($_POST['phone'] ?? '');
$gender   = trim($_POST['gender'] ?? '');
$pet      = trim($_POST['pet'] ?? '');
$dob      = trim($_POST['dob'] ?? '');
$password = trim($_POST['password'] ?? '');
$confirm  = trim($_POST['confirm'] ?? '');

if ($name=='' || $email=='' || $phone=='' || $gender=='' || $pet=='' || $dob=='' || $password=='' || $confirm=='') {
    header("Location: ../view/customer_registration.php?msg=empty"); exit;
}
if ($password !== $confirm) {
    header("Location: ../view/customer_registration.php?msg=pass"); exit;
}

$data = [
  'name'=>$name,'email'=>$email,'phone'=>$phone,'gender'=>$gender,'pet'=>$pet,'dob'=>$dob,'password'=>$password
];

$ok = createCustomer($data);
if ($ok) header("Location: ../view/customerlogin.php?msg=regok");
else header("Location: ../view/customer_registration.php?msg=fail");
exit;
?>
