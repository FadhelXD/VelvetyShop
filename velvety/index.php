<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Velvety Shop</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;700&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="style.css">

</head>
<body>

<div class="wrapper">

<!-- NAVBAR -->
<header class="navbar">
  <img src="assets/images/misc/Logo Velvety Shop.png" class="logo">

  <nav>
    <a href="#">Home</a>
    <a href="#">Order Online</a>
    <a href="<?php echo isset($_SESSION['user']) ? 'dashboard.php' : 'account.php'; ?>" class="nav-icon">
      <img src="assets/icons/user.png" class="icon-account">
      <?php echo isset($_SESSION['user']) ? $_SESSION['user'] : 'My Account'; ?>
    </a>

    <a href="cart.php" class="nav-icon">
      <img src="assets/icons/cart.png" class="icon-cart">
      Cart
    </a>
  </nav>
</header>

<!-- HERO -->
<section class="hero">
  <div class="hero-text">
    <h1>Yummy sweeties delivered to your dining table!</h1>
    <p>Try our most popular signature cupcakes and taste the difference!</p>

    <button class="btn-outline" onclick="scrollToAbout()">READ ME</button>
    <button class="btn-primary" onclick="scrollToProducts()">ORDER NOW</button>
  </div>

  <div class="hero-img">
    <img src="assets/images/hero/Heroimg.png">
  </div>
</section>

<!-- SPECIAL -->
<section class="specials">
  <h2>This Week’s Specials</h2>
  <p>Try our most popular signature cupcakes</p>

<div class="slider">
  <img src="assets/images/banners/Banner1.png" class="slide active">
  <img src="assets/images/banners/Banner2.png" class="slide active">
  <img src="assets/images/banners/Banner3.png" class="slide active">

  <!-- DOT -->
  <div class="slider-pagination">
    <span class="dot active" onclick="moveSlide(0)"></span>
    <span class="dot" onclick="moveSlide(1)"></span>
    <span class="dot" onclick="moveSlide(2)"></span>
  </div>
</div>
</section>

<!-- PRODUCTS -->
<section class="products" id="productsSection">
  <h2>Diskon Hari Ini!</h2>

  <div class="grid">

    <!-- PRODUCT -->
    <div class="card">
      <img src="assets/images/products/Cake1.png" class="product-img">

      <!-- ❤️ FIXED -->
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Pinky Cream Cherry Milk"
        data-price="50000"
        data-image="assets/images/products/Cake1.png"
      >

      <div class="card-content">
        <h4>Pinky Cream Cherry Milk</h4>
        <p class="price">Rp50.000</p>
      </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Pinky Cream Cherry Milk">
      <input type="hidden" name="price" value="50000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake2.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Blushing Strawberry Cream"
        data-price="45500"
        data-image="assets/images/products/Cake2.png"
      >

    <div class="card-content">
      <h4>Blushing Strawberry Cream</h4>
      <p class="price">Rp45.500</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Blushing Strawberry Cream">
      <input type="hidden" name="price" value="45500">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake3.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Gummy Tosca Mixed Flavour"
        data-price="42000"
        data-image="assets/images/products/Cake3.png"
      >

    <div class="card-content">
      <h4>Gummy Tosca Mixed Flavour</h4>
      <p class="price">Rp42.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Gummy Tosca Mixed Flavour">
      <input type="hidden" name="price" value="42000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake4.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Mystery Rose Choco"
        data-price="18000"
        data-image="assets/images/products/Cake4.png"
      >

    <div class="card-content">
      <h4>Mystery Rose Choco</h4>
      <p class="price">Rp18.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Mystery Rose Choco">
      <input type="hidden" name="price" value="18000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake5.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Mini Tutti Frutty"
        data-price="17500"
        data-image="assets/images/products/Cake5.png"
      >

    <div class="card-content">
      <h4>Mini Tutti Frutty</h4>
      <p class="price">Rp17.500</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Mini Tutti Frutty">
      <input type="hidden" name="price" value="17500">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake6.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Raisin Bread"
        data-price="15000"
        data-image="assets/images/products/Cake6.png"
      >

    <div class="card-content">
      <h4>Raisin Bread</h4>
      <p class="price">Rp15.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Raisin Bread">
      <input type="hidden" name="price" value="15000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake7.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Pudding Mocca And Pudding Pelangi"
        data-price="215000"
        data-image="assets/images/products/Cake7.png"
      >

      <div class="card-content">
        <h4>Pudding Mocca And Pudding Pelangi</h4>
        <p class="price">Rp215.000</p>
      </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Pudding Mocca And Pudding Pelangi">
      <input type="hidden" name="price" value="215000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake8.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Lapis Legit Pineapple"
        data-price="350000"
        data-image="assets/images/products/Cake8.png"
      >

    <div class="card-content">
      <h4>Lapis Legit Pineapple</h4>
      <p class="price">Rp350.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Lapis Legit Pineapple">
      <input type="hidden" name="price" value="350000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake9.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Lapis Legit"
        data-price="300000"
        data-image="assets/images/products/Cake9.png"
      >

    <div class="card-content">
      <h4>Lapis Legit</h4>
      <p class="price">Rp300.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Lapis Legit">
      <input type="hidden" name="price" value="300000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake10.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Lapis Legit Surabaya"
        data-price="360000"
        data-image="assets/images/products/Cake10.png"
      >

    <div class="card-content">
      <h4>Lapis Legit Surabaya</h4>
      <p class="price">Rp360.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Lapis Legit Surabaya">
      <input type="hidden" name="price" value="360000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake11.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Lapis Tikar"
        data-price="132000"
        data-image="assets/images/products/Cake11.png"
      >

    <div class="card-content">
      <h4>Lapis Tikar</h4>
      <p class="price">Rp132.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Lapis Tikar">
      <input type="hidden" name="price" value="132000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake12.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Pudding Orange"
        data-price="275000"
        data-image="assets/images/products/Cake12.png"
      >

    <div class="card-content">
      <h4>Pudding Orange</h4>
      <p class="price">Rp275.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Pudding Orange">
      <input type="hidden" name="price" value="275000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake13.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Puding Longan"
        data-price="275000"
        data-image="assets/images/products/Cake13.png"
      >

      <div class="card-content">
        <h4>Puding Longan</h4>
        <p class="price">Rp275.000</p>
      </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Puding Longan">
      <input type="hidden" name="price" value="275000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake14.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Sweet Comb Bread"
        data-price="36000"
        data-image="assets/images/products/Cake14.png"
      >

    <div class="card-content">
      <h4>Sweet Comb Bread</h4>
      <p class="price">Rp36.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Sweet Comb Bread">
      <input type="hidden" name="price" value="36000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake15.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Cheese Cake"
        data-price="370000"
        data-image="assets/images/products/Cake15.png"
      >

    <div class="card-content">
      <h4>Cheese Cake</h4>
      <p class="price">Rp370.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Cheese Cake">
      <input type="hidden" name="price" value="370000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake16.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Sweet Cheese Bread"
        data-price="17000"
        data-image="assets/images/products/Cake16.png"
      >

    <div class="card-content">
      <h4>Sweet Cheese Bread</h4>
      <p class="price">Rp17.000</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Sweet Cheese Bread">
      <input type="hidden" name="price" value="17000">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake17.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Smoked Beef Cheese Bread"
        data-price="19500"
        data-image="assets/images/products/Cake17.png"
      >

    <div class="card-content">
      <h4>Smoked Beef Cheese Bread</h4>
      <p class="price">Rp19.500</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Smoked Beef Cheese Bread">
      <input type="hidden" name="price" value="19500">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

    <div class="card">
      <img src="assets/images/products/Cake18.png" class="product-img">
      <img 
        src="assets/icons/Icon Love without fill.png" 
        class="love"
        data-name="Meisis Cream Bread"
        data-price="18500"
        data-image="assets/images/products/Cake18.png"
      >

    <div class="card-content">
      <h4>Meisis Cream Bread</h4>
      <p class="price">Rp18.500</p>
    </div>

    <form action="add_cart.php" method="POST">
      <input type="hidden" name="name" value="Meisis Cream Bread">
      <input type="hidden" name="price" value="18500">
      <button type="button" class="openModal">Order This</button>
    </form>
    </div>

  </div>

<div class="modal" id="orderModal">
  <div class="modal-box">

    <span class="close" id="closeModal">&times;</span>

    <div class="modal-grid">

      <!-- GAMBAR -->
      <div class="modal-left">
        <img id="modalImg">
      </div>

      <!-- FORM -->
      <div class="modal-right">

        <h2 id="modalTitle"></h2>
        <p id="modalPrice" class="price"></p>

        <form action="add_cart.php" method="POST">

          <input type="hidden" name="name" id="modalProduct">
          <input type="hidden" name="price" id="modalPriceValue">

          <input type="text" name="customer_name" placeholder="Nama Lengkap" required>
          <input type="text" name="address" placeholder="Alamat Lengkap" required>
          <input type="number" name="qty" value="1" min="1" required>

          <button type="submit" class="btn-checkout">Confirm Order</button>

        </form>

      </div>
    </div>

  </div>
