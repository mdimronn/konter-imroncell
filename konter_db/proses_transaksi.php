<?php
// File: proses_transaksi.php
header('Content-Type: application/json');
require 'koneksi.php';

// Menerima data JSON dari fetch body
 $json = file_get_contents('php://input');
 $data = json_decode($json, true);

// Cek apakah data valid
if (!isset($data['items']) || empty($data['items'])) {
    echo json_encode(['status' => 'error', 'message' => 'Data item kosong']);
    exit;
}

// Ambil variabel
 $phone = mysqli_real_escape_string($conn, $data['phone_number']);
 $items = mysqli_real_escape_string($conn, $data['items']); // Disimpan sebagai string JSON
 $total = $data['total_price'];
 $paid = $data['paid_amount'];
 $change = $data['change_amount'];

// Query Insert
 $query = "INSERT INTO transactions (phone_number, items, total_price, paid_amount, change_amount) 
          VALUES ('$phone', '$items', '$total', '$paid', '$change')";

if (mysqli_query($conn, $query)) {
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error', 'message' => mysqli_error($conn)]);
}
?>