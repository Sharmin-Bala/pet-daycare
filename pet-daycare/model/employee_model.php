<?php
require_once __DIR__ . "/mydb.php";

function getEmployeeByEmail($email) {
    $conn = getConnection();
    $email = $conn->real_escape_string($email);
    return mysqli_query($conn, "SELECT * FROM employees WHERE email='$email' LIMIT 1");
}
?>
