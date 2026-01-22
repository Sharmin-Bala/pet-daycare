<?php
session_start();
require_once __DIR__ . "/../model/employee_model.php";

$email = trim($_POST['email'] ?? '');
$pass  = trim($_POST['password'] ?? '');

if ($email=='' || $pass=='') {
    header("Location: ../view/employeelogin.php?msg=empty"); exit;
}

$res = getEmployeeByEmail($email);
$row = $res ? mysqli_fetch_assoc($res) : null;

if ($row && password_verify($pass, $row['password'])) {
    $_SESSION['employee_id'] = $row['id'];
    $_SESSION['employee_email'] = $row['email'];
    header("Location: ../view/employeeDashboard.php");
} else {
    header("Location: ../view/employeelogin.php?msg=invalid");
}
exit;
?>
