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
  <title>Dashboard - SB Admin</title>

    <link
      href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap"
      rel="stylesheet"
    />

        <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&family=Playfair+Display:wght@500;600&display=swap"
      rel="stylesheet"
    />

  <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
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

            <div class="collapse" id="collapseLayouts">
              <nav class="sb-sidenav-menu-nested nav">
                <a class="nav-link" href="shop.php">Camping Rental</a>
                <a class="nav-link" href="reservation.php">Restaurant Reservation</a>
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

          <h1 class="mt-4">Monitoring Debit Air Danau Tamblingan, Bali</h1>

          <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active" id="tanggalHari"></li>
          </ol>

          <!-- Banner -->
          <div class="row g-4 mb-4">
            <div class="col-md-8">
              <div class="hero-card">
                <img src="assets/img/Tamblingan Sore.png" class="hero-img">
                <div class="hero-overlay"></div>
                <div class="hero-text">
                  <h1>Monitoring Debit Air</h1>
                  <p>Danau Tamblingan, Bali</p>
                </div>
              </div>
            </div>

            <div class="col-md-4">
              <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
                <iframe
                  src="https://maps.google.com/maps?q=-8.2570585,115.0970101&z=15&output=embed"
                  class="w-100 h-100"
                  style="border:0">
                </iframe>
              </div>
            </div>
          </div>

          <div class="row g-4">

            <div class="col-xl-3 col-md-6">
              <div class="info-card">
                <p class="info-title">1. Level Air Saat Ini</p>
                <div class="info-content">
                  <div class="water-icon">
                    <span id="levelAir">0</span>
                  </div>
                  <h2 class="water-unit">mdpl</h2>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="info-card">
                <p class="info-title">2. Curah Hujan Harian</p>
                <div class="info-content">
                  <img src="assets/img/heavy-rain.png" class="info-icon">
                  <h2 class="water-unit">
                    <span id="curahHujan">0</span> MM
                  </h2>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="info-card">
                <p class="info-title">3. Suhu Lingkungan</p>
                <div class="info-content">
                  <img src="assets/img/temperature.png" class="info-icon">
                  <h2 class="water-unit">
                    <span id="suhu">0</span> °C
                  </h2>
                </div>
              </div>
            </div>

            <div class="col-xl-3 col-md-6">
              <div class="info-card">
                <p class="info-title">4. Kelembaban Udara</p>
                <div class="info-content">
                  <img src="assets/img/humidity.png" class="info-icon">
                  <h2 class="water-unit">
                    <span id="kelembaban">0</span>%
                  </h2>
                </div>
              </div>
            </div>

          </div>

          <!-- CHART + TABLE -->
          <div class="row mt-4 g-4">

            <div class="col-xl-6">
              <div class="card shadow-sm h-100">
                <div class="card-header fw-bold">
                  <i class="fas fa-chart-area me-1"></i>
                  Grafik Kenaikan Debit Air
                </div>
                <div class="card-body">
                  <canvas id="myAreaChart" height="120"></canvas>
                </div>
              </div>
            </div>

            <div class="col-xl-6">
              <div class="card shadow-sm h-100">
                <div class="card-header fw-bold">
                  Histori 7 Hari Terakhir
                </div>

                <div class="card-body p-0">
                  <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 align-middle">
                      <thead class="table-light">
                        <tr>
                          <th>Tanggal</th>
                          <th>Debit</th>
                          <th>Perubahan</th>
                        </tr>
                      </thead>

                      <!-- ISI OTOMATIS -->
                      <tbody id="historyTable"></tbody>

                    </table>
                  </div>
                </div>
              </div>
            </div>

          </div>

        </div>
      </main>
      <br>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="js/scripts.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>

  <!-- DATA DINAMIS -->
  <script src="js/dashboard.js"></script>

</body>

</html>