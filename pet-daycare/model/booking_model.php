<?php
require_once __DIR__ . "/mydb.php";

function addBooking($b) {
    $conn = getConnection();

    $email   = $conn->real_escape_string($b['customer_email']);
    $pet     = $conn->real_escape_string($b['pet_name']);
    $service = $conn->real_escape_string($b['service_type']);
    $date    = $conn->real_escape_string($b['booking_date']);
    $created = date("Y-m-d H:i:s");

    $sql = "INSERT INTO bookings(customer_email,pet_name,service_type,booking_date,status,created_at)
            VALUES('$email','$pet','$service','$date','pending','$created')";

    return mysqli_query($conn, $sql);
}

function getBookingsByCustomerEmail($email) {
    $conn = getConnection();
    $email = $conn->real_escape_string($email);
    return mysqli_query($conn, "SELECT * FROM bookings WHERE customer_email='$email' ORDER BY id DESC");
}

function getAllBookings() {
    $conn = getConnection();
    return mysqli_query($conn, "SELECT * FROM bookings ORDER BY id DESC");
}

function updateBookingStatus($id, $status) {
    $conn = getConnection();
    $id = (int)$id;

    // allowed statuses
    $allowed = ['pending','approved','in_care','completed','cancelled'];
    if (!in_array($status, $allowed, true)) return false;

    $status = $conn->real_escape_string($status);
    return mysqli_query($conn, "UPDATE bookings SET status='$status' WHERE id=$id");
}

function getBookingStatusForCustomer($id, $email) {
    $conn = getConnection();
    $id = (int)$id;
    $email = $conn->real_escape_string($email);

    $res = mysqli_query($conn, "SELECT status FROM bookings WHERE id=$id AND customer_email='$email' LIMIT 1");
    return $res ? mysqli_fetch_assoc($res) : null;
}
?>
