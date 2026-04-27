<?php
include "db.php";

$user = $_POST['username'];
$pass = password_hash($_POST['password'], PASSWORD_DEFAULT);

// cek user sudah ada
$check = $conn->query("SELECT * FROM users WHERE username='$user'");

if ($check->num_rows > 0) {
  echo "exists";
  exit;
}

$conn->query("INSERT INTO users (username, password) VALUES ('$user','$pass')");
echo "success";
?>