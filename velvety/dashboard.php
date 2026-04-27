<?php
session_start();

// CEK LOGIN
if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

// AMANKAN OUTPUT (ANTI XSS)
$user = htmlspecialchars($_SESSION['user']);

// GREETING DINAMIS
$hour = date("H");
if ($hour < 12) $greet = "Pagi";
elseif ($hour < 18) $greet = "Siang";
else $greet = "Malam";
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Dashboard - Velvety Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<style>

/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  background: #8B3A1F;
  font-family: 'Inter', sans-serif;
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

.icon-account {
  width: 17px;
}

.icon-cart {
  width: 20px;
}

/* WELCOME ANIMATION */
.welcome-overlay {
  position: fixed;
  inset: 0;
  background: linear-gradient(135deg, #8B3A1F, #3b1b10);
  display: flex;
  justify-content: center;
  align-items: center;
  z-index: 9999;
  animation: fadeOut 1s ease 2s forwards;
}

.welcome-text {
  color: white;
  font-size: 42px;
  font-family: 'Playfair Display', serif;
  opacity: 0;
  animation: zoomIn 1s ease forwards;
}

@keyframes zoomIn {
  from {
    transform: scale(0.7);
    opacity: 0;
  }
  to {
    transform: scale(1);
    opacity: 1;
  }
}

@keyframes fadeOut {
  to {
    opacity: 0;
    visibility: hidden;
  }
}

/* HERO */
.dashboard-hero {
  padding: 80px;
  color: white;
  background: linear-gradient(135deg, #8B3A1F, #5a2a18);
}

.dashboard-hero h1 {
  font-size: 38px;
  font-family: 'Playfair Display', serif;
}

.dashboard-hero p {
  margin-top: 10px;
  opacity: 0.9;
}

/* BUTTON */
.action {
  margin-top: 40px;
  display: flex;
  gap: 15px;
}

.btn {
  padding: 12px 20px;
  border-radius: 10px;
  border: none;
  cursor: pointer;
}

.btn-primary {
  background: #FF3B3B;
  color: white;
}

.btn-primary:hover {
  background: #cc2f2f;
}

.btn-outline {
  border: 2px solid #FF3B3B;
  background: transparent;
}

.btn-outline:hover {
  background: #FF3B3B;
  color: white;
}

/* MENU */
.menu-section {
  padding: 50px;
}

.menu-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
  gap: 25px;
}

.menu-card {
  background: white;
  border-radius: 20px;
  padding: 25px;
  transition: 0.3s;
  cursor: pointer;
}

.menu-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.2);
}

/* WISHLIST */
.section-title {
  color: white;
  margin-bottom: 20px;
}

.wishlist-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(200px,1fr));
  gap: 20px;
}

.wishlist-card {
  background: white;
  border-radius: 15px;
  padding: 20px;
  transition: 0.3s;
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
}

.wishlist-card:hover {
  transform: translateY(-5px);
}

.price {
  color: #FF3B3B;
  font-weight: bold;
}

.empty-card {
  background: white;
  padding: 20px;
  border-radius: 15px;
}

</style>
</head>

<body>

<!-- WELCOME -->
<div class="welcome-overlay">
  <div class="welcome-text">
    Welcome, <?= $user ?> 👋
  </div>
</div>

<!-- NAVBAR -->
<header class="navbar">
  <img src="assets/images/misc/Logo Velvety Shop.png" class="logo">

  <nav>
    <a href="index.php">Home</a>
    <a href="index.php#productsSection">Order Online</a>

    <a href="#" class="nav-icon">
      <img src="assets/icons/user.png" class="icon-account">
      <?= $user ?>
    </a>

    <a href="cart.php" class="nav-icon">
      <img src="assets/icons/cart.png" class="icon-cart">
      Cart
    </a>

    <a href="logout.php" style="color:red;">Logout</a>
  </nav>
</header>

<!-- HERO -->
<section class="dashboard-hero">
  <h1>Selamat <?= $greet ?>, <?= $user ?> 👋</h1>
  <p>Siap belanja hari ini? Yuk lihat produk terbaru!</p>

  <div class="action">
    <a href="index.php">
      <button class="btn btn-primary">Lihat Produk</button>
    </a>
  </div>
</section>

<!-- MENU -->
<section class="menu-section">
  <div class="menu-grid">

    <div class="menu-card" onclick="location.href='order.php'">
      <h3>🛒 Orders</h3>
      <p>Lihat dan kelola pesanan kamu</p>
    </div>

    <div class="menu-card" onclick="location.href='wishlist.php'">
      <h3>❤️ Wishlist</h3>
      <p>Lihat produk favorit kamu</p>
    </div>

    <div class="menu-card" onclick="location.href='settings.php'">
      <h3>⚙️ Settings</h3>
      <p>Atur akun kamu</p>
    </div>

  </div>
</section>

</body>
</html>