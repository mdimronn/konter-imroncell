<?php
// File: koneksi.php
 $host = "localhost";
 $user = "root";
 $pass = ""; // Kosongkan jika password phpMyAdmin kosong (default XAMPP)
 $db   = "db_konter";

 $conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>