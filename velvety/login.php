<?php
session_start();
include "db.php";

/* VALIDASI */
if (!isset($_POST['username']) || !isset($_POST['password'])) {
  echo "no_data";
  exit;
}

$user = trim($_POST['username']);
$pass = trim($_POST['password']);

if ($user === "" || $pass === "") {
  echo "no_data";
  exit;
}

/* QUERY */
$stmt = $conn->prepare("SELECT username, password FROM users WHERE username = ?");
$stmt->bind_param("s", $user);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {

  $data = $result->fetch_assoc();

  if (password_verify($pass, $data['password'])) {
    $_SESSION['user'] = $data['username'];
    echo "success";
  } else {
    echo "wrong";
  }

} else {
  echo "notfound";
}

$stmt->close();
$conn->close();
?>