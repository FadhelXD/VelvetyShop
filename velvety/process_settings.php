<?php
session_start();
include "config.php";

// CEK LOGIN
if (!isset($_SESSION['user'])) {
  header("Location: index.php");
  exit;
}

$username = $_SESSION['user'];

$nickname = $_POST['nickname'] ?? '';
$password = $_POST['password'] ?? '';
$confirm  = $_POST['confirm_password'] ?? '';
$old      = $_POST['old_password'] ?? '';

// ================== VALIDASI NICKNAME ==================
if (empty($nickname)) {
  $_SESSION['error'] = "Nama panggilan tidak boleh kosong!";
  header("Location: settings.php");
  exit;
}

// ================== UPLOAD FOTO ==================
$photoName = null;

if (!empty($_FILES['photo']['name'])) {

  $file = $_FILES['photo'];
  $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  // VALIDASI EXTENSION
  $allowed = ['jpg','jpeg','png'];
  if (!in_array($ext, $allowed)) {
    $_SESSION['error'] = "Format gambar harus JPG / PNG!";
    header("Location: settings.php");
    exit;
  }

  // VALIDASI SIZE (max 2MB)
  if ($file['size'] > 2 * 1024 * 1024) {
    $_SESSION['error'] = "Ukuran gambar maksimal 2MB!";
    header("Location: settings.php");
    exit;
  }

  // RENAME FILE
  $photoName = time() . "_" . rand(1000,9999) . "." . $ext;

  move_uploaded_file($file['tmp_name'], "uploads/" . $photoName);
}

// ================== CEK APA USER GANTI PASSWORD ==================
if (!empty($password)) {

  // WAJIB ISI PASSWORD LAMA
  if (empty($old)) {
    $_SESSION['error'] = "Isi password lama untuk mengganti password!";
    header("Location: settings.php");
    exit;
  }

  // AMBIL PASSWORD DARI DB
  $get = $conn->prepare("SELECT password FROM users WHERE username=?");
  $get->bind_param("s", $username);
  $get->execute();
  $res = $get->get_result()->fetch_assoc();

  // CEK PASSWORD LAMA
  if (!password_verify($old, $res['password'])) {
    $_SESSION['error'] = "Password lama salah!";
    header("Location: settings.php");
    exit;
  }

  // VALIDASI PASSWORD BARU
  if ($password !== $confirm) {
    $_SESSION['error'] = "Konfirmasi password tidak cocok!";
    header("Location: settings.php");
    exit;
  }

  if (strlen($password) < 6) {
    $_SESSION['error'] = "Password minimal 6 karakter!";
    header("Location: settings.php");
    exit;
  }

  $hashed = password_hash($password, PASSWORD_DEFAULT);

  // UPDATE DENGAN PASSWORD
  if ($photoName) {
    $query = $conn->prepare("UPDATE users SET nickname=?, password=?, photo=? WHERE username=?");
    $query->bind_param("ssss", $nickname, $hashed, $photoName, $username);
  } else {
    $query = $conn->prepare("UPDATE users SET nickname=?, password=? WHERE username=?");
    $query->bind_param("sss", $nickname, $hashed, $username);
  }

} else {

  // UPDATE TANPA PASSWORD
  if ($photoName) {
    $query = $conn->prepare("UPDATE users SET nickname=?, photo=? WHERE username=?");
    $query->bind_param("sss", $nickname, $photoName, $username);
  } else {
    $query = $conn->prepare("UPDATE users SET nickname=? WHERE username=?");
    $query->bind_param("ss", $nickname, $username);
  }
}

// ================== EKSEKUSI ==================
if ($query->execute()) {
  $_SESSION['success'] = "Perubahan berhasil disimpan!";
} else {
  $_SESSION['error'] = "Gagal menyimpan perubahan!";
}

header("Location: settings.php");
exit;