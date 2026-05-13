<!doctype html>
<html lang="en">
<?php
session_start();

$isLogin = false;
$nama_user = "Guest";

if (isset($_SESSION['id_user'])) {

    $isLogin = true;

    if (isset($_SESSION['username'])) {
        $nama_user = $_SESSION['username'];
    }

}
?>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <title>Feedback - Tamblingan Lake</title>

      <link
      href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap"
      rel="stylesheet"
    />
          <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&family=Playfair+Display:wght@500;600&display=swap"
      rel="stylesheet"
    />
  <link href="css/styles.css" rel="stylesheet" />
  <link href="css/utama.css" rel="stylesheet" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
  <!-- Navbar -->
  <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
    <a class="navbar-brand ps-3 d-flex align-items-center gap-2" href="../index.php">
      <img src="../assets/foto/pngegg 1.png" alt="Logo" class="nav-logo" />
      <span>Tamblingan Lake</span>
    </a>

    <div class="ms-auto">
      <button class="btn btn-link btn-sm" id="sidebarToggle">
        <i class="fas fa-bars"></i>
      </button>
    </div>
  </nav>

  <div id="layoutSidenav">
    <!-- Sidebar -->
    <div id="layoutSidenav_nav">
      <nav class="sb-sidenav accordion">
        <div class="sb-sidenav-menu">
           <a href="../profile.php" class="sidebar-user-link">

  <div class="sidebar-user">

  <?php if ($isLogin): ?>

    <?php if (!empty($_SESSION['foto'])): ?>

      <img 
        src="../assets/foto/<?= $_SESSION['foto']; ?>" 
        class="sidebar-avatar-img"
      >

    <?php else: ?>

      <div class="sidebar-avatar login">
        <i class="fas fa-user-check"></i>
      </div>

    <?php endif; ?>

    <h5><?= $nama_user; ?></h5>
    <p>Sudah Login</p>

  <?php else: ?>

    <div class="sidebar-avatar guest">
      <i class="fas fa-user"></i>
    </div>

    <h5>Guest</h5>
    <p>Belum Login</p>

  <?php endif; ?>

</div>

</a>
          <div class="nav">
            <a class="nav-link" href="index.php">
              <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
              Dashboard
            </a>
            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts" aria-expanded="false" aria-controls="collapseLayouts">
              <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
              Shop
              <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>
            <div class="collapse" id="collapseLayouts" aria-labelledby="headingOne" data-bs-parent="#sidenavAccordion">
              <nav class="sb-sidenav-menu-nested nav">
                <a class="nav-link" href="shop.php"> Camping Rental </a>

                <a class="nav-link" href="reservation.php">Restaurant Reservaion</a>
              </nav>
            </div>
            <a class="nav-link" href="qris.php">
              <div class="sb-nav-link-icon">
                <i class="fas fa-qrcode"></i>
              </div>
              QRIS Pembayaran
            </a>
            <a class="nav-link" href="feedback.php">
              <div class="sb-nav-link-icon">
                <i class="fas fa-comments"></i>
              </div>
              Feedback
            </a>
            <a class="nav-link back-link" href="../index.php">
  <div class="sb-nav-link-icon">
    <i class="fas fa-arrow-left"></i>
  </div>
  Kembali
</a>
          </div>
        </div>
      </nav>
    </div>

    <!-- Content -->
    <div id="layoutSidenav_content">
      <main>
        <div class="container-fluid px-4">
          <h1 class="mt-4">Feedback Pengunjung</h1>
          <p class="text-muted mb-4">Berikan rating dan saran Anda untuk Danau Tamblingan.</p>

          <div class="row g-4">

            <div class="col-lg-7">
              <div class="feedback-card">
                <h3 class="feedback-title mb-4">Bagaimana pengalaman Anda?</h3>

                <label class="mb-2 fw-semibold">Nama</label>
                <input id="nameInput" type="text" class="form-control mb-4" placeholder="Masukkan nama..." />

                <label class="mb-3 fw-semibold">Rating</label>

                <div id="userRating" class="rating-box mb-2">
                  <span class="star" data-value="1">&#9733;</span>
                  <span class="star" data-value="2">&#9733;</span>
                  <span class="star" data-value="3">&#9733;</span>
                  <span class="star" data-value="4">&#9733;</span>
                  <span class="star" data-value="5">&#9733;</span>
                </div>

                <p id="ratingText" class="text-muted fw-semibold mb-4">Belum memberi rating</p>

                <label class="mt-3 mb-2 fw-semibold">Saran / Kritik</label>
                <textarea id="commentInput" class="form-control mb-4" rows="5" placeholder="Tuliskan masukan Anda..."></textarea>

                <button id="sendBtn" class="btn-send">Kirim Feedback</button>
              </div>
            </div>



            <div class="col-lg-5" id="reviewList">
              <div class="score-card mb-4" id="scoreCard" data-total="324" data-score="1555.2">
                <h1 id="avgScore">4.8</h1>

                <div class="score-stars">⭐⭐⭐⭐⭐</div>

                <p id="totalReview" class="mb-0">Dari 324 ulasan pengunjung</p>
              </div>

              <div class="review-card">
                <h6 class="fw-bold">Wira - Denpasar</h6>
                <div class="review-stars">⭐⭐⭐⭐⭐</div>
                <p class="mt-2 mb-0">Saya sangat senang kesini bersama cewek baru saya,doakan semoga saya langgeng teman teman</p>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <!-- Toast -->
  <div class="toast-container position-fixed bottom-0 end-0 p-3">
    <div id="feedbackToast" class="toast">
      <div class="toast-header">
        <strong class="me-auto">Feedback</strong>
        <button type="button" class="btn-close" data-bs-dismiss="toast"></button>
      </div>
      <div class="toast-body">Feedback berhasil dikirim 🎉</div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/scripts.js"></script>

  <script>
    document.addEventListener("DOMContentLoaded", function() {
      let rating = 0;

      const stars = document.querySelectorAll(".star");
      const ratingText = document.getElementById("ratingText");
      const sendBtn = document.getElementById("sendBtn");

      const nameInput = document.getElementById("nameInput");
      const commentInput = document.getElementById("commentInput");
      const reviewList = document.getElementById("reviewList");

      const textMap = {
        1: "Sangat Buruk 😞",
        2: "Kurang 😐",
        3: "Cukup 🙂",
        4: "Bagus 😍",
        5: "Sangat Bagus 🔥",
      };


      stars.forEach((star) => {
        star.addEventListener("click", function() {
          rating = Number(this.dataset.value);

          stars.forEach((s, index) => {
            if (index < rating) {
              s.classList.add("active");
            } else {
              s.classList.remove("active");
            }
          });

          ratingText.innerText = textMap[rating];
        });
      });


      sendBtn.addEventListener("click", function() {
        const name = nameInput.value.trim();
        const comment = commentInput.value.trim();

        if (!name || !comment || rating === 0) {
          alert("Isi nama, rating, dan komentar dulu ya.");
          return;
        }

        let starHTML = "";
        for (let i = 0; i < rating; i++) {
          starHTML += "⭐";
        }

        const newReview = document.createElement("div");
        newReview.className = "review-card";
        newReview.innerHTML = `
      <h6 class="fw-bold">${name}</h6>
      <div class="review-stars">${starHTML}</div>
      <p class="mt-2 mb-0">${comment}</p>
    `;

       sendBtn.addEventListener("click", function() {
  const name = nameInput.value.trim();
  const comment = commentInput.value.trim();

  if (!name || !comment || rating === 0) {
    alert("Isi nama, rating, dan komentar dulu ya.");
    return;
  }

  let starHTML = "";
  for (let i = 0; i < rating; i++) {
    starHTML += "⭐";
  }

  const newReview = document.createElement("div");
  newReview.className = "review-card";

  newReview.innerHTML = `
    <h6 class="fw-bold">${name}</h6>
    <div class="review-stars">${starHTML}</div>
    <p class="mt-2 mb-0">${comment}</p>
  `;

  const scoreCard = document.getElementById("scoreCard");
  scoreCard.insertAdjacentElement("afterend", newReview);

  // UPDATE RATING
  let totalReview = parseInt(scoreCard.dataset.total);
  let totalScore = parseFloat(scoreCard.dataset.score);

  totalReview += 1;
  totalScore += rating;

  let avg = (totalScore / totalReview).toFixed(1);

  scoreCard.dataset.total = totalReview;
  scoreCard.dataset.score = totalScore;

  document.getElementById("avgScore").innerText = avg;

  document.getElementById("totalReview").innerText =
    `Dari ${totalReview} ulasan pengunjung`;

  // reset form
  nameInput.value = "";
  commentInput.value = "";
  rating = 0;

  ratingText.innerText = "Belum memberi rating";

  stars.forEach((s) => s.classList.remove("active"));
});
      });
    });
  </script>
</body>

</html>