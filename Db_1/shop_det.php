
<?php
session_start();
// unset($_SESSION['cart']);
include "../includes/koneksi.php";



$isLogin = false;
$nama_user = "Guest";

if (isset($_SESSION['id_user'])) {

    $isLogin = true;

    if (isset($_SESSION['username'])) {
        $nama_user = $_SESSION['username'];
    }

}



$cartCount = 0;

if (isset($_SESSION['cart'])) {
  foreach ($_SESSION['cart'] as $item) {

    if ($item['type'] == 'product') {
      $cartCount += $item['qty'];
    }

    if ($item['type'] == 'reservation') {
      $cartCount += 1;
    }

  }
}

/* ===============================
   ADD TO CART
================================ */
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

  if (!isset($_SESSION['id_user'])) {

    echo "<script>
    alert('Silahkan login terlebih dahulu');
    window.location='../login.php';
    </script>";

    exit;
  }

  $product_id = (int) $_POST['product_id'];
  $qty = (int) $_POST['qty'];
  $start_date = $_POST['start_date'];
  $end_date = $_POST['end_date'];

  if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
  }

  $_SESSION['cart'][] = [
    'type' => 'product',
    'product_id' => $product_id,
    'qty' => $qty,
    'start_date' => $start_date,
    'end_date' => $end_date
  ];

  header("Location: shop_det.php?id=" . $product_id);
  exit;
}

/* ===============================
   AMBIL PRODUK
================================ */
if (!isset($_GET['id'])) {
  header("Location: shop.php");
  exit;
}

$id = (int) $_GET['id'];

$query = mysqli_query(
  $conn,
  "SELECT * FROM products WHERE id_product='$id'"
);

$product = mysqli_fetch_assoc($query);

if (!$product) {
  header("Location: shop.php");
  exit;
}
?>

<!doctype html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Detail Product</title>

          <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&family=Playfair+Display:wght@500;600&display=swap"
      rel="stylesheet"
    />
  <link href="css/styles.css" rel="stylesheet">
  <link href="css/utama.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
  <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">

  <!-- NAVBAR -->
  <nav class="sb-topnav navbar navbar-expand">

    <a class="navbar-brand ps-3 d-flex align-items-center gap-2" href="../index.php">
      <img src="../assets/foto/pngegg 1.png" class="nav-logo">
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
              <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
              Dashboard
            </a>

            <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLayouts">
              <div class="sb-nav-link-icon"><i class="fas fa-shopping-cart"></i></div>
              Shop
              <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
            </a>

            <div class="collapse show" id="collapseLayouts">
              <nav class="sb-sidenav-menu-nested nav">
                <a class="nav-link active" href="shop.php">Camping Rental</a>
                <a class="nav-link" href="reservation.php">Restaurant Reservation</a>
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
      <main class="py-4">

        <div class="card mx-auto product-detail-card">
          <div class="product-detail">

            <div class="back-shop">
              <a href="shop.php" class="btn-back">
                <i class="fas fa-arrow-left"></i>
              </a>
            </div>

            <div class="product-image">
              <img src="assets/img/<?= htmlspecialchars($product['gambar']); ?>">
            </div>

            <div class="product-info">

              <h3><?= htmlspecialchars($product['nama_product']); ?></h3>

              <p>
                <strong>Stock:</strong> <?= $product['stok']; ?>
              </p>

              <h4 class="text-success mb-3">
                Rp <?= number_format($product['harga'], 0, ',', '.'); ?>/malam
              </h4>

              <hr>

              <form method="post">

                <input type="hidden" name="product_id" value="<?= $product['id_product']; ?>">

                <label class="fw-bold">Tanggal Sewa</label>
                <div class="mt-2 mb-3">
                  <input type="date" name="start_date" class="form-control" required>
                </div>

                <label class="fw-bold">Tanggal Kembali</label>
                <div class="mt-2 mb-4">
                  <input type="date" name="end_date" class="form-control" required>
                </div>

                <label class="fw-bold">Jumlah Paket</label>
                <div class="qty-box mt-2 mb-4">
                  <button type="button" id="qty-minus">−</button>
                  <span id="qty-value">1</span>
                  <button type="button" id="qty-plus">+</button>

                  <input type="hidden" name="qty" id="qty-input" value="1">
                </div>

                <button type="submit" class="btn btn-dark w-100 mb-4">
                  ADD TO CART
                </button>

              </form>

              <p><?= htmlspecialchars($product['deskripsi']); ?></p>

              <ul>
                <li>Kategori: <?= strtoupper($product['kategori']); ?></li>
                <li>Status: <?= $product['status']; ?></li>
              </ul>

            </div>
          </div>
        </div>

      </main>
    </div>
  </div>

  <!-- MINI CART MODAL -->
<!-- MINI CART MODAL -->
<div class="modal fade" id="cartModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h5 class="modal-title">
          <i class="fas fa-shopping-cart"></i> Shopping Cart
        </h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <?php if (empty($_SESSION['cart'])): ?>
          <p class="text-center text-muted mb-0">Keranjang masih kosong</p>
        <?php else: ?>
          <?php
          $total = 0;
          foreach ($_SESSION['cart'] as $item):

            // =========================
            // 1. TAMPILAN PRODUK (CAMPING)
            // =========================
            if (isset($item['type']) && $item['type'] == 'product'):
              $pid = $item['product_id'];
              $q = mysqli_query($conn, "SELECT * FROM products WHERE id_product='$pid'");
              $p = mysqli_fetch_assoc($q);
              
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
            // =========================
            // 2. TAMPILAN RESERVASI RESTORAN
            // =========================
            if (isset($item['type']) && $item['type'] == 'reservation'):
              $id_r = $item['id_restaurant'];
              // Ambil data restoran untuk menampilkan nama dan rincian menu
              $q_resto = mysqli_query($conn, "SELECT * FROM restaurants WHERE id_restaurant = '$id_r'");
              $r = mysqli_fetch_assoc($q_resto);
              
              // Tambahkan harga reservasi ke total (pastikan index 'harga' ada di session)
              $total += $item['harga']; 
          ?>
              <div class="border-bottom pb-2 mb-2">
                <div class="fw-bold text-primary">
                    <?= ($r) ? $r['nama_restaurant'] : "Restaurant Reservation"; ?>
                </div>
                
                <?php if($r): ?>
                <ul class="mb-1 text-muted" style="font-size: 0.75rem; padding-left: 1rem;">
                    <li><?= $r['menu1']; ?> (Rp <?= number_format($r['harga1'], 0, ',', '.'); ?>)</li>
                    <li><?= $r['menu2']; ?> (Rp <?= number_format($r['harga2'], 0, ',', '.'); ?>)</li>
                    <li><?= $r['menu3']; ?> (Rp <?= number_format($r['harga3'], 0, ',', '.'); ?>)</li>
                </ul>
                <?php endif; ?>

                <div class="d-flex justify-content-between align-items-center">
                    <small><?= $item['jumlah']; ?> Orang | <?= $item['tanggal']; ?></small>
                    <span class="text-success fw-bold">Rp <?= number_format($item['harga'], 0, ',', '.'); ?></span>
                </div>
              </div>
          <?php endif; ?>

          <?php endforeach; ?>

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
</div>

 

  <script src="js/scripts.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>

  <script>
    let qty = 1;

    const plusBtn = document.getElementById("qty-plus");
    const minusBtn = document.getElementById("qty-minus");
    const qtyValue = document.getElementById("qty-value");
    const qtyInput = document.getElementById("qty-input");

    plusBtn.onclick = function() {
      qty++;
      qtyValue.innerText = qty;
      qtyInput.value = qty;
    };

    minusBtn.onclick = function() {
      if (qty > 1) {
        qty--;
        qtyValue.innerText = qty;
        qtyInput.value = qty;
      }
    };
  </script>

</body>

</html>