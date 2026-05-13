<?php session_start(); ?>


<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tamblingan Lake</title>

    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
    />

    <script
      src="https://kit.fontawesome.com/4dfd690ec1.js"
      crossorigin="anonymous"
    ></script>

    <link rel="stylesheet" href="assets/css/style.css" />

    <link
      href="https://fonts.googleapis.com/css2?family=Great+Vibes&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>

    <link
      href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500&family=Playfair+Display:wght@500;600&display=swap"
      rel="stylesheet"
    />

    <script src="assets/js/script.js"></script>
  </head>

  <body>
    <nav
      class="navbar navbar-expand-lg bg-white shadow-sm fixed-top rounded-bottom-4"
    >
      <div class="container">
        <a
          class="navbar-brand fw-bold d-flex align-items-center gap-2"
          href="#"
        >
          <img src="assets/foto/pngegg 1.png" style="width: 30px; height: 30px" />
          <span style="color: #000">Tamblingan Lake</span>
        </a>

        <button
          class="navbar-toggler"
          data-bs-toggle="collapse"
          data-bs-target="#nav"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
          <ul class="navbar-nav mx-auto gap-lg-4">
            <li class="nav-item"><a class="nav-link px-2 active" href="#home">Home</a></li>
            <li class="nav-item">
              <a class="nav-link px-2 active" href="#history">History</a>
            </li>
            <li class="nav-item">
              <a class="nav-link px-2 active" href="#photo">Photo</a>
            </li>
            <li class="nav-item"><a class="nav-link px-2 active" href="#review">Review</a></li>
            <li class="nav-item">
              <a class="nav-link px-2 active" href="#maps">Maps</a>
            </li>
          </ul>

<div class="d-flex align-items-center gap-3">

  <div class="icon-circle" onclick="showToast('ini tombol gimmick')">
    <i class="fa-regular fa-bell"></i>
  </div>

  <div class="icon-circle" onclick="showToast('ini tombol gimmick')">
    <i class="fa-regular fa-heart"></i>
  </div>

  <div class="dropdown">

    <div 
      class="avatar-circle dropdown-toggle" 
      data-bs-toggle="dropdown"
      style="cursor:pointer;"
    >
      <?php if(isset($_SESSION['login'])): ?>
        <img src="assets/foto/<?php echo $_SESSION['foto']; ?>?v=<?php echo time(); ?>" />
      <?php else: ?>
        <img src="assets/foto/Sample_User_Icon.png" />
      <?php endif; ?>
    </div>

    <ul class="dropdown-menu dropdown-menu-end shadow rounded-4">

      <?php if(isset($_SESSION['login'])): ?>
        <li class="px-3 py-2">
          👋 Hi, <b><?php echo $_SESSION['username']; ?></b>
        </li>

        <li><hr class="dropdown-divider"></li>

        <li>
          <a class="dropdown-item rounded-3" href="profile.php">Profile</a>
        </li>

        <li>
          <a class="dropdown-item text-danger" href="logout.php">Logout</a>
        </li>

      <?php else: ?>
        <li>
          <a class="dropdown-item" href="login.php">Login</a>
        </li>
      <?php endif; ?>

    </ul>

  </div>

  <div id="toast" class="toast-box"></div>

</div>

<div id="toast" class="toast-box"></div>
          </div>
        </div>
      </div>
    </nav>

    <section class="hero-section" id="home">
        <div class="hero-shapes">
  <div class="shape s1"></div>
  <div class="shape s2"></div>
  <div class="shape s3"></div>
  <div class="shape s4"></div>
</div>
      <div class="container-fluid p-0">
        <div class="row align-items-center g-4">
          <div class="col-md-6 hero-text">
            <p class="text-brown fst-italic">Cultural Serenity</p>
            <h1 class="fw-bold display-5">
              Experience the heart of ancient Bali
            </h1>
            <p class="text-muted">
              Unlock the mysteries of Danau Tamblingan, a sacred lake hidden in
              the highlands.
            </p>

            <button class="btn btn-brown rounded-pill px-4">
              <a href="#destinations" class="text-white text-decoration-none">Explore Now →</a>
            </button>
          </div>

          <div class="col-md-6">
            <img
              src="assets/foto/Homepage 1.jpg"
              class="img-fluid rounded-4"
            />
          </div>
        </div>
      </div>
    </section>

    <div class="search-wrapper d-none d-md-block">
      <div class="container">
       <div
  class="search-box shadow p-2 p-md-3 rounded-pill bg-white d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2"