</div>

<div id="loginAlert" class="modal">
  <div class="modal-box login-box">
    <span class="close" id="closeLogin">&times;</span>

    <h2>Login Dulu</h2>
    <p>Silakan login untuk melanjutkan</p>

    <a href="account.php" class="btn-primary">Login Sekarang</a>
  </div>
</div>

  <!-- PAGINATION MODERN -->
<div class="pagination">
  <button class="page-btn prev">‹</button>

  <span class="page active">1</span>
  <span class="page">2</span>
  <span class="page">3</span>

  <button class="page-btn next">›</button>
</div>

</section>

<!-- ABOUT (UPDATED) -->
<section class="about" id="aboutSection">

  <div class="about-container">

    <div class="about-text">
      <h2>Tentang Kami</h2>
      <p>
        Velvety Shop offers a variety of traditional savory dishes, including a variety of popular cakes and breads.
        <br><br>
        Everything is faithfully recreated daily from Velvety's original recipes and baked using only the freshest ingredients.
      </p>
    </div>

    <div class="about-img">
      <img src="assets/images/misc/about.png" alt="About Image">
    </div>

  </div>
</section>

<section class="reviews">

  <div class="reviews-container">

    <h2>Customer Reviews</h2>
    <p>What people say about Velvety Shop</p>

    <div class="review-grid">

    <div class="review-card">
      <div class="stars">★★★★★</div>
      <p class="comment">Cakenya enak banget, lembut dan tidak terlalu manis. Favorit aku!</p>
      <h4>- Amanda Putri</h4>
    </div>

    <div class="review-card">
      <div class="stars">★★★★★</div>
      <p class="comment">Packaging rapi dan rasanya premium banget, worth it!</p>
      <h4>- Rizky Pratama</h4>
    </div>

    <div class="review-card">
      <div class="stars">★★★★☆</div>
      <p class="comment">Enak, tapi pengiriman agak lama. Overall tetap bagus.</p>
      <h4>- Siti Nurhaliza</h4>
    </div>

    <div class="review-card">
      <div class="stars">★★★★★</div>
      <p class="comment">Rotinya fresh banget, serasa bakery premium!</p>
      <h4>- Michael Tan</h4>
    </div>

    </div>
  </div>
</section>

<!-- FOOTER -->
<footer>
  <footer class="footer">

  <div class="footer-container">

    <!-- KOLOM 1 -->
    <div class="footer-col">
      <h3>VALVETY SHOP</h3>
      <p>About us</p>
      <p>Stores</p>
      <p>Contact</p>
    </div>

    <!-- KOLOM 2 -->
    <div class="footer-col">
      <h3>HELP CENTER</h3>
      <p>FAQ</p>
      <p>Terms & Conditions</p>
      <p>Privacy Policy</p>
    </div>

    <!-- KOLOM 3 -->
    <div class="footer-col">
      <h3>CONTACT US</h3>

      <div class="footer-item">
        <img src="assets/icons/wa.png">
        <span>+62 831 5172 8404</span>
      </div>

      <div class="footer-item">
        <img src="assets/icons/ig.png">
        <span>@valvetyshop_</span>
      </div>

      <div class="footer-item">
        <img src="assets/icons/meta.png">
        <span>valvetyshop</span>
      </div>

      <h4>Layanan Pengaduan Konsumen</h4>

      <p>Email: marketing@valvetyshop.com</p>
      <p>Direktorat Jenderal Perlindungan Konsumen dan Tertib Niaga</p>
      <p>Kementerian Perdagangan Republik Indonesia</p>
      <p>0831 5172 8404 (WhatsApp)</p>

    </div>

  </div>

</footer>

<script>
  const isLoggedIn = <?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>;
</script>

<script>
document.querySelectorAll(".openModal").forEach(btn => {
  btn.addEventListener("click", function() {

    const card = this.closest(".card");

    const name = card.querySelector("h4").innerText;
    const price = card.querySelector(".price").innerText.replace(/\D/g,'');

    document.getElementById("modalProduct").value = name;
    document.getElementById("modalPriceValue").value = price;

    document.getElementById("modalTitle").innerText = name;
    document.getElementById("modalPrice").innerText = "Rp" + price;

    document.getElementById("orderModal").style.display = "flex";
  });
});
</script>

<script src="script.js"></script>
<script src="auth.js"></script>
</body>
</html>