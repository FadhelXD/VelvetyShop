<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user'])) {
  header("Location: account.php");
  exit;
}

$user = $_SESSION['user'];

if (!isset($_SESSION['cart'])) {
  $_SESSION['cart'] = [];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart - Velvety Shop</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
  margin:0;
  font-family:'Segoe UI';
  background:#8B3A1A;
}

/* NAVBAR */
.navbar {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 25px 80px;
  background: #E6E6E6;
}

.logo {
  width: 160px;
}

.navbar nav a {
  margin-left: 30px;
  text-decoration: none;
  color: #000;
  font-weight: 500;
}

.nav-icon {
  display: inline-flex;
  align-items: center;
  gap: 8px;
}

.icon-account { width: 17px; }
.icon-cart { width: 20px; }

/* CONTAINER */
.container { padding:40px 80px; }

/* TITLE */
.title {
  font-size:30px;
  color:white;
  margin-bottom:20px;
}

/* BACK */
.back {
  display:inline-block;
  margin-bottom:20px;
  padding:10px 18px;
  border:1px solid white;
  border-radius:10px;
  color:white;
  text-decoration:none;
}

/* GRID */
.grid {
  display:grid;
  grid-template-columns:2fr 1fr;
  gap:30px;
}

/* CARD */
.card {
  background:white;
  border-radius:15px;
  padding:20px;
  margin-bottom:20px;
  box-shadow:0 6px 15px rgba(0,0,0,0.2);
  transition:0.3s;
}

.card:hover { transform:scale(1.02); }

.item-header {
  display:flex;
  justify-content:space-between;
  align-items:center;
}

.product-name {
  font-size:18px;
  font-weight:bold;
}

.price {
  color:#FF3B3B;
  font-weight:bold;
  margin-top:5px;
}

.qty { margin-top:10px; }

.qty a {
  background:#FF3B3B;
  color:white;
  padding:6px 12px;
  border-radius:6px;
  text-decoration:none;
}

.action { margin-top:10px; }

.action a {
  margin-right:15px;
  text-decoration:none;
  font-size:14px;
}

.edit-box {
  display:none;
  margin-top:10px;
}

.edit-box input {
  width:100%;
  padding:8px;
  margin-bottom:8px;
}

.summary {
  background:white;
  padding:25px;
  border-radius:15px;
  position:sticky;
  top:20px;
}

.total {
  font-size:22px;
  margin-bottom:15px;
}

.btn {
  width:100%;
  padding:12px;
  background:#FF3B3B;
  color:white;
  border:none;
  border-radius:10px;
  cursor:pointer;
  font-size:16px;
}

.btn:hover { background:#d62c2c; }

select {
  width:100%;
  padding:10px;
  margin-bottom:10px;
}

.empty {
  background:white;
  padding:20px;
  border-radius:10px;
}

.icon { margin-right:5px; }
</style>

<script>

function updateTotal(){
  let total = 0;

  document.querySelectorAll('.check').forEach(cb=>{
    if(cb.checked){
      total += parseInt(cb.dataset.price);
    }
  });

  document.getElementById('total').innerText = "Rp " + total.toLocaleString();
}

function validateCheckout() {
  let checked = document.querySelectorAll('.check:checked');

  if (checked.length === 0) {
    alert("Pilih produk dulu!");
    return false;
  }

  let payment = document.querySelector('select[name="payment"]').value;

  if (payment === "") {
    alert("Pilih metode pembayaran!");
    return false;
  }

  return true;
}

</script>

</head>

<body>

<header class="navbar">
  <img src="assets/images/misc/Logo Velvety Shop.png" class="logo">

  <nav>
    <a href="index.php">Home</a>
    <a href="index.php#productsSection">Order Online</a>

    <a href="<?php echo isset($_SESSION['user']) ? 'dashboard.php' : 'account.php'; ?>" class="nav-icon">
      <img src="assets/icons/user.png" class="icon-account">
      <?php echo isset($_SESSION['user']) ? $_SESSION['user'] : 'My Account'; ?>
    </a>
    <a href="#" class="nav-icon">
      <img src="assets/icons/cart.png" class="icon-cart">
      Cart
    </a>
    <a href="logout.php" style="color:red;">Logout</a>
  </nav>
</header>

<div class="container">

<a href="index.php" class="back">
  <i class="fa fa-arrow-left"></i> Kembali
</a>

<div class="title">
  <i class="fa fa-cart-shopping"></i> Cart Anda
</div>

<form action="checkout.php" method="POST" onsubmit="return validateCheckout()">

<div class="grid">

<div>

<?php if (empty($_SESSION['cart'])): ?>

<div class="empty">
  Keranjang kosong
</div>

<?php else: ?>

<?php foreach ($_SESSION['cart'] as $key => $item):

$subtotal = $item['price'] * $item['qty'];

?>

<div class="card">

<input type="checkbox"
name="selected[]"
value="<?php echo $key; ?>"
class="check"
data-price="<?php echo $subtotal; ?>"
onchange="updateTotal()">

<div class="item-header">
  <div class="product-name">
    <?php echo $item['name']; ?>
  </div>
</div>

<div class="qty">
  <a href="update_cart.php?i=<?php echo $key; ?>&act=min"><i class="fa fa-minus"></i></a>
  <?php echo $item['qty']; ?>
  <a href="update_cart.php?i=<?php echo $key; ?>&act=plus"><i class="fa fa-plus"></i></a>
</div>

<div class="price">
  <i class="fa fa-tag icon"></i>
  Rp<?php echo number_format($subtotal); ?>
</div>

</div>

<?php endforeach; ?>

<?php endif; ?>

</div>

<div class="summary">

<div class="total" id="total">
  Rp 0
</div>

<select name="payment" required>
  <option value="">-- Pilih Pembayaran --</option>
  <option>DANA - 0812xxxx</option>
  <option>OVO - 0813xxxx</option>
  <option>GOPAY - 0814xxxx</option>
  <option>BCA - 123456789</option>
</select>

<button type="submit" class="btn">
  Checkout
</button>

</div>

</div>

</form>

</div>

</body>
</html>