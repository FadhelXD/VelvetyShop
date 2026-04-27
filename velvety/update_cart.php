<?php
session_start();

$i = $_GET['i'] ?? $_POST['i'] ?? null;

// qty
if(isset($_GET['act'])){
  if($_GET['act']=='plus'){
    $_SESSION['cart'][$i]['qty']++;
  }

  if($_GET['act']=='min' && $_SESSION['cart'][$i]['qty']>1){
    $_SESSION['cart'][$i]['qty']--;
  }
}

// edit
if(isset($_POST['name'])){
  $_SESSION['cart'][$i]['name'] = $_POST['name'];
  $_SESSION['cart'][$i]['alamat'] = $_POST['alamat'];
}

header("Location: cart.php");
exit;