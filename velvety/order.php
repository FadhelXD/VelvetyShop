<?php
session_start(); // 🔥 WAJIB
include 'config.php';

// CEK LOGIN
if (!isset($_SESSION['user'])) {
  header("Location: account.php");
  exit;
}

$user = $_SESSION['user'];

// AMBIL DATA ORDER
$result = mysqli_query($conn, "SELECT * FROM orders WHERE user='$user' ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>My Orders - Velvety Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>
.container {
  padding: 60px 80px;
  background: #8B3A1F;
  min-height: 100vh;
  color: white;
}

.order-card {
  background: white;
  color: black;
  padding: 20px;
  border-radius: 15px;
  margin-bottom: 20px;
  box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.price {
  color: #FF3B3B;
  font-weight: bold;
}

.total-box {
  margin-top: 30px;
  background: white;
  color: black;
  padding: 20px;
  border-radius: 15px;
}

.empty {
  background: white;
  color: black;
  padding: 25px;
  border-radius: 15px;
}

.btn {
  margin-top: 15px;
  padding: 12px 20px;
  background: #FF3B3B;
  color: white;
  border: none;
  border-radius: 10px;
  cursor: pointer;
}

.btn:hover {
  background: #cc2f2f;
}

.back-btn {
  display: inline-block;
  background: #f5f5f5;
  color: black;
  padding: 10px 18px;
  border-radius: 10px;
  text-decoration: none;
  font-size: 14px;
  font-weight: 500;
  margin-bottom: 20px;
  transition: all 0.2s ease;
}

.back-btn:hover {
  background: #e0e0e0;
}

</style>
</head>

<body>

<!-- NAVBAR (SAMA KAYAK INDEX) -->
<header class="navbar">
  <img src="assets/images/misc/Logo Velvety Shop.png" class="logo">

  <nav>
    <a href="index.php">Home</a>
    <a href="index.php#productsSection">Order Online</a>

    <a href="dashboard.php" class="nav-icon">
      <img src="assets/icons/user.png" class="icon-account">
      <?= $user ?>
    </a>

    <a href="cart.php" class="nav-icon">
      <img src="assets/icons/cart.png" class="icon-cart">
      Cart (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)
    </a>

    <a href="logout.php" style="color:red;">Logout</a>
  </nav>
</header>

<!-- CONTENT -->
<div class="container">

<h1>Pesanan Saya 🛒</h1>
<p>Halo, <?= $user ?> 👋</p>

<?php if (mysqli_num_rows($result) == 0): ?>

  <div class="empty">
    <p>Belum ada pesanan 😢</p>
    <a href="index.php">
      <button class="btn">Belanja Sekarang</button>
    </a>
  </div>

<?php else: ?>

  <?php
  $total = 0;
  while($row = mysqli_fetch_assoc($result)):
    $total += $row['total'];
  ?>

    <a href="dashboard.php" class="back-btn">
    ← Kembali ke Dashboard
    </a>

    <div class="order-card">
      <h3><?= $row['product_name']; ?></h3>
      <p>Nama: <?= $row['customer_name']; ?></p>
      <p>Alamat: <?= $row['address']; ?></p>
      <p>Qty: <?= $row['qty']; ?></p>
      <p class="price">Rp<?= number_format($row['total'],0,',','.'); ?></p>
      <p>Status: <b><?= $row['status']; ?></b></p>
      <small><?= $row['created_at']; ?></small>
    </div>

  <?php endwhile; ?>

  <div class="total-box">
    <h2>Total: Rp<?= number_format($total,0,',','.'); ?></h2>
  </div>

<?php endif; ?>

</div>

</body>
</html>