>


  <div class="input-group search-item" onclick="pilihMenu('water', this)">
    <span class="input-group-text border-0 bg-transparent">
      <i class="fa-solid fa-water"></i>
    </span>

    <div class="form-control border-0 bg-white">
      Water Debit
    </div>
  </div>

  <div class="input-group search-item" onclick="pilihMenu('shop')">
    <span class="input-group-text border-0 bg-transparent">
      <i class="fa-solid fa-shop"></i>
    </span>

    <div class="form-control border-0 bg-white">
      Shop
    </div>
  </div>


  <div class="input-group search-item" onclick="pilihMenu('payment')">
    <span class="input-group-text border-0 bg-transparent">
      <i class="fa-solid fa-qrcode"></i>
    </span>

    <div class="form-control border-0 bg-white">
      Payment
    </div>
  </div>


  <div class="input-group search-item" onclick="pilihMenu('feedback')">
    <span class="input-group-text border-0 bg-transparent">
      <i class="fa-solid fa-comment"></i>
    </span>

    <div class="form-control border-0 bg-white">
      Feedback
    </div>
  </div>

  <button
    class="btn btn-brown rounded-pill px-4 ms-md-2 mt-2 mt-md-0"
    onclick="goDashboard()"
  >
    Search
  </button>
</div>
      </div>
    </div>
</div>

    <div class="d-md-none mobile-search-wrapper text-center">
      <button
        class="btn btn-brown rounded-pill px-5 shadow-lg"
        data-bs-toggle="modal"
        data-bs-target="#searchModal"
        onclick="goDashboard()"
      >
        Search
      </button>
    </div>

    <section class="container mt-5" id="destinations">
      <div class="d-flex justify-content-between align-items-center">
        <h2>Activity</h2>

        <div>
          <button class="btn btn-light shadow-sm" onclick="geserKiri()">
            ←
          </button>
          <button class="btn btn-light shadow-sm" onclick="geserKanan()">
            →
          </button>
        </div>
      </div>

      <div id="scrollContainer" class="mt-4">
        <div class="card custom-card shadow-sm">
          <img
            src="assets/foto/Camping.jpeg"
            class="card-img-top"
            alt="Destination"
          />
          <div class="card-body">
            <h6>Camping</h6>
            <small class="text-muted">Tamblingan Lake, Bali</small>
          </div>
        </div>

        <div class="card custom-card shadow-sm">
          <img
            src="assets/foto/Kano.png"
            class="card-img-top"
            alt="Destination"
          />
          <div class="card-body">
            <h6>Canoceing</h6>
            <small class="text-muted">Middle Lake Tamblingan, Bali</small>
          </div>
        </div>

        <div class="card custom-card shadow-sm">
          <img
            src="assets/foto/Mancing.png"
            class="card-img-top"
            alt="Destination"
          />
          <div class="card-body">
            <h6>Fishing</h6>
            <small class="text-muted">Tamblingan, Bali</small>
          </div>
        </div>

        <div class="card custom-card shadow-sm">
          <img
            src="assets/foto/Piknik.jpeg"
            class="card-img-top"
            alt="Destination"
          />
          <div class="card-body">
            <h6>Picnic</h6>
            <small class="text-muted">Tamblingan Lake, Bali</small>
          </div>
        </div>

        <div class="card custom-card shadow-sm">
          <img
            src="assets/foto/Sembahyang.jpeg"
            class="card-img-top"
            alt="Destination"
          />
          <div class="card-body">
            <h6>Praying</h6>
            <small class="text-muted">Tamblingan Temple, Bali</small>
          </div>
        </div>

        <div class="card custom-card shadow-sm">
          <img
            src="assets/foto/Yoga.jpeg"
            class="card-img-top"
            alt="Destination"
          />
          <div class="card-body">
            <h6>Yoga</h6>
            <small class="text-muted">Tamblingan Lake, Bali</small>
          </div>
        </div>

        <div class="card custom-card shadow-sm">
          <img
            src="assets/foto/Trekking.png"
            class="card-img-top"
            alt="Destination"
          />
          <div class="card-body">
            <h6>Trekking</h6>
            <small class="text-muted">Dalem Tamblingan, Bali</small>
          </div>
        </div>
      </div>
    </section>

<div class="modal fade" id="searchModal">
  <div class="modal-dialog modal-dialog-centered">
    
    <div class="modal-content p-4 rounded-4 border-0 shadow-lg">

      <div class="text-center mb-4">
        <h4 class="fw-bold">Explore Menu</h4>
        <p class="text-muted small mb-0">
          Choose what you want to access
        </p>
      </div>

      <div class="mobile-menu-grid">

        <div class="mobile-menu-card" onclick="pilihMenu('water')">
          <i class="fa-solid fa-water"></i>
          <span>Water Debit</span>
        </div>

        <div class="mobile-menu-card" onclick="pilihMenu('shop')">
          <i class="fa-solid fa-shop"></i>
          <span>Shop</span>
        </div>

        <div class="mobile-menu-card" onclick="pilihMenu('payment')">
          <i class="fa-solid fa-qrcode"></i>
          <span>Payment</span>
        </div>

        <div class="mobile-menu-card" onclick="pilihMenu('feedback')">
          <i class="fa-solid fa-comment"></i>
          <span>Feedback</span>
        </div>

      </div>

      <button
        class="btn btn-brown w-100 rounded-pill mt-4"
        onclick="goDashboard()"
      >
        Continue
      </button>

    </div>
  </div>
</div>

    <section class="history-section py-5" id="history">
      <div class="container">
        <div class="row align-items-center g-4">
          <div class="col-md-6 history-text">
            <p class="text-brown fst-italic">Sacred Heritage</p>
            <h2 class="fw-bold mb-3">History of Lake Tamblingan</h2>

            <p class="text-muted">
              Danau Tamblingan adalah salah satu danau suci di Bali yang berada
              di kawasan pegunungan Bedugul. Danau ini terbentuk dari aktivitas
              vulkanik ribuan tahun lalu dan dipercaya memiliki nilai spiritual
              tinggi bagi masyarakat setempat.
            </p>

            <p class="text-muted">
              Di sekitar danau terdapat pura-pura kuno yang digunakan untuk
              upacara adat Hindu Bali. Suasana alam yang tenang menjadikan
              Tamblingan sebagai tempat meditasi dan wisata budaya.
            </p>
          </div>

          <div class="col-md-6">
            <div class="collage">
              <img src="assets/foto/Tamblingan 21.jpg" class="img1" />
              <img src="assets/foto/Tamblingan 23.jpg" class="img2" />
              <img src="assets/foto/Tamblingan 24.jpg" class="img3" />
              <img src="assets/foto/Tamblingan 25.jpg" class="img4" />
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="gallery-section py-5" id="photo">
      <div class="container">
        <div class="text-center mb-4">
          <p class="text-brown fst-italic">Visual Journey</p>
          <h2 class="fw-bold">Tamblingan Photo Gallery</h2>
          <p class="text-muted">Click image to view full size</p>
        </div>

        <div class="masonry">
          <img
            src="assets/foto/Tamblingan 10.jpg"
            class="g-img g1"
            data-bs-toggle="modal"
            data-bs-target="#img1"
          />
          <img
            src="assets/foto/Tamblingan 11.jpg"
            class="g-img g2"
            data-bs-toggle="modal"
            data-bs-target="#img2"
          />
          <img
            src="assets/foto/Tamblingan 12.jpg"
            class="g-img g3"
            data-bs-toggle="modal"
            data-bs-target="#img3"
          />
          <img
            src="assets/foto/Tamblingan 13.jpeg"
            class="g-img g4"
            data-bs-toggle="modal"
            data-bs-target="#img4"
          />
          <img
            src="assets/foto/Tamblingan 14.jpg"
            class="g-img g5"
            data-bs-toggle="modal"
            data-bs-target="#img5"
          />
          <img
            src="assets/foto/Tamblingan 15.jpg"
            class="g-img g6"
            data-bs-toggle="modal"
            data-bs-target="#img6"
          />
          <img
            src="assets/foto/Tamblingan 19.jpg"
            class="g-img g7"
            data-bs-toggle="modal"
            data-bs-target="#img7"
          />
          <img
            src="assets/foto/Tamblingan 20.jpg"
            class="g-img g8"
            data-bs-toggle="modal"
            data-bs-target="#img8"
          />
        </div>
      </div>
    </section>

    <section class="review-section py-5" id="review">
      <div class="container">
        <div class="text-center mb-4">
          <p class="text-brown fst-italic">Traveler Stories</p>
          <h2 class="fw-bold">What People Say About Tamblingan</h2>
        </div>

        <div class="review-wrapper p-4">
          <div class="row g-4">
            <div class="col-md-4">
              <div class="review-card p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <img
                    src="assets/foto/ddik.jpeg"
                    class="review-img"
                  />
                  <div>
                    <h6 class="mb-0">Drs. Dika Prmz S.Kom .Com</h6>
                    <small>Indonesia</small>
                  </div>
                </div>

                <div class="stars mb-2">★★★★★</div>

                <p class="review-text">
                Yang capek sama keramaian, bisa nich ngecamp disiniiiii. Udaranya sejuuuuuk, damaiiiii, tenanggggg. Sunsetnya juga indaaaaahhhhh. Kalo malem sama pagi dingiiiinnn banyak kabutnyaaa. Indah banget seriusssss. Banyak yang prewedding juga disini, soalnya Pura di tengah danau itu Bali Bangettt!!!!!! Rekomen!❤️❤️❤️❤️❤️❤️❤️❤️
                </p>
              </div>
            </div>

            <div class="col-md-4">
              <div class="review-card p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <img
                    src="assets/foto/loy.jpeg"
                    class="review-img"
                  />
                  <div>
                    <h6 class="mb-0">Joseph Lody Stalin</h6>
                    <small>Israel</small>
                  </div>
                </div>

                <div class="stars mb-2">★★★★★</div>

                <p class="review-text">
              Tempat yang sangat menarik. Jangan lupa membawa jaket karena suhu udara sangat dingi. Basically danau yang dikelilingin gunung. Cocok untuk camping, Harga tiket masuk 20k. Jalan menuju lokasi agak rusak sedikit, masuk baru berbatu, kemudian tanah tapi cukup aman dan menyenangkan.
                </p>
              </div>
            </div>

            <div class="col-md-4">
              <div class="review-card p-4">
                <div class="d-flex align-items-center gap-3 mb-3">
                  <img
                    src="assets/foto/padil.jpeg"
                    class="review-img"
                  />
                  <div>
                    <h6 class="mb-0">Fadil Dan Cabangnya</h6>
                    <small>Nigeria</small>
                  </div>
                </div>

                <div class="stars mb-2">★★★★★</div>

                <p class="review-text">
                 Sungguh menyenangkan sekali rasanya berkunjung kesini berdua bersama selingkuhan saya.Ditempat ini saya bisa menikmati keindahan alam sambil bermesra dengan selingkuhan saya,saya harap tempat ini akan mendapatkan banyak upgrade,agar saya dengan selingkuhan saya yang lain bisa menikmati tempat ini juga.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="rules-section py-5">
      <div class="container">
        <div class="text-center mb-4">
          <p class="text-brown fst-italic">Visitor Guidelines</p>
          <h2 class="fw-bold">Things You Should NOT Do at Tamblingan Lake</h2>
        </div>

        <div class="row g-4 mt-4">
          <div class="col-md-4">
            <div class="rule-card p-4 text-center">
              <div class="icon mb-3">🚫</div>
              <h5>Do Not Litter</h5>
              <p class="text-muted">
                Jangan membuang sampah sembarangan agar keindahan danau tetap
                terjaga.
              </p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="rule-card p-4 text-center">
              <div class="icon mb-3">🥊</div>
              <h5>No Fight</h5>
              <p class="text-muted">
                Dilarang membuat kegaduan kepada pengunjung maupun warga lokal.
              </p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="rule-card p-4 text-center">
              <div class="icon mb-3">🔊</div>
              <h5>Keep Noise Low</h5>
              <p class="text-muted">
                Jaga ketenangan danau dengan tidak membuat suara keras atau
                berisik.
              </p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="rule-card p-4 text-center">
              <div class="icon mb-3">🏊‍♂️</div>
              <h5>No Swimming</h5>
              <p class="text-muted">
                Dilarang berenang karena danau ini merupakan area sakral.
              </p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="rule-card p-4 text-center">
              <div class="icon mb-3">🚯</div>
              <h5>Respect Nature</h5>
              <p class="text-muted">
                Jangan merusak tanaman atau mengambil apapun dari area sekitar.
              </p>
            </div>
          </div>

          <div class="col-md-4">
            <div class="rule-card p-4 text-center">
              <div class="icon mb-3">🙏</div>
              <h5>Respect Local Culture</h5>
              <p class="text-muted">
                Hormati adat dan aturan masyarakat sekitar danau.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section class="map-section py-5" id="maps">
      <div class="container">
        <div class="text-center mb-4">
          <p class="text-brown fst-italic">Location</p>
          <h2 class="fw-bold">Find Tamblingan Lake</h2>
        </div>

        <div id="map"></div>
      </div>
    </section>

    <footer class="footer-section">
      <div class="container">
        <div class="row g-4">
          <div class="col-md-4">
            <h5 class="fw-bold">Tamblingan Lake</h5>
            <p class="text-muted">
              Discover the hidden beauty of Bali’s sacred lake surrounded by
              nature, culture, and peace.
            </p>
          </div>

          <div class="col-md-2">
            <h6 class="fw-bold mb-3">Explore</h6>
            <ul class="footer-links">
              <li><a href="#home">Home</a></li>
              <li><a href="#history">History</a></li>
              <li><a href="#photo">Photo</a></li>
              <li><a href="#review">Review</a></li>
              <li><a href="#maps">Maps</a></li>
            </ul>
          </div>

          <div class="col-md-3">
            <h6 class="fw-bold mb-3">Contact</h6>
            <p class="text-muted mb-1">📍 Bali, Indonesia</p>
            <p class="text-muted mb-1">📞 +62 851-5811-1618</p>
            <p class="text-muted">✉ info@tamblingan.com</p>
          </div>

          <div class="col-md-3">
            <h6 class="fw-bold mb-3">Follow Us</h6>
            <div class="d-flex gap-2">
              <a href="https://www.instagram.com/dikaprmna1/" class="social-icon">
                <i class="fa-brands fa-instagram"></i>
              </a>

              <a href="https://www.tiktok.com/@ding.s?_r=1&_t=ZS-96IBDs9kUEK" class="social-icon">
                <i class="fa-brands fa-tiktok"></i>
              </a>

              <a href="https://youtube.com/@putuloudy9732?si=Ok8eKUEMf3gFV3Ez" class="social-icon">
                <i class="fa-brands fa-youtube"></i>
              </a>

              <a href="https://wa.me/6285158111618?text=halo" class="social-icon">
                <i class="fa-brands fa-whatsapp"></i>
              </a>

              <a href="https://www.facebook.com/share/1EFSnWqrsy/" class="social-icon">
                <i class="fa-brands fa-facebook-f"></i>
              </a>
            </div>
          </div>
        </div>

        <hr class="my-4" />

        <div class="text-center text-muted small">
          © 2026 Tamblingan Lake. All Rights Reserved.
        </div>
      </div>
    </footer>

    <div class="modal fade" id="img1">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 10.jpg" class="w-100" />
        </div>
      </div>
    </div>
    <div class="modal fade" id="img2">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 11.jpg" class="w-100" />
        </div>
      </div>
    </div>
    <div class="modal fade" id="img3">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 12.jpg" class="w-100" />
        </div>
      </div>
    </div>
    <div class="modal fade" id="img4">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 13.jpeg" class="w-100" />
        </div>
      </div>
    </div>
    <div class="modal fade" id="img5">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 14.jpg" class="w-100" />
        </div>
      </div>
    </div>
    <div class="modal fade" id="img6">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 15.jpg" class="w-100" />
        </div>
      </div>
    </div>
    <div class="modal fade" id="img7">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 19.jpg" class="w-100" />
        </div>
      </div>
    </div>
    <div class="modal fade" id="img8">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content bg-dark">
          <img src="assets/foto/Tamblingan 20.jpg" class="w-100" />
        </div>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  </body>
</html>
