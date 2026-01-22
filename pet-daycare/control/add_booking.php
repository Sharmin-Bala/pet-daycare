<?php
session_start();
require_once __DIR__ . "/../model/booking_model.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role_id'] !== 'customer') {
    header("Location: ../view/customerlogin.php"); exit;
}

$pet_name     = trim($_POST['pet_name'] ?? '');
$service_type = trim($_POST['service_type'] ?? '');
$booking_date = trim($_POST['booking_date'] ?? '');

if ($pet_name=='' || $service_type=='' || $booking_date=='') {
    header("Location: ../view/create_booking.php?msg=empty"); exit;
}

$b = [
  'customer_email' => $_SESSION['email'],
  'pet_name' => $pet_name,
  'service_type' => $service_type,
  'booking_date' => $booking_date
];

$ok = addBooking($b);
header("Location: ../view/customer_bookings.php?msg=" . ($ok ? "ok" : "fail"));
exit;
?>
