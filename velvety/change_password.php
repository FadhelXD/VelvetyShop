<?php
include "db.php";

$user = $_POST['username'];
$old = $_POST['old'];
$new = password_hash($_POST['new'], PASSWORD_DEFAULT);

$result = $conn->query("SELECT * FROM users WHERE username='$user'");

if ($result->num_rows > 0) {
  $data = $result->fetch_assoc();

  if (password_verify($old, $data['password'])) {

    $conn->query("UPDATE users SET password='$new' WHERE username='$user'");
    echo "success";

  } else {
    echo "wrong";
  }

} else {
  echo "notfound";
}
?>