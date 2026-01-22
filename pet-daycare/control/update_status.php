<?php
session_start();
require_once __DIR__ . "/../model/booking_model.php";

if (!isset($_SESSION['employee_id'])) {
    header("Location: ../view/employeelogin.php"); exit;
}

$id = (int)($_POST['id'] ?? 0);
$status = trim($_POST['status'] ?? '');

if ($id <= 0 || $status=='') {
    header("Location: ../view/employee_bookings.php"); exit;
}

updateBookingStatus($id, $status);
header("Location: ../view/employee_bookings.php");
exit;
?>
