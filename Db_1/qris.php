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
  <title>QRIS Pembayaran</title>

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
          <h1 class="mt-4">QRIS Pembayaran Tiket</h1>
          <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Scan QR untuk masuk Danau Tamblingan</li>
          </ol>

          <div class="row g-4">
            <!-- kiri -->
            <div class="col-lg-7">
              <div class="card border-0 shadow-sm rounded-4 p-4 h-100" style="background: #f8f8f2">
                <h3 class="fw-bold mb-3" style="color: #18392b">Pembayaran Tiket Masuk</h3>

                <p style="color: #666; font-size: 17px">Scan QRIS berikut untuk melakukan pembayaran tiket masuk kawasan wisata Danau Tamblingan.</p>

                <div class="row mt-4 text-center">
                  <div class="col-md-4">
                    <div class="p-3 rounded-4" style="background: white">
                      <i class="fas fa-ticket-alt fa-2x mb-2" style="color: #2f6f52"></i>
                      <h5>Lokal</h5>
                      <strong>Rp10.000</strong>
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="p-3 rounded-4" style="background: white">
                      <i class="fas fa-ticket-alt fa-2x mb-2" style="color: #2f6f52"></i>
                      <h5>Dosmestik</h5>
                      <strong>Rp25.000</strong>
                    </div>
                  </div>

                  <div class="col-md-4">
                    <div class="p-3 rounded-4" style="background: white">
                      <i class="fas fa-car fa-2x mb-2" style="color: #2f6f52"></i>
                      <h5>Parkir</h5>
                      <strong>Rp5.000</strong>
                    </div>
                  </div>
                </div>

                <div class="mt-4 p-3 rounded-4" style="background: white">
                  <h5 class="fw-bold mb-3">Cara Bayar</h5>

                  <p>1. Buka aplikasi Mobile Banking / E-Wallet</p>
                  <p>2. Pilih menu Scan QRIS</p>
                  <p>3. Scan QR Code</p>
                  <p>4. Masukkan nominal pembayaran</p>
                  <p>5. Tunjukkan bukti pembayaran di loket masuk</p>
                </div>
              </div>
            </div>


            <div class="col-lg-5">
              <div class="card border-0 shadow-sm rounded-4 p-4 text-center h-100" style="background: #f8f8f2">
                <h4 class="fw-bold mb-4" style="color: #18392b">Scan QRIS</h4>

                <img src="assets/img/Tipe-QRIS-statis-small-large.jpg" class="img-fluid rounded-4 shadow-sm mx-auto" style="max-width: 320px" />

                <p class="mt-4 text-muted">Mendukung pembayaran:</p>

                <div class="d-flex justify-content-center gap-3 fs-3">
                  <i class="fas fa-wallet" style="color: #2f6f52"></i>
                  <i class="fas fa-mobile-alt" style="color: #2f6f52"></i>
                  <i class="fas fa-credit-card" style="color: #2f6f52"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/scripts.js"></script>
</body>

</html>