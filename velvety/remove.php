<?php
session_start();

// cek index
if(isset($_GET['i'])){
    $i = $_GET['i'];

    // hapus item
    unset($_SESSION['cart'][$i]);

    // reset index biar ga bolong
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

// balik ke cart
header("Location: cart.php");
exit;