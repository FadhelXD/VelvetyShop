<?php
session_start();
include "config.php";

if (!isset($_SESSION['user'])) {
  exit("not_login");
}

$user = $_SESSION['user'];
$name = $_POST['name'] ?? '';

mysqli_query($conn, "DELETE FROM wishlist WHERE user='$user' AND name='$name'");

echo "deleted";