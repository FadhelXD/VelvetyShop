<?php
session_start();
include "config.php";

// CEK LOGIN
if (!isset($_SESSION['user'])) {
  header("Location: account.php");
  exit;
}

$user = $_SESSION['user'];

// QUERY WISHLIST
$query = mysqli_query($conn, "SELECT * FROM wishlist WHERE user='$user'");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Wishlist - Velvety Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<style>

/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

/* BODY */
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

/* CONTAINER */
.container {
  padding: 50px 80px;
  position: relative;
}

/* CLOSE BUTTON */
.close-btn {
  position: absolute;
  top: 50px;
  right: 80px;
  font-size: 22px;
  cursor: pointer;
  background: white;
  padding: 8px 12px;
  border-radius: 10px;
  text-decoration: none;
  color: black;
  transition: 0.3s;
}

.close-btn:hover {
  background: #FF3B3B;
  color: white;
}

/* TITLE */
.title {
  color: white;
  font-family: 'Playfair Display', serif;
  font-size: 32px;
  margin-bottom: 30px;
}

/* BACK BUTTON */
.back-btn {
  display: inline-block;
  margin-bottom: 20px;
  background: white;
  padding: 10px 15px;
  border-radius: 10px;
  text-decoration: none;
  color: black;
  font-weight: 500;
  transition: 0.3s;
}

.back-btn:hover {
  background: #FF3B3B;
  color: white;
}

/* GRID */
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(220px,1fr));
  gap: 20px;
}

/* CARD */
.card {
  background: pink;
  padding: 15px;
  border-radius: 15px;
  transition: 0.3s;
  box-shadow: 0 10px 20px rgba(0,0,0,0.1);
  position: relative;
}

.card:hover {
  transform: translateY(-5px);
}

/* IMAGE */
.card img.product-img {
  width: 100%;
  height: 150px;
  object-fit: cover;
  border-radius: 10px;
  margin-bottom: 10px;
}

/* ❤️ LOVE BUTTON */
.love-remove {
  position: absolute;
  top: 10px;
  right: 10px;
  width: 22px;
  height: 22px;
  cursor: pointer;
}

/* PRICE */
.price {
  color: #FF3B3B;
  font-weight: bold;
}

/* BUTTON BELI */
.btn-buy {
  margin-top: 10px;
  width: 100%;
  padding: 10px;
  border: none;
  border-radius: 10px;
  background: #FF3B3B;
  color: white;
  font-weight: 500;
  cursor: pointer;
  transition: 0.3s;
}

.btn-buy:hover {
  background: #cc2f2f;
}

/* EMPTY */
.empty {
  color: white;
  margin-top: 20px;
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

    <a href="#" class="nav-icon">
      <img src="assets/icons/user.png" class="icon-account">
      <?= htmlspecialchars($user) ?>
    </a>

    <a href="cart.php" class="nav-icon">
      <img src="assets/icons/cart.png" class="icon-cart">
      Cart
    </a>

    <a href="logout.php" style="color:red;">Logout</a>
  </nav>
</header>

<!-- CONTENT -->
<div class="container">

  <h2 class="title">❤️ Wishlist Kamu</h2>

  <!-- ⬅ BACK -->
  <a href="dashboard.php" class="back-btn">⬅ Kembali ke Dashboard</a>

  <div class="grid">

  <?php if ($query && mysqli_num_rows($query) > 0): ?>
    <?php while ($row = mysqli_fetch_assoc($query)): ?>
      <div class="card">

        <!-- ❤️ HAPUS -->
        <img 
          src="assets/icons/Icon Love with fill.png" 
          class="love-remove"
          data-name="<?= htmlspecialchars($row['name']) ?>"
        >

        <!-- IMAGE -->
        <img 
          src="<?= htmlspecialchars($row['image']) ?>" 
          class="product-img"
        >

        <h4><?= htmlspecialchars($row['name']) ?></h4>
        <p class="price">Rp<?= number_format($row['price']) ?></p>

        <!-- BELI -->
        <button 
          class="btn-buy"
          data-name="<?= htmlspecialchars($row['name']) ?>"
        >
          Beli
        </button>

      </div>
    <?php endwhile; ?>

  <?php else: ?>
    <p class="empty">Belum ada wishlist 😢</p>
  <?php endif; ?>

  </div>

</div>

<!-- JS -->
<script>

// ❤️ HAPUS WISHLIST
document.querySelectorAll(".love-remove").forEach(icon => {
  icon.addEventListener("click", () => {

    const name = icon.dataset.name;

    fetch("remove_wishlist.php", {
      method: "POST",
      headers: {
        "Content-Type": "application/x-www-form-urlencoded"
      },
      body: `name=${encodeURIComponent(name)}`
    })
    .then(res => res.text())
    .then(res => {
      if (res === "deleted") {
        icon.closest(".card").remove();
      }
    });

  });
});

// 🛒 BELI
document.querySelectorAll(".btn-buy").forEach(btn => {
  btn.addEventListener("click", () => {
    const name = btn.dataset.name;
    alert("Kamu membeli: " + name);
  });
});

</script>

</body>
</html>