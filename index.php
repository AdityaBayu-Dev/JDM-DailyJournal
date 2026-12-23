<?php
//menyertakan code dari file koneksi
include "koneksi.php";
?>
<!doctype html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>JDM Daily Journal</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
    />
    <link rel="icon" href="img/logo.png" />
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
      crossorigin="anonymous"
    />
  </head>
  <body>
    <!-- nav begin -->
    <nav class="navbar navbar-expand-lg bg-dark sticky-top" data-bs-theme="dark">
      <div class="container">
        <a class="navbar-brand" href="#">JDM Daily Journal</a>
        <button
          class="navbar-toggler"
          type="button"
          data-bs-toggle="collapse"
          data-bs-target="#navbarSupportedContent"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0">
            <li class="nav-item">
              <a class="nav-link" href="#">Home</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#article">Article</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#gallery">Gallery</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#schedule">Schedule</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#about-me">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <div class="d-flex gap-2 mb-2 mb-lg-0 ms-lg-3">
            <button id="btnDark" type="button" class="btn btn-outline-light btn-sm">
              <i class="bi bi-moon-stars-fill"></i> Dark
            </button>
            <button id="btnLight" type="button" class="btn btn-outline-light btn-sm">
              <i class="bi bi-sun-fill"></i> Light
            </button>
          </div>
        </div>
      </div>
    </nav>
    <!-- nav end -->

    <!-- hero begin -->
    <section id="hero" class="text-center text-sm-start p-5 bg-dark text-white">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center">
          <img src="img/ae86.jpg" class="img-fluid rounded border border-danger border-3 mb-4 mb-sm-0 ms-sm-4" width="400" alt="Toyota AE86" />
          <div>
            <p class="text-uppercase text-danger fw-semibold mb-2">Selamat datang</p>
            <h1 class="fw-bold display-4">
              Drive Legends, Love Legends, Everyday
            </h1>
            <h4 class="lead display-6">
              Catatan harian seputar mobil sport Jepang legendaris, dari AE86
              sampai Skyline GT-R
            </h4>
            <p class="fs-5 mt-3 mb-0">
              <i class="bi bi-calendar-event"></i> <span id="tanggal"></span>
              &nbsp;&nbsp;
              <i class="bi bi-clock"></i> <span id="jam"></span>
            </p>
            <a href="#article" class="btn btn-danger btn-lg mt-3">Baca Artikel</a>
          </div>
        </div>  
      </div>
    </section>
    <!-- hero end -->

    <!-- article begin -->
    <section id="article" class="text-center p-5 bg-light">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3"><span class="d-inline-block border-bottom border-danger border-4">article</span></h1>
        <div class="row row-cols-1 row-cols-md-3 g-4 justify-content-center">
          				<?php
        $sql = "SELECT * FROM article ORDER BY tanggal DESC";
        $hasil = $conn->query($sql); 

        while($row = $hasil->fetch_assoc()){ 
        ?>
          <!-- col begin -->
          <div class="col">
            <div class="card h-100">
              <img src="img/<?= $row['gambar']?>" class="card-img-top" alt="..." />
              <div class="card-body">
                <h5 class="card-title"><?= $row['judul']?></h5>
                <p class="card-text">
                  <?= $row['isi']?>
                </p>
              </div>
              <div class="card-footer">
                <small class="text-body-secondary"
                  ><?= $row['tanggal']?></small
                >
              </div>
            </div>
          </div> 
          <!-- col end --> 
          <?php
          }
          ?> 
        </div>
      </div>
    </section>
    <!-- article end -->

    <!-- gallery begin -->
    <section id="gallery" class="text-center p-5 bg-dark text-white">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3"><span class="d-inline-block border-top border-danger border-4">gallery</span></h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner">
            <div class="carousel-item active">
              <div class="ratio ratio-16x9">
                <img src="img/ae86.jpg" class="d-block w-100 object-fit-cover" alt="Toyota AE86" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/mk4.jpg" class="d-block w-100 object-fit-cover" alt="Supra MK4" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/r32.jpg" class="d-block w-100 object-fit-cover" alt="Skyline GTR R32" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/r33.jpg" class="d-block w-100 object-fit-cover" alt="Skyline GTR R33" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/r34.jpg" class="d-block w-100 object-fit-cover" alt="Skyline GTR R34" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/rx7.jpg" class="d-block w-100 object-fit-cover" alt="Mazda RX-7" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/180sx.jpg" class="d-block w-100 object-fit-cover" alt="Nissan 180SX" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/lambo.jpg" class="d-block w-100 object-fit-cover" alt="Lamborghini" />
              </div>
            </div>
            <div class="carousel-item">
              <div class="ratio ratio-16x9">
                <img src="img/tesla.jpg" class="d-block w-100 object-fit-cover" alt="Tesla Cybertruck" />
              </div>
            </div>
          </div>
          <button class="carousel-control-prev" type="button" data-bs-target="#carouselExample" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button class="carousel-control-next" type="button" data-bs-target="#carouselExample" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>
    <!-- gallery end -->

    <!-- schedule begin -->
    <section id="schedule" class="text-center py-5 px-2 px-sm-5 bg-light">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3"><span class="d-inline-block border-bottom border-danger border-4">schedule</span></h1>
        <div class="row row-cols-2 row-cols-sm-3 g-4 justify-content-center">
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body p-2 p-sm-3">
                <h5 class="card-title text-danger">Senin</h5>
                <p class="card-text small">Kuliah Basis Data di ruang D.3.M dilanjut kuliah kewarganegaraan di kulino.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body p-2 p-sm-3">
                <h5 class="card-title text-danger">Selasa</h5>
                <p class="card-text small">Kuliah Sistem Informasi di kulino dilanjut kuliah Rekayasa Perangkat Lunak di ruang H.3.10.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body p-2 p-sm-3">
                <h5 class="card-title text-danger">Rabu</h5>
                <p class="card-text small">Kuliah Pemrograman Berbasis Web di ruang D.2.K dilanjut kuliah Sistem Operasi di ruang H.4.1.</p>
              </div>
            </div>
          </div>
          <div class="col col-sm-8">
            <div class="card h-100 shadow">
              <div class="card-body p-2 p-sm-3">
                <h5 class="card-title text-danger">Kamis - Jumat</h5>
                <p class="card-text small">Kuliah Probabilitas dan Statistik di ruang H.4.2 dilanjut kuliah Logika Informatika di ruang H.3.1 dilanjut kuliah Basis Data di ruang H.5.4 dan kosong di hari Jumat untuk belajar atau mengulas materi.</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 shadow">
              <div class="card-body p-2 p-sm-3">
                <h5 class="card-title text-danger">Sabtu</h5>
                <p class="card-text small">Hari yang aku tunggu-tunggu untuk beristirahat, biasanya aku menonton film atau sekedar main diluar dengan teman.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
    <!-- schedule end -->

    <!-- about me begin -->
    <section id="about-me" class="text-center p-5 bg-dark text-white">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3"><span class="d-inline-block border-bottom border-danger border-4">about me</span></h1>
        <div class="d-sm-flex align-items-center justify-content-center">
          <img src="img/ae86.jpg"
              class="rounded-circle object-fit-cover mw-100 border border-danger border-3 mb-4 mb-sm-0 me-sm-5"
              width="250" height="250" alt="Toyota AE86" />
          <div class="text-sm-start">
            <h4 class="fw-bold">Aditya Bayu Pratama</h4>
            <p class="mb-2">
              Saya mahasiswa Teknik Informatika, Fakultas Ilmu Komputer,
              Universitas Dian Nuswantoro (NIM A11.2025.16569).
            </p>
            <p class="mb-0">
              Di luar kuliah saya suka dunia otomotif, terutama mobil sport
              Jepang legendaris seperti AE86, Supra MK4, dan Skyline GT-R.
              Website ini adalah tempat saya mencatat semua legenda tentang
              mereka.
            </p>
          </div>
        </div>
      </div>
    </section>
    <!-- about me end -->

    <!-- footer begin -->
    <footer class="text-center p-5 bg-white border-top">
      <div>
        <a href="https://www.instagram.com/adityabaybay?exln=MWk0NTUweXNjdWRlaQ==" target="_blank"><i class="bi bi-instagram h2 p-2 text-dark"></i></a>
        <a href="#"><i class="bi bi-twitter h2 p-2 text-dark"></i></a>
        <a href="https://wa.me/qr/4OKBY64ATSWTG1" target="_blank"><i class="bi bi-whatsapp h2 p-2 text-dark"></i></a>
      </div>
      <div>Aditya Bayu Pratama &copy; 2026</div>
    </footer>
    <!-- footer end -->

    <!-- Tombol Back to Top -->
    <button
      id="backToTop"
      class="btn btn-danger rounded-circle position-fixed bottom-0 end-0 m-3 d-none"
    >
      <i class="bi bi-arrow-up" title="Back to Top"></i>
    </button>

    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
      integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
      crossorigin="anonymous"
    ></script>

    <!-- tanggal dan jam -->
    <script type="text/javascript">
      const arrBulan = ["1", "2", "3", "4", "5", "6", "7", "8", "9", "10", "11", "12"];

      function tampilWaktu() {
        const waktu = new Date();

        const tanggal = waktu.getDate();
        const bulan = waktu.getMonth();
        const tahun = waktu.getFullYear();
        const jam = waktu.getHours();
        const menit = waktu.getMinutes();
        const detik = waktu.getSeconds();
        const tanggal_full = tanggal + "/" + arrBulan[bulan] + "/" + tahun;
        const jam_full = jam + ":" + menit + ":" + detik;

        document.getElementById("tanggal").innerHTML = tanggal_full;
        document.getElementById("jam").innerHTML = jam_full;
      }

      setInterval(tampilWaktu, 1000);
    </script>

    <!-- scroll to top -->
    <script type="text/javascript">
      const backToTop = document.getElementById("backToTop");

      backToTop.addEventListener("click", function () {
        window.scrollTo({ top: 0, behavior: "smooth" });
      });

      window.addEventListener("scroll", function () {
        if (window.scrollY > 300) {
          backToTop.classList.remove("d-none");
          backToTop.classList.add("d-block");
        } else {
          backToTop.classList.remove("d-block");
          backToTop.classList.add("d-none");
        }
      });
    </script>

    <!-- theme switcher -->
    <script type="text/javascript">
      const article = document.getElementById("article");
      const schedule = document.getElementById("schedule");
      const footer = document.getElementsByTagName("footer")[0];
      const iconFooter = footer.getElementsByTagName("i");

      document.getElementById("btnDark").addEventListener("click", function () {
        document.body.classList.add("bg-dark", "text-white");

        article.classList.remove("bg-light");
        article.classList.add("bg-dark");
        schedule.classList.remove("bg-light");
        schedule.classList.add("bg-dark");
        footer.classList.remove("bg-white");
        footer.classList.add("bg-dark", "text-white");

        for (let i = 0; i < iconFooter.length; i++) {
          iconFooter[i].classList.remove("text-dark");
          iconFooter[i].classList.add("text-white");
        }
      });

      document.getElementById("btnLight").addEventListener("click", function () {
        document.body.classList.remove("bg-dark", "text-white");

        article.classList.remove("bg-dark");
        article.classList.add("bg-light");
        schedule.classList.remove("bg-dark");
        schedule.classList.add("bg-light");
        footer.classList.remove("bg-dark", "text-white");
        footer.classList.add("bg-white");

        for (let i = 0; i < iconFooter.length; i++) {
          iconFooter[i].classList.remove("text-white");
          iconFooter[i].classList.add("text-dark");
        }
      });
    </script>
  </body>
</html>
