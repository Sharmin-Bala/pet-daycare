<?php
require_once __DIR__ . "/mydb.php";

function createCustomer($d) {
    $conn = getConnection();

    $name   = $conn->real_escape_string($d['name']);
    $email  = $conn->real_escape_string($d['email']);
    $phone  = $conn->real_escape_string($d['phone']);
    $gender = $conn->real_escape_string($d['gender']);
    $pet    = $conn->real_escape_string($d['pet']);
    $dob    = $conn->real_escape_string($d['dob']);

    $passHash = password_hash($d['password'], PASSWORD_DEFAULT);
    $created  = date("Y-m-d H:i:s");

    $sql = "INSERT INTO customers(name,email,phone,gender,pet,dob,password,created_at)
            VALUES('$name','$email','$phone','$gender','$pet','$dob','$passHash','$created')";

    return mysqli_query($conn, $sql);
}

function getCustomerByEmail($email) {
    $conn = getConnection();
    $email = $conn->real_escape_string($email);
    return mysqli_query($conn, "SELECT * FROM customers WHERE email='$email' LIMIT 1");
}

/* ============================
   Profile Update
   ============================ */
function updateCustomerProfile($oldEmail, $data) {
    $conn = getConnection();

    $oldEmail = $conn->real_escape_string($oldEmail);

    $name   = $conn->real_escape_string($data['name']);
    $phone  = $conn->real_escape_string($data['phone']);
    $gender = $conn->real_escape_string($data['gender']);
    $pet    = $conn->real_escape_string($data['pet']);
    $dob    = $conn->real_escape_string($data['dob']);

    // Email change allowed (optional)
    $newEmail = $conn->real_escape_string($data['email']);

    $sql = "UPDATE customers
            SET name='$name', email='$newEmail', phone='$phone', gender='$gender', pet='$pet', dob='$dob'
            WHERE email='$oldEmail'";

    return mysqli_query($conn, $sql);
}

/* ============================
   Update Password
   ============================ */
function updateCustomerPassword($email, $newPassword) {
    $conn = getConnection();
    $email = $conn->real_escape_string($email);

    $newHash = password_hash($newPassword, PASSWORD_DEFAULT);
    return mysqli_query($conn, "UPDATE customers SET password='$newHash' WHERE email='$email'");
}

/* ============================
   Delete Customer Bookings
   ============================ */
function deleteCustomerBookings($email) {
    $conn = getConnection();
    $email = $conn->real_escape_string($email);
    return mysqli_query($conn, "DELETE FROM bookings WHERE customer_email='$email'");
}

/* ============================
   Delete Customer Account
   ============================ */
function deleteCustomerAccount($email) {
    $conn = getConnection();
    $email = $conn->real_escape_string($email);
    return mysqli_query($conn, "DELETE FROM customers WHERE email='$email'");
}
?>
