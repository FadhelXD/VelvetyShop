<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Account - Velvety Shop</title>

<!-- FONT -->
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">

<!-- ICON -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

/* RESET */
* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Inter', sans-serif;
}

/* WRAPPER */
.auth-wrapper {
  display: flex;
  height: 100vh;
}

/* LEFT */
.left {
  flex: 1;
  background: linear-gradient(135deg, #8B3A1F, #5a2a18);
  display: flex;
  justify-content: center;
  align-items: center;
  padding: 60px;
  color: white;
}

.left-content {
  max-width: 420px;
}

.left h1 {
  font-family: 'Playfair Display', serif;
  font-size: 50px;
  line-height: 1.2;
}

.left p {
  margin-top: 20px;
  color: #eee;
  font-size: 15px;
}

/* RIGHT */
.right {
  flex: 1;
  background: #f5e1c8;
  display: flex;
  justify-content: center;
  align-items: center;
  position: relative;
}

/* CLOSE BUTTON */
.close-btn {
  position: absolute;
  top: 20px;
  right: 25px;
  width: 42px;
  height: 42px;
  background: white;
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  cursor: pointer;
  font-size: 18px;
  box-shadow: 0 5px 20px rgba(0,0,0,0.2);
  transition: 0.2s;
  z-index: 10;
}

.close-btn:hover {
  background: #FF3B3B;
  color: white;
}

/* FORM BOX */
.form-box {
  width: 360px;
  background: white;
  padding: 30px;
  border-radius: 20px;
  box-shadow: 0 20px 50px rgba(0,0,0,0.15);
}

/* TITLE */
.form-box h2 {
  margin-bottom: 5px;
}

.sub {
  font-size: 13px;
  color: #777;
  margin-bottom: 20px;
}

/* INPUT GROUP */
.input-group {
  position: relative;
  margin-bottom: 12px;
}

.input-group i {
  position: absolute;
  top: 50%;
  left: 12px;
  transform: translateY(-50%);
  color: #888;
}

.input-group input {
  width: 100%;
  padding: 13px 13px 13px 40px;
  border-radius: 10px;
  border: 1px solid #ddd;
  outline: none;
}

.input-group input:focus {
  border-color: #FF3B3B;
}

/* BUTTON */
.form-box button {
  width: 100%;
  padding: 13px;
  border: none;
  background: #FF3B3B;
  color: white;
  border-radius: 10px;
  cursor: pointer;
  font-weight: 500;
  transition: 0.2s;
}

.form-box button:hover {
  background: #cc2f2f;
}

/* LINK */
.link {
  margin-top: 10px;
  font-size: 13px;
  color: #555;
  cursor: pointer;
  text-align: center;
}

.link:hover {
  text-decoration: underline;
}

/* MESSAGE */
.msg {
  font-size: 13px;
  margin-top: 10px;
  text-align: center;
  color: red;
}

/* HIDDEN */
.hidden {
  display: none;
}

</style>
</head>

<body>

<div class="auth-wrapper">

  <!-- LEFT -->
  <div class="left">
    <div class="left-content">
      <h1>Welcome to<br>Velvety Shop</h1>
      <p>Login untuk menikmati pengalaman belanja terbaik dan promo eksklusif kami.</p>
    </div>
  </div>

  <!-- RIGHT -->
  <div class="right">

    <!-- CLOSE -->
    <div class="close-btn" onclick="goBack()">✕</div>

    <div class="form-box">

      <!-- LOGIN -->
      <div id="loginBox">
        <h2>Login</h2>
        <div class="sub">Masuk ke akun Anda</div>

        <div class="input-group">
          <i class="fa fa-user"></i>
          <input type="text" id="loginUser" placeholder="User ID">
        </div>

        <div class="input-group">
          <i class="fa fa-lock"></i>
          <input type="password" id="loginPass" placeholder="Password">
        </div>

        <button onclick="login()">Login</button>

        <div class="link" onclick="showRegister()">Belum punya akun? Register</div>
        <div class="link" onclick="showChange()">Ganti Password</div>

        <p class="msg" id="loginMsg"></p>
      </div>

      <!-- REGISTER -->
      <div id="registerBox" class="hidden">
        <h2>Register</h2>
        <div class="sub">Buat akun baru</div>

        <div class="input-group">
          <i class="fa fa-user"></i>
          <input type="text" id="regUser" placeholder="User ID">
        </div>

        <div class="input-group">
          <i class="fa fa-lock"></i>
          <input type="password" id="regPass" placeholder="Password">
        </div>

        <button onclick="register()">Register</button>

        <div class="link" onclick="showLogin()">Sudah punya akun? Login</div>

        <p class="msg" id="regMsg"></p>
      </div>

      <!-- CHANGE PASSWORD -->
      <div id="changeBox" class="hidden">
        <h2>Ganti Password</h2>
        <div class="sub">Update password Anda</div>

        <div class="input-group">
          <i class="fa fa-user"></i>
          <input type="text" id="chgUser" placeholder="User ID">
        </div>

        <div class="input-group">
          <i class="fa fa-lock"></i>
          <input type="password" id="oldPass" placeholder="Password Lama">
        </div>

        <div class="input-group">
          <i class="fa fa-lock"></i>
          <input type="password" id="newPass" placeholder="Password Baru">
        </div>

        <button onclick="changePassword()">Ganti Password</button>

        <div class="link" onclick="showLogin()">Kembali ke Login</div>

        <p class="msg" id="chgMsg"></p>
      </div>

    </div>

  </div>

</div>

<script>

/* SWITCH */
function showRegister() {
  loginBox.classList.add("hidden");
  registerBox.classList.remove("hidden");
}

function showLogin() {
  loginBox.classList.remove("hidden");
  registerBox.classList.add("hidden");
  changeBox.classList.add("hidden");
}

function showChange() {
  loginBox.classList.add("hidden");
  changeBox.classList.remove("hidden");
}

/* CLOSE */
function goBack() {
  window.location.href = "index.php";
}

/* LOGIN */
function login() {
  fetch("login.php", {
    method: "POST",
    headers: {"Content-Type":"application/x-www-form-urlencoded"},
    body: `username=${loginUser.value}&password=${loginPass.value}`
  })
  .then(res => res.text())
  .then(res => {
    if (res === "success") {
      window.location.href = "dashboard.php";
    } else {
      loginMsg.innerText = "Login gagal!";
    }
  });
}

/* REGISTER */
function register() {
  fetch("register.php", {
    method: "POST",
    headers: {"Content-Type":"application/x-www-form-urlencoded"},
    body: `username=${regUser.value}&password=${regPass.value}`
  })
  .then(res => res.text())
  .then(res => {
    regMsg.innerText = (res === "exists") ? "User sudah ada!" : "Berhasil daftar!";
  });
}

/* CHANGE PASSWORD */
function changePassword() {
  fetch("change_password.php", {
    method: "POST",
    headers: {"Content-Type":"application/x-www-form-urlencoded"},
    body: `username=${chgUser.value}&old=${oldPass.value}&new=${newPass.value}`
  })
  .then(res => res.text())
  .then(res => {
    chgMsg.innerText = (res === "success") ? "Password berhasil diubah!" : "Gagal!";
  });
}

</script>

</body>
</html>