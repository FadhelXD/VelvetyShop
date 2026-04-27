<?php
session_start();

$i = $_GET['i'];
$act = $_GET['act'];

if($act=="plus"){
  $_SESSION['cart'][$i]['qty']++;
}else{
  $_SESSION['cart'][$i]['qty']--;
  if($_SESSION['cart'][$i]['qty']<=0){
    unset($_SESSION['cart'][$i]);
  }
}

header("Location: cart.php");