<?php
session_start();
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/../model/booking_model.php";

if (!isset($_SESSION['logged_in']) || $_SESSION['role_id'] !== 'customer') {
    echo json_encode(['ok'=>false]); exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { echo json_encode(['ok'=>false]); exit; }

$row = getBookingStatusForCustomer($id, $_SESSION['email']);
if ($row) echo json_encode(['ok'=>true, 'status'=>$row['status']]);
else echo json_encode(['ok'=>false]);
?>
