<?php
session_start();
include "config.php";

$user = $_SESSION['user'];
$name = $_POST['name'];
$price = $_POST['price'];
$image = $_POST['image'];

// cek duplikat
$check = mysqli_query($conn, "SELECT * FROM wishlist WHERE user='$user' AND name='$name'");
if (mysqli_num_rows($check) > 0) {
  echo "exists";
  exit;
}

mysqli_query($conn, "INSERT INTO wishlist (user,name,price,image)
VALUES ('$user','$name','$price','$image')");

echo "success";