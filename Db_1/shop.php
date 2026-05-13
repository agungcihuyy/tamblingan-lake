<?php
session_start();
include "../includes/koneksi.php";



$isLogin = false;
$nama_user = "Guest";

if (isset($_SESSION['id_user'])) {

    $isLogin = true;

    if (isset($_SESSION['username'])) {
        $nama_user = $_SESSION['username'];
    }

}


$query = mysqli_query(
  $conn,
  "SELECT * FROM products 
     WHERE kategori='camping'
     ORDER BY id_product DESC"
);
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Tamblingan Lake</title>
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
  <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet" />
  <link rel="stylesheet" href="../style.css" />
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

  <!-- NAVBAR -->
  <nav class="sb-topnav navbar navbar-expand">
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

    <!-- SIDEBAR -->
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
              <div class="sb-nav-link-icon">
                <i class="fas fa-tachometer-alt"></i>
              </div>
              Dashboard
            </a>

            <a class="nav-link collapsed"
              href="#"
              data-bs-toggle="collapse"
              data-bs-target="#collapseLayouts">
              <div class="sb-nav-link-icon">
                <i class="fas fa-shopping-cart"></i>
              </div>
              Shop
              <div class="sb-sidenav-collapse-arrow">
                <i class="fas fa-angle-down"></i>
              </div>
            </a>

            <div class="collapse show" id="collapseLayouts">
              <nav class="sb-sidenav-menu-nested nav">
                <a class="nav-link active" href="shop.php">
                  Camping Rental
                </a>
                <a class="nav-link" href="reservation.php">
                  Restaurant Reservation
                </a>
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

    <!-- CONTENT -->
    <div id="layoutSidenav_content">
      <main>

        <section class="products-section">
          <h2 class="section-title">ALL ITEMS</h2>
          <p class="section-subtitle">
            Check out everything we've got in store
          </p>

          <div class="products-grid">

            <?php if (mysqli_num_rows($query) > 0): ?>
              <?php while ($row = mysqli_fetch_assoc($query)): ?>

                <div class="product-card" data-aos="zoom-in">

                  <img
                    src="assets/img/<?= htmlspecialchars($row['gambar']); ?>"
                    alt="<?= htmlspecialchars($row['nama_product']); ?>"
                    class="product-img" />

                  <div class="product-body">

                    <h4>
                      <?= strtoupper(htmlspecialchars($row['nama_product'])); ?>
                    </h4>

                    <div class="product-meta">
                      <span>Stock: <?= $row['stok']; ?></span>

                      <span class="price">
                        Rp <?= number_format($row['harga'], 0, ',', '.'); ?>
                      </span>
                    </div>

                    <p class="product-desc">
                      <?= htmlspecialchars($row['deskripsi']); ?>
                    </p>

                    <div class="product-status">
                      <span>Status</span>

                      <?php if ($row['status'] == 'available'): ?>
                        <span class="available">Tersedia</span>
                      <?php else: ?>
                        <span class="text-danger">Habis</span>
                      <?php endif; ?>
                    </div>

                    <div class="product-action">
                      <a href="shop_det.php?id=<?= $row['id_product']; ?>"
                        class="product-btn btn-detail">
                        DETAIL
                      </a>
                    </div>

                  </div>
                </div>

              <?php endwhile; ?>
            <?php else: ?>

              <h4 class="text-center mt-5">
                Produk belum tersedia
              </h4>

            <?php endif; ?>

          </div>
        </section>

      </main>
    </div>
  </div>

  <script src="js/scripts.js"></script>
  <script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    AOS.init({
      duration: 800,
      once: true
    });
  </script>

</body>

</html>