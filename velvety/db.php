<?php
$conn = new mysqli("localhost", "root", "", "velvety");

if ($conn->connect_error) {
  die("Koneksi gagal: " . $conn->connect_error);
}
?>