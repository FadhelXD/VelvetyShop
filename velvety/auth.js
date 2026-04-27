function login() {
  fetch("login.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "username=" + encodeURIComponent(document.getElementById("loginUser").value) +
          "&password=" + encodeURIComponent(document.getElementById("loginPass").value)
  })
  .then(res => res.text())
  .then(res => {
    console.log("LOGIN:", res);

    if (res === "success") {
      window.location.href = "dashboard.php";
    } else if (res === "wrong") {
      document.getElementById("loginMsg").innerText = "Password salah!";
    } else if (res === "notfound") {
      document.getElementById("loginMsg").innerText = "User tidak ditemukan!";
    } else if (res === "no_data") {
      document.getElementById("loginMsg").innerText = "Isi semua field!";
    } else {
      document.getElementById("loginMsg").innerText = "Error: " + res;
    }
  });
}

function register() {
  fetch("register.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/x-www-form-urlencoded"
    },
    body: "username=" + encodeURIComponent(document.getElementById("regUser").value) +
          "&password=" + encodeURIComponent(document.getElementById("regPass").value)
  })
  .then(res => res.text())
  .then(res => {
    console.log("REGISTER:", res);

    if (res === "exists") {
      document.getElementById("regMsg").innerText = "User sudah dipakai!";
    } else {
      document.getElementById("regMsg").innerText = "Berhasil daftar!";
    }
  });
}