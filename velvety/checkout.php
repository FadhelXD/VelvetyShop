<?php
session_start();
include 'config.php';

error_reporting(E_ALL);
ini_set('display_errors', 1);

// CEK LOGIN
if (!isset($_SESSION['user'])) {
    header("Location: account.php");
    exit;
}

// CEK PILIHAN PRODUK
if (!isset($_POST['selected']) || empty($_POST['selected'])) {
    echo "<script>alert('Pilih produk dulu!'); window.location='cart.php';</script>";
    exit;
}

// CEK PEMBAYARAN
if (!isset($_POST['payment']) || $_POST['payment'] == "") {
    echo "<script>alert('Pilih metode pembayaran!'); window.location='cart.php';</script>";
    exit;
}

// 🔥 AMBIL DATA
$selected = $_POST['selected'];
$payment = mysqli_real_escape_string($conn, $_POST['payment']);
$user = $_SESSION['user'];

// 🔥 AMBIL DARI SESSION (PENTING)
$customer_name = isset($_SESSION['customer_name']) ? $_SESSION['customer_name'] : '';
$address = isset($_SESSION['address']) ? $_SESSION['address'] : '';

// OPTIONAL: VALIDASI BIAR GA KOSONG
if ($customer_name == "" || $address == "") {
    echo "<script>alert('Nama atau alamat belum diisi!'); window.location='cart.php';</script>";
    exit;
}

// LOOP PRODUK
foreach ($selected as $key) {

    if (!isset($_SESSION['cart'][$key])) continue;

    $item = $_SESSION['cart'][$key];

    $product = mysqli_real_escape_string($conn, $item['name']);
    $price = (int)$item['price'];
    $qty = (int)$item['qty'];
    $total = $price * $qty;

    // 🔥 QUERY SUDAH DIPERBAIKI
    $query = "INSERT INTO orders 
    (user, product_name, customer_name, address, price, qty, total, payment, status) 
    VALUES 
    ('$user','$product','$customer_name','$address','$price','$qty','$total','$payment','Diterima')";

    if (!mysqli_query($conn, $query)) {
        die("Query Error: " . mysqli_error($conn));
    }
}

// HAPUS CART YANG DICHECKOUT
foreach ($selected as $key) {
    unset($_SESSION['cart'][$key]);
}

// REDIRECT
echo "<script>alert('Pembayaran berhasil!'); window.location='order.php';</script>";