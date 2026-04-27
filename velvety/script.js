document.addEventListener("DOMContentLoaded", () => {

  const loginAlert = document.getElementById("loginAlert");
  const closeLogin = document.getElementById("closeLogin");

  const modal = document.getElementById("orderModal");
  const closeModal = document.getElementById("closeModal");

  const modalImg = document.getElementById("modalImg");
  const modalTitle = document.getElementById("modalTitle");
  const modalPrice = document.getElementById("modalPrice");

  /* =========================
     🛒 ORDER BUTTON (FIX UTAMA)
  ========================= */
  document.querySelectorAll(".card button").forEach(button => {
    button.addEventListener("click", (e) => {

      const card = button.closest(".card");

      // ❌ BELUM LOGIN → tampilkan LOGIN popup saja
      if (!isLoggedIn) {
        e.preventDefault();
        modal.style.display = "none"; // pastikan modal tidak muncul
        loginAlert.style.display = "flex";
        return;
      }

      // ✅ SUDAH LOGIN → tampilkan ORDER modal
      modalImg.src = card.querySelector(".product-img").src;
      modalTitle.innerText = card.querySelector("h4").innerText;
      modalPrice.innerText = card.querySelector(".price").innerText;

      modal.style.display = "flex";
    });
  });

  /* =========================
     ❤️ WISHLIST
  ========================= */
  document.querySelectorAll(".love").forEach(icon => {
    icon.addEventListener("click", () => {

      if (!isLoggedIn) {
        loginAlert.style.display = "flex";
        return;
      }

      const name = icon.dataset.name;
      const price = icon.dataset.price;
      const image = icon.dataset.image;

      fetch("add_wishlist.php", {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded"
        },
        body: `name=${encodeURIComponent(name)}&price=${encodeURIComponent(price)}&image=${encodeURIComponent(image)}`
      })
      .then(res => res.text())
      .then(res => {
        if (res === "exists") {
          alert("Sudah ada di wishlist");
          return;
        }
        icon.src = "assets/icons/Icon Love with fill.png";
      });

    });
  });

  /* =========================
     ❌ CLOSE LOGIN POPUP
  ========================= */
  if (closeLogin) {
    closeLogin.onclick = () => {
      loginAlert.style.display = "none";
    };
  }

  /* =========================
     ❌ CLOSE ORDER MODAL
  ========================= */
  if (closeModal) {
    closeModal.onclick = () => {
      modal.style.display = "none";
    };
  }

  /* =========================
     🔥 CONFIRM ORDER
  ========================= */
  const confirmBtn = document.querySelector(".btn-checkout");

  if (confirmBtn) {
    confirmBtn.addEventListener("click", () => {

      if (!isLoggedIn) {
        modal.style.display = "none";
        loginAlert.style.display = "flex";
        return;
      }

      alert("Order berhasil!");
      modal.style.display = "none";
    });
  }

  /* =========================
     CLICK OUTSIDE MODAL
  ========================= */
  window.onclick = (e) => {
    if (e.target === modal) modal.style.display = "none";
    if (e.target === loginAlert) loginAlert.style.display = "none";
  };

});


/* =========================
   PAGINATION
========================= */
window.addEventListener("load", () => {

  const cards = document.querySelectorAll(".products .card");
  const pages = document.querySelectorAll(".page");
  const prev = document.querySelector(".prev");
  const next = document.querySelector(".next");

  let currentPage = 1;
  const perPage = 6;
  const totalPage = Math.ceil(cards.length / perPage);

  function showPage(page) {
    currentPage = page;

    cards.forEach((card, i) => {
      if (i >= (page - 1) * perPage && i < page * perPage) {
        card.style.display = "block";
      } else {
        card.style.display = "none";
      }
    });

    pages.forEach(p => p.classList.remove("active"));
    if (pages[page - 1]) {
      pages[page - 1].classList.add("active");
    }
  }

  showPage(1);

  pages.forEach((btn, index) => {
    btn.addEventListener("click", () => {
      showPage(index + 1);
    });
  });

  if (prev) {
    prev.onclick = () => {
      if (currentPage > 1) showPage(currentPage - 1);
    };
  }

  if (next) {
    next.onclick = () => {
      if (currentPage < totalPage) showPage(currentPage + 1);
    };
  }

});

const buttons = document.querySelectorAll("button[type='submit'], button[type='button']");

document.querySelectorAll(".card button").forEach(btn => {
  btn.addEventListener("click", function() {

    const card = this.closest(".card");

    const name = card.querySelector("h4").innerText;
    const priceText = card.querySelector(".price").innerText;
    const price = priceText.replace(/[^\d]/g, "");

    document.getElementById("modalTitle").innerText = name;
    document.getElementById("modalPrice").innerText = priceText;

    document.getElementById("modalProduct").value = name;
    document.getElementById("modalPriceValue").value = price;

    document.getElementById("orderModal").style.display = "flex";
  });
});

let currentSlide = 0;
const slides = document.querySelectorAll(".slide");
const dots = document.querySelectorAll(".dot");

function showSlide(index) {
  slides.forEach((slide, i) => {
    slide.style.display = "none";
    dots[i].classList.remove("active");
  });

  slides[index].style.display = "block";
  dots[index].classList.add("active");
}

// 🔥 WAJIB: biar bisa dipanggil dari HTML (onclick)
window.moveSlide = function(index) {
  currentSlide = index;
  showSlide(currentSlide);
};

// AUTO SLIDE
setInterval(() => {
  currentSlide = (currentSlide + 1) % slides.length;
  showSlide(currentSlide);
}, 3000);

// pertama kali load
showSlide(0);

function scrollToAbout() {
  document.getElementById("aboutSection").scrollIntoView({
    behavior: "smooth"
  });
}

function scrollToProducts() {
  document.getElementById("productsSection").scrollIntoView({
    behavior: "smooth"
  });
}

const user = localStorage.getItem("login");
const usernameText = document.getElementById("usernameText");
const logoutBtn = document.getElementById("logoutBtn");

// kalau sudah login
if(user){
  usernameText.innerText = user;   // tampilkan nama
  logoutBtn.style.display = "flex"; // munculin logout
}