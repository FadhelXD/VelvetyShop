<?php
session_start();
include 'config.php';

// SIMPAN DATA USER (AMAN)
if (isset($_POST['customer_name'])) {
    $_SESSION['customer_name'] = $_POST['customer_name'];
}

if (isset($_POST['address'])) {
    $_SESSION['address'] = $_POST['address'];
}

// CEK LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: account.php");
    exit;
}

// VALIDASI DATA PRODUK
if (!isset($_POST['name'], $_POST['price'], $_POST['qty'])) {
    die("Data produk tidak lengkap!");
}

// AMBIL DATA PRODUK
$product = $_POST['name'];
$price   = (int)$_POST['price'];
$qty     = (int)$_POST['qty'];

// BUAT CART
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// SIMPAN KE CART
$_SESSION['cart'][] = [
    'name'  => $product,
    'price' => $price,
    'qty'   => $qty
];

// REDIRECT
header("Location: cart.php");
exit;
?>