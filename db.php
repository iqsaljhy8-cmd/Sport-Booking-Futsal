<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sport_booking";

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Koneksi Database Gagal: " . $conn->connect_error);
}

// Set timezone WITA atau sesuai kebutuhan
// Set timezone WITA atau sesuai kebutuhan 
date_default_timezone_set('Asia/Makassar');
?>
