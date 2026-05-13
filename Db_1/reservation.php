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

// unset($_SESSION['cart']);
$cartCount = 0;

if (isset($_SESSION['cart'])) {



  foreach ($_SESSION['cart'] as $item) {

    // PRODUCT
    if (isset($item['type']) && $item['type'] == 'product') {
      $cartCount += $item['qty'];
    }

    // RESERVATION
    if (isset($item['type']) && $item['type'] == 'reservation') {
      $cartCount += 1;
    }
  }
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

  if (!isset($_SESSION['id_user'])) {

    echo "<script>
    alert('Silahkan login terlebih dahulu');
    window.location='../login.php';
    </script>";

    exit;
  }

  // AMBIL DATA FORM
$id_user = $_SESSION['id_user'];
  $id_restaurant = (int)$_POST['id_restaurant'];
  $tanggal = $_POST['tanggal'];
  $jam = $_POST['jam'];
  $jumlah = (int)$_POST['jumlah'];

  // AMBIL HARGA DARI DATABASE RESTORAN
$query_resto = mysqli_query($conn, "SELECT harga1, harga2, harga3 FROM restaurants WHERE id_restaurant = '$id_restaurant'");
$data_resto = mysqli_fetch_assoc($query_resto);
  
  // Jika harga1 ada di DB, gunakan itu. Jika tidak, gunakan default (misal 10000)
$harga_total_paket = $data_resto['harga1'] + $data_resto['harga2'] + $data_resto['harga3'];

$total_harga_reservasi = $harga_total_paket * $jumlah;

  // QUERY INSERT
 $query = "INSERT INTO reservation 
(id_user, id_restaurant, tanggal, jam, jumlah_orang, harga_reservasi) 
VALUES 
('$id_user', '$id_restaurant', '$tanggal', '$jam', '$jumlah', '$total_harga_reservasi')";

  $result = mysqli_query($conn, $query);

  if ($result) {
    if (!isset($_SESSION['cart'])) {
      $_SESSION['cart'] = [];
    }

    $_SESSION['cart'][] = [
      'type' => 'reservation',
      'id_restaurant' => $id_restaurant,
      'tanggal' => $tanggal,
      'jam' => $jam,
      'jumlah' => $jumlah,
      'harga' => $total_harga_reservasi // Simpan harga ke session cart
    ];
// ... kode selanjutnya ...
    echo "<script>
    alert('Reservasi berhasil ditambahkan ke keranjang!');
    window.location='reservation.php';
    </script>";
  } else {
    echo "<script>
    alert('Gagal melakukan reservasi. Silahkan coba lagi.');
    window.location='reservation.php';
    </script>";
  }
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Restaurant Reservation</title>

      <link
      href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap"
      rel="stylesheet"
    />

          <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&family=Playfair+Display:wght@500;600&display=swap"
      rel="stylesheet"
    />
  <link href="css/styles.css" rel="stylesheet">
  <link href="css/utama.css" rel="stylesheet">
  <link href="css/reservation.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed"  >

  <!-- NAVBAR -->
  <nav class="sb-topnav navbar navbar-expand">
    <a class="navbar-brand ps-3 d-flex align-items-center gap-2" href="../index.php">
      <img src="../assets/foto/pngegg 1.png" class="nav-logo" alt="logo">
      <span>Tamblingan Lake</span>
    </a>

   <div class="ms-auto d-flex align-items-center gap-4 pe-3">

  <!-- ICON CART -->
  <a href="#"
    data-bs-toggle="modal"
    data-bs-target="#cartModal"
    class="position-relative text-dark text-decoration-none fs-5">

    <i class="fas fa-shopping-cart"></i>

    <?php if ($cartCount > 0): ?>
      <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        <?= $cartCount ?>
      </span>
    <?php endif; ?>

  </a>

  <button class="btn btn-link btn-sm" id="sidebarToggle">
    <i class="fas fa-bars text-dark"></i>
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
              <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
              Dashboard
            </a>

            <a class="nav-link collapsed"
              href="#"
              data-bs-toggle="collapse"
              data-bs-target="#collapseLayouts">
              <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
              Shop
              <div class="sb-sidenav-collapse-arrow">
                <i class="fas fa-angle-down"></i>
              </div>
            </a>

            <div class="collapse show" id="collapseLayouts">
              <nav class="sb-sidenav-menu-nested nav">
                <a class="nav-link" href="shop.php">Camping Rental</a>
                <a class="nav-link active" href="reservation.php">Restaurant Reservation</a>
              </nav>
            </div>

            <a class="nav-link" href="qris.php">
              <div class="sb-nav-link-icon"><i class="fas fa-qrcode"></i></div>
              QRIS Pembayaran
            </a>

            <a class="nav-link" href="feedback.php">
              <div class="sb-nav-link-icon"><i class="fas fa-comments"></i></div>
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
      <main class="reservation-page">

        <div class="reservation-top">
          <div>
            <h1>Restaurant Reservation</h1>
            <p>Reservasi restoran terdekat dan pilih menu favorit sebelum camping.</p>
          </div>
        </div>

        <div class="reservation-grid">

          <div class="restaurant-list">

            <!-- CARD 1 -->
            <div class="restaurant-card">
              <img src="assets/img/ulekan1.jpg" class="restaurant-img">

              <div class="restaurant-content">
                <div class="restaurant-header">
                  <div>
                    <h3>Ulekan Munduk</h3>
                    <div class="restaurant-meta">
                      <span><i class="fas fa-star"></i> 4.8</span>
                      <span><i class="fas fa-location-dot"></i> 1.2 KM</span>
                      <span><i class="fas fa-clock"></i> 08.00 - 22.00</span>
                    </div>
                  </div>
                  <span class="status-open">Open</span>
                </div>

                <p class="restaurant-desc">
                  Restoran bernuansa alam dengan hidangan khas Bali modern.
                </p>

                <div class="menu-list">
                  <div class="menu-item"><span>Ayam Betutu ⭐</span><strong>Rp48K</strong></div>
                  <div class="menu-item"><span>Nasi Campur Bali</span><strong>Rp35K</strong></div>
                  <div class="menu-item"><span>Es Daluman</span><strong>Rp15K</strong></div>
                </div>

                <form method="POST" class="reserve-form">
                  <input type="hidden" name="id_restaurant" value="1">
                  <input type="date" name="tanggal" class="form-control" required>
                  <input type="time" name="jam" class="form-control" required>
                  <input type="number" name="jumlah" class="form-control" value="1" min="1" required>
                  <button type="submit" class="reserve-btn">RESERVE NOW</button>
                </form>
              </div>
            </div>

            <!-- CARD 2 -->
            <div class="restaurant-card">
              <img src="assets/img/depot.jpg" class="restaurant-img">

              <div class="restaurant-content">
                <div class="restaurant-header">
                  <div>
                    <h3>Babi Guling Depot Betty 2</h3>
                    <div class="restaurant-meta">
                      <span><i class="fas fa-star"></i> 4.4</span>
                      <span><i class="fas fa-location-dot"></i> 31.7 KM</span>
                      <span><i class="fas fa-clock"></i> 06.00 - 19.00</span>
                    </div>
                  </div>
                  <span class="status-open">Open</span>
                </div>

                <p class="restaurant-desc">
                  Warung babi guling legendaris dengan cita rasa khas Bali.
                </p>

                <div class="menu-list">
                  <div class="menu-item"><span>Babi Guling ⭐</span><strong>Rp45K</strong></div>
                  <div class="menu-item"><span>Sate Babi</span><strong>Rp25K</strong></div>
                  <div class="menu-item"><span>Lawar Bali</span><strong>Rp18K</strong></div>
                </div>

                <form method="POST" class="reserve-form">
                  <input type="hidden" name="id_restaurant" value="2">
                  <input type="date" name="tanggal" class="form-control" required>
                  <input type="time" name="jam" class="form-control" required>
                  <input type="number" name="jumlah" class="form-control" value="2" min="1" required>
                  <button type="submit" class="reserve-btn">RESERVE NOW</button>
                </form>
              </div>
            </div>

            <!-- CARD 3 -->
            <div class="restaurant-card">
              <img src="assets/img/resto3.jpg" class="restaurant-img">

              <div class="restaurant-content">
                <div class="restaurant-header">
                  <div>
                    <h3>The Northview Bali</h3>
                    <div class="restaurant-meta">
                      <span><i class="fas fa-star"></i> 4.6</span>
                      <span><i class="fas fa-location-dot"></i> 16 KM</span>
                      <span><i class="fas fa-clock"></i> 10.00 - 18.00</span>
                    </div>
                  </div>
                  <span class="status-open">Open</span>
                </div>

                <p class="restaurant-desc">
                  Restoran dengan panorama pegunungan dan danau yang indah.
                </p>

                <div class="menu-list">
                  <div class="menu-item"><span>Nasi Genyol ⭐</span><strong>Rp38K</strong></div>
                  <div class="menu-item"><span>Ayam Sambal Matah</span><strong>Rp34K</strong></div>
                  <div class="menu-item"><span>Sate Lilit Ikan</span><strong>Rp30K</strong></div>
                </div>

                <form method="POST" class="reserve-form">
                  <input type="hidden" name="id_restaurant" value="3">
                  <input type="date" name="tanggal" class="form-control" required>
                  <input type="time" name="jam" class="form-control" required>
                  <input type="number" name="jumlah" class="form-control" value="3" min="1" required>
                  <button type="submit" class="reserve-btn">RESERVE NOW</button>
                </form>
              </div>
            </div>

          </div>

          <div class="reservation-info">
            <div class="info-card reservation-hero-card">
              <div>
                <h2>Nikmati Kuliner Terdekat</h2>
                <p>Pilih restoran favorit dan lakukan reservasi langsung dari website camping.</p>
              </div>
              <img src="assets/img/resto-side.png" alt="">
            </div>
          </div>

        </div>

      </main>
    </div>

  </div>

<div class="modal fade" id="cartModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title"><i class="fas fa-shopping-cart"></i> Shopping Cart</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

<div class="modal-body">
  <?php if (empty($_SESSION['cart'])): ?>
    <p class="text-center text-muted mb-0">Keranjang masih kosong</p>
  <?php else: ?>
    <?php
    $total = 0;
    foreach ($_SESSION['cart'] as $item):

      // --- BAGIAN BARU: MENAMPILKAN PRODUK (CAMPING RENTAL) ---
      if (isset($item['type']) && $item['type'] == 'product'):
        $pid = $item['product_id'];
        $q_prod = mysqli_query($conn, "SELECT * FROM products WHERE id_product='$pid'");
        $p = mysqli_fetch_assoc($q_prod);
        
        $subtotal = $p['harga'] * $item['qty'];
        $total += $subtotal;
    ?>
        <div class="border-bottom pb-2 mb-2">
          <div class="fw-bold"><?= $p['nama_product']; ?></div>
          <small class="text-muted">Qty: <?= $item['qty']; ?></small><br>
          <span class="text-success fw-bold">Rp <?= number_format($subtotal, 0, ',', '.'); ?></span>
        </div>
    <?php endif; ?>

    <?php
      // --- BAGIAN RESERVASI (SUDAH ADA) ---
      if (isset($item['type']) && $item['type'] == 'reservation'): 
        $id_r = $item['id_restaurant'];
        $q_resto = mysqli_query($conn, "SELECT * FROM restaurants WHERE id_restaurant = '$id_r'");
        $r = mysqli_fetch_assoc($q_resto);
        
        $total += $item['harga']; 
    ?>
      <div class="border-bottom pb-2 mb-3">
        <div class="fw-bold text-primary"><?= $r['nama_restaurant']; ?></div>
        <ul class="mb-1 text-muted" style="font-size: 0.85rem; list-style: none; padding-left: 0;">
            <li><i class="fas fa-check-circle me-1"></i> <?= $r['menu1']; ?> (Rp <?= number_format($r['harga1'], 0, ',', '.'); ?>)</li>
            <li><i class="fas fa-check-circle me-1"></i> <?= $r['menu2']; ?> (Rp <?= number_format($r['harga2'], 0, ',', '.'); ?>)</li>
            <li><i class="fas fa-check-circle me-1"></i> <?= $r['menu3']; ?> (Rp <?= number_format($r['harga3'], 0, ',', '.'); ?>)</li>
        </ul>
        <div class="d-flex justify-content-between align-items-center mt-2">
          <small class="fw-bold"><?= $item['jumlah']; ?> Orang</small>
          <span class="text-success fw-bold">Total: Rp <?= number_format($item['harga'], 0, ',', '.'); ?></span>
        </div>
      </div>
    <?php endif; ?>

    <?php endforeach; ?>

    <h5 class="text-end mt-3">
      Total: <span class="text-success">Rp <?= number_format($total, 0, ',', '.'); ?></span>
    </h5>
  <?php endif; ?>
</div>

            <!-- <?php
            // =========================
            // RESERVATION
            // =========================
            if (isset($item['type']) && $item['type'] == 'reservation'):
            ?>

              <div class="border-bottom pb-2 mb-2">

                <div class="fw-bold">
                  Restaurant Reservation
                </div>

                <small>
                  Restaurant ID:
                  <?= $item['id_restaurant']; ?>
                </small>

                <br>

                <small>
                  <?= $item['tanggal']; ?>
                  -
                  <?= $item['jam']; ?>
                </small>

                <br>

                <small>
                  Jumlah Orang:
                  <?= $item['jumlah']; ?>
                </small>

              </div>

              

          <h5 class="text-end mt-3">
            Total:
            <span class="text-success">
              Rp <?= number_format($total, 0, ',', '.'); ?>
            </span>
          </h5>

        <?php endif; ?>

      </div>

    </div>
  </div>
</div> -->

  <script src="js/scripts.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>