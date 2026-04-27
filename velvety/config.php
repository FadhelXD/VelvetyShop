<?php
if (session_status() === PHP_SESSION_NONE) {
  session_start();
}

/* =====================
   DATABASE CONNECTION
===================== */
$conn = mysqli_connect("localhost", "root", "", "velvety");

if (!$conn) {
  die("Koneksi gagal: " . mysqli_connect_error());
}

/* =====================
   SESSION DEFAULT
===================== */
if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
?>