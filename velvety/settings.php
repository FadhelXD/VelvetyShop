<?php
session_start();
include "config.php";

if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

$username = $_SESSION['user'];

$query = $conn->prepare("SELECT * FROM users WHERE username=?");
$query->bind_param("s", $username);
$query->execute();
$data = $query->get_result()->fetch_assoc();

$nickname = $data['nickname'] ?: $username;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Settings - Velvety Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<style>

/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Inter', sans-serif;
  background: linear-gradient(135deg, #8B3A1F, #5a2a18);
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

/* WRAPPER (FIX ATAS & BAWAH) */
.wrapper {
  min-height: calc(100vh - 100px);
  display: flex;
  justify-content: center;
  align-items: flex-start;
  padding-top: 80px;
  padding-bottom: 80px; /* 👈 Batas bawah */
}

/* CARD */
.card {
  width: 100%;
  max-width: 600px;
  background: white;
  border-radius: 20px;
  padding: 40px;

  /* SHADOW DEPTH (biar ada “batas”) */
  box-shadow: 
    0 25px 50px rgba(0,0,0,0.25),
    0 8px 15px rgba(0,0,0,0.1);

  animation: fadeUp 0.6s ease;
  transition: 0.3s;
}

.card:hover {
  transform: translateY(-3px);
}

@keyframes fadeUp {
  from {
    transform: translateY(20px);
    opacity: 0;
  }
  to {
    transform: translateY(0);
    opacity: 1;
  }
}

/* HEADER */
.card h2 {
  font-family: 'Playfair Display', serif;
  margin-bottom: 10px;
}

.card p {
  margin-bottom: 25px;
  color: #555;
}

/* FORM */
.form-group {
  margin-bottom: 18px;
}

label {
  display: block;
  margin-bottom: 5px;
  font-weight: 500;
}

input {
  width: 100%;
  padding: 12px;
  border-radius: 10px;
  border: 1px solid #ccc;
  transition: 0.2s;
}

input:focus {
  border-color: #FF3B3B;
  outline: none;
  box-shadow: 0 0 5px rgba(255,59,59,0.3);
}

/* BUTTON */
.btn-save {
  width: 100%;
  background: #FF3B3B;
  color: white;
  padding: 14px;
  border-radius: 10px;
  border: none;
  cursor: pointer;
  margin-top: 10px;
  font-weight: 500;
}

.btn-save:hover {
  background: #cc2f2f;
}

/* BACK BUTTON */
.back-btn {
  display: inline-block;
  margin-bottom: 20px;
  text-decoration: none;
  color: #FF3B3B;
  font-weight: 500;
}

/* ALERT */
.success {
  background: #d4edda;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 15px;
}

.error {
  background: #f8d7da;
  padding: 10px;
  border-radius: 8px;
  margin-bottom: 15px;
}

</style>
</head>

<body>

<!-- NAVBAR -->
<header class="navbar">
  <img src="assets/images/misc/Logo Velvety Shop.png" class="logo">

  <nav>
    <a href="index.php">Home</a>
    <a href="index.php#productsSection">Order Online</a>
    <a href="dashboard.php" class="nav-icon">
      <img src="assets/icons/user.png" class="icon-account"><?= htmlspecialchars($nickname) ?></a>
    <a href="cart.php" class="nav-icon">
      <img src="assets/icons/cart.png" class="icon-cart">
      Cart
    </a>
    <a href="logout.php" style="color:red;">Logout</a>
  </nav>
</header>

<!-- CONTENT -->
<div class="wrapper">

  <div class="card">

    <a href="dashboard.php" class="back-btn">← Kembali ke Dashboard</a>

    <h2>⚙️ Pengaturan Akun</h2>
    <p>Kelola informasi akun kamu dengan aman</p>

    <!-- NOTIF -->
    <?php if(isset($_SESSION['success'])): ?>
      <div class="success"><?= $_SESSION['success']; unset($_SESSION['success']); ?></div>
    <?php endif; ?>

    <?php if(isset($_SESSION['error'])): ?>
      <div class="error"><?= $_SESSION['error']; unset($_SESSION['error']); ?></div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST" action="process_settings.php">

      <div class="form-group">
        <label>Username (Login)</label>
        <input type="text" value="<?= htmlspecialchars($data['username']) ?>" disabled>
      </div>

      <div class="form-group">
        <label>Nama Panggilan</label>
        <input type="text" name="nickname" value="<?= htmlspecialchars($nickname) ?>" required>
      </div>

      <hr style="margin:20px 0;">

      <div class="form-group">
        <label>Password Lama</label>
        <input type="password" name="old_password">
      </div>

      <div class="form-group">
        <label>Password Baru</label>
        <input type="password" name="password">
      </div>

      <div class="form-group">
        <label>Konfirmasi Password</label>
        <input type="password" name="confirm_password">
      </div>

      <button type="submit" class="btn-save">Simpan Perubahan</button>

    </form>

  </div>

</div>

</body>
</html>