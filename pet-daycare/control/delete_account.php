<?php
session_start();
require_once __DIR__ . "/../model/customer_model.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role_id']!='customer') {
    header("Location: ../view/customerlogin.php");
    exit;
}

$email = $_SESSION['email'];

// delete bookings first (if function exists)
if (function_exists('deleteCustomerBookings')) {
    deleteCustomerBookings($email);
}

// delete account
if (function_exists('deleteCustomerAccount')) {
    deleteCustomerAccount($email);
}

// logout
session_destroy();

header("Location: ../view/home.php");
exit;
?>
