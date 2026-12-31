<?php
include "koneksi.php";
?>
<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>My Daily Journal</title>
    <link rel="icon" href="img/logo.png" />
    <!-- Bootstrap CSS -->
    <link
      href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
      rel="stylesheet"
      integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH"
      crossorigin="anonymous"
    />
    <!-- Bootstrap Icons CSS -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css"
    />
    <style>
      html {
        scroll-behavior: smooth;
      }
      #btn-back-to-top {
        position: fixed;
        bottom: 20px;
        right: 20px;
        display: none;
        width: 45px;
        height: 45px;
        z-index: 999;
      }
    </style>
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg bg-body-tertiary sticky-top shadow-sm">
      <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
          <img
            src="img/logo.png"
            alt="Logo"
            width="30"
            height="30"
            class="d-inline-block align-text-top me-2"
          />
          My Daily Journal
        </a>
        <button
          id="navbar-toggler"
          class="navbar-toggler"
          type="button"
          aria-controls="navbarSupportedContent"
          aria-expanded="false"
          aria-label="Toggle navigation"
        >
          <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav ms-auto mb-2 mb-lg-0 text-dark">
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
              <a class="nav-link" href="#about">About Me</a>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="login.php" target="_blank">Login</a>
            </li>
          </ul>
          <!-- Theme Switcher Buttons -->
          <div class="d-flex gap-1 ms-lg-3">
            <button
              id="dark"
              type="button"
              class="btn btn-dark"
              title="Dark Theme"
            >
              <i class="bi bi-moon-stars-fill"></i>
            </button>
            <button
              id="light"
              type="button"
              class="btn btn-danger"
              title="Light Theme"
            >
              <i class="bi bi-brightness-high"></i>
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Hero Section -->
    <section id="hero" class="text-center p-5 bg-danger-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex flex-sm-row-reverse align-items-center justify-content-between">
          <img
            src="img/banner.jpg"
            class="img-fluid rounded shadow-sm mb-4 mb-sm-0 ms-sm-4"
            width="400"
            alt="My Daily Journal Banner"
          />
          <div>
            <h1 class="fw-bold display-4">
              Create Memories, Save Memories, Everyday
            </h1>
            <h4 class="lead display-6">
              Mencatat semua kegiatan sehari-hari yang ada tanpa terkecuali
            </h4>
            <!-- Tanggal dan Jam -->
            <h6 class="mt-3 fw-normal">
              <span id="tanggal"></span>
              <span id="jam"></span>
            </h6>
          </div>
        </div>
      </div>
    </section>

    <!-- Article Section (Dynamic from Database) -->
    <section id="article" class="text-center p-5 bg-white text-dark">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Article</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
          <?php
          $sql = "SELECT * FROM article ORDER BY tanggal DESC";
          $hasil = $conn->query($sql);

          while ($row = $hasil->fetch_assoc()) {
          ?>
            <div class="col">
              <div class="card h-100">
                <img
                  src="img/<?= $row["gambar"] ?>"
                  class="card-img-top"
                  alt="<?= htmlspecialchars($row["judul"]) ?>"
                  style="height: 200px; object-fit: cover;"
                />
                <div class="card-body">
                  <h5 class="card-title fw-bold"><?= $row["judul"] ?></h5>
                  <p class="card-text">
                    <?= $row["isi"] ?>
                  </p>
                </div>
                <div class="card-footer">
                  <small class="text-muted-custom text-body-secondary">
                    Last updated : <?= $row["tanggal"] ?>
                  </small>
                </div>
              </div>
            </div>
          <?php
          }
          ?>
        </div>
      </div>
    </section>

    <!-- Gallery Section -->
    <section id="gallery" class="text-center p-5 bg-danger-subtle">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Gallery</h1>
        <div id="carouselExample" class="carousel slide">
          <div class="carousel-inner rounded shadow">
            <div class="carousel-item active">
              <img
                src="img/galeri1.jpg"
                class="d-block w-100"
                style="max-height: 550px; object-fit: cover;"
                alt="Dark Souls Gallery"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/galeri2.jpg"
                class="d-block w-100"
                style="max-height: 550px; object-fit: cover;"
                alt="CS2 Gallery"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/galeri3.jpg"
                class="d-block w-100"
                style="max-height: 550px; object-fit: cover;"
                alt="Elden Ring Gallery"
              />
            </div>
            <div class="carousel-item">
              <img
                src="img/galeri4.jpg"
                class="d-block w-100"
                style="max-height: 550px; object-fit: cover;"
                alt="DayZ Gallery"
              />
            </div>
          </div>
          <button
            id="carousel-prev"
            class="carousel-control-prev"
            type="button"
          >
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Previous</span>
          </button>
          <button
            id="carousel-next"
            class="carousel-control-next"
            type="button"
          >
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Next</span>
          </button>
        </div>
      </div>
    </section>

    <!-- Schedule Section -->
    <section id="schedule" class="text-center p-5 bg-white text-dark">
      <div class="container">
        <h1 class="fw-bold display-4 pb-3">Schedule</h1>
        <div class="row row-cols-1 row-cols-md-4 g-4 justify-content-center">
          <div class="col">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-white fw-bold">Senin</div>
              <div class="card-body">
                <p class="card-text">
                  08:40 - 10:20 | Basis Data<br />Ruang H.4.3
                </p>
                <p class="card-text">
                  12:30 - 15:00 | Sistem Operasi<br />Ruang H.4.7
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-white fw-bold">Selasa</div>
              <div class="card-body">
                <p class="card-text">
                  08:40 - 10:20 | Pemrograman Berbasis Web<br />Ruang D.2.J
                </p>
                <p class="card-text">
                  12:30 - 14:10 | Pendidikan Kewarganegaraan<br />Kulino
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-white fw-bold">Rabu</div>
              <div class="card-body">
                <p class="card-text">
                  07:00 - 09:30 | Rekayasa Perangkat Lunak<br />Ruang H.4.5
                </p>
                <p class="card-text">
                  10:20 - 12:00 | Logika Informatika<br />Ruang H.4.10
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-white fw-bold">Kamis</div>
              <div class="card-body">
                <p class="card-text">
                  08:40 - 10:20 | Probabilitas dan Statistik<br />Ruang H.3.8
                </p>
                <p class="card-text">
                  12:30 - 15:00 | Kecerdasan Buatan<br />Ruang H.4.11
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-white fw-bold">Jumat</div>
              <div class="card-body">
                <p class="card-text">
                  09:30 - 11:10 | Sistem Informasi<br />Ruang H.3.10
                </p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-white fw-bold">Sabtu</div>
              <div class="card-body">
                <p class="card-text">Tidak Ada Jadwal Kuliah</p>
              </div>
            </div>
          </div>
          <div class="col">
            <div class="card h-100 border-danger">
              <div class="card-header bg-danger text-white fw-bold">Minggu</div>
              <div class="card-body">
                <p class="card-text">Tidak Ada Jadwal Kuliah</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- About Me Section -->
    <section id="about" class="text-center p-5 bg-danger-subtle text-sm-start">
      <div class="container">
        <div class="d-sm-flex align-items-center justify-content-center gap-5">
          <img
            src="img/profile.png"
            class="img-fluid rounded-circle shadow mb-4 mb-sm-0"
            width="220"
            height="220"
            style="object-fit: cover;"
            alt="Foto Profil"
          />
          <div>
            <p class="mb-1 text-uppercase fw-semibold">About Me</p>
            <h2 class="fw-bold display-6">Ijlal Aksal Iftinan Ghulam</h2>
            <p class="lead mb-1">A11.2023.15497 - Teknik Informatika</p>
            <p class="fw-semibold">Universitas Dian Nuswantoro</p>
          </div>
        </div>
      </div>
    </section>

    <!-- Footer -->
    <footer class="text-center p-5 bg-white text-dark">
      <div>
        <a href="https://www.instagram.com" target="_blank" class="text-decoration-none">
          <i class="social-icon bi bi-instagram h2 p-2 text-dark"></i>
        </a>
        <a href="https://twitter.com" target="_blank" class="text-decoration-none">
          <i class="social-icon bi bi-twitter-x h2 p-2 text-dark"></i>
        </a>
        <a href="https://wa.me" target="_blank" class="text-decoration-none">
          <i class="social-icon bi bi-whatsapp h2 p-2 text-dark"></i>
        </a>
      </div>
      <div class="mt-2">My Daily Journal &copy; 2026</div>
    </footer>

    <!-- Scroll to Top Button -->
    <button
      type="button"
      class="btn btn-danger rounded-circle shadow"
      id="btn-back-to-top"
      title="Kembali ke atas"
    >
      <i class="bi bi-arrow-up"></i>
    </button>

    <!-- JavaScript Fitur Tanggal & Jam, Scroll to Top, dan Theme Switcher -->
    <script type="text/javascript">
      // 1. Fitur Tanggal dan Jam Real-time
      function tampilWaktu() {
        const waktu = new Date();
        const bulan = waktu.getMonth() + 1;

        document.getElementById("tanggal").innerHTML =
          waktu.getDate() + "/" + bulan + "/" + waktu.getFullYear();
        document.getElementById("jam").innerHTML =
          waktu.getHours() +
          ":" +
          waktu.getMinutes() +
          ":" +
          waktu.getSeconds();

        setTimeout(tampilWaktu, 1000);
      }
      tampilWaktu();

      // 2. Fitur Scroll to Top
      const mybutton = document.getElementById("btn-back-to-top");

      window.onscroll = function () {
        scrollFunction();
      };

      function scrollFunction() {
        if (
          document.body.scrollTop > 20 ||
          document.documentElement.scrollTop > 20
        ) {
          mybutton.style.display = "block";
        } else {
          mybutton.style.display = "none";
        }
      }

      mybutton.addEventListener("click", backToTop);

      function backToTop() {
        document.body.scrollTop = 0;
        document.documentElement.scrollTop = 0;
      }

      // 3. Fitur Theme Switcher (Dark & Light Mode)
      const darkBtn = document.getElementById("dark");
      const lightBtn = document.getElementById("light");

      const heroSection = document.getElementById("hero");
      const articleSection = document.getElementById("article");
      const gallerySection = document.getElementById("gallery");
      const scheduleSection = document.getElementById("schedule");
      const aboutSection = document.getElementById("about");
      const footerSection = document.querySelector("footer");
      const cards = document.getElementsByClassName("card");
      const mutedTexts = document.getElementsByClassName("text-muted-custom");
      const socialIcons = document.getElementsByClassName("social-icon");

      // Tombol Dark Mode
      darkBtn.onclick = function () {
        heroSection.classList.remove("bg-danger-subtle");
        heroSection.classList.add("bg-secondary", "text-white");

        gallerySection.classList.remove("bg-danger-subtle");
        gallerySection.classList.add("bg-secondary", "text-white");

        aboutSection.classList.remove("bg-danger-subtle");
        aboutSection.classList.add("bg-secondary", "text-white");

        articleSection.classList.remove("bg-white", "text-dark");
        articleSection.classList.add("bg-dark", "text-white");

        scheduleSection.classList.remove("bg-white", "text-dark");
        scheduleSection.classList.add("bg-dark", "text-white");

        footerSection.classList.remove("bg-white", "text-dark");
        footerSection.classList.add("bg-dark", "text-white");

        for (let i = 0; i < cards.length; i++) {
          cards[i].classList.add("bg-secondary", "text-white");
        }

        for (let i = 0; i < mutedTexts.length; i++) {
          mutedTexts[i].classList.remove("text-body-secondary");
          mutedTexts[i].classList.add("text-white-50");
        }

        for (let i = 0; i < socialIcons.length; i++) {
          socialIcons[i].classList.remove("text-dark");
          socialIcons[i].classList.add("text-white");
        }
      };

      // Tombol Light Mode (Default Theme)
      lightBtn.onclick = function () {
        heroSection.classList.remove("bg-secondary", "text-white");
        heroSection.classList.add("bg-danger-subtle");

        gallerySection.classList.remove("bg-secondary", "text-white");
        gallerySection.classList.add("bg-danger-subtle");

        aboutSection.classList.remove("bg-secondary", "text-white");
        aboutSection.classList.add("bg-danger-subtle");

        articleSection.classList.remove("bg-dark", "text-white");
        articleSection.classList.add("bg-white", "text-dark");

        scheduleSection.classList.remove("bg-dark", "text-white");
        scheduleSection.classList.add("bg-white", "text-dark");

        footerSection.classList.remove("bg-dark", "text-white");
        footerSection.classList.add("bg-white", "text-dark");

        for (let i = 0; i < cards.length; i++) {
          cards[i].classList.remove("bg-secondary", "text-white");
        }

        for (let i = 0; i < mutedTexts.length; i++) {
          mutedTexts[i].classList.remove("text-white-50");
          mutedTexts[i].classList.add("text-body-secondary");
        }

        for (let i = 0; i < socialIcons.length; i++) {
          socialIcons[i].classList.remove("text-white");
          socialIcons[i].classList.add("text-dark");
        }
      };

      // 4. Navigasi Mobile & Gallery Carousel (Tanpa Bootstrap JS)
      const navbarToggler = document.getElementById("navbar-toggler");
      const navbarMenu = document.getElementById("navbarSupportedContent");
      navbarToggler.onclick = function () {
        navbarMenu.classList.toggle("show");
      };

      const carouselItems = document.querySelectorAll("#carouselExample .carousel-item");
      let currentSlide = 0;

      function showSlide(index) {
        carouselItems[currentSlide].classList.remove("active");
        currentSlide = (index + carouselItems.length) % carouselItems.length;
        carouselItems[currentSlide].classList.add("active");
      }

      document.getElementById("carousel-prev").onclick = function () {
        showSlide(currentSlide - 1);
      };

      document.getElementById("carousel-next").onclick = function () {
        showSlide(currentSlide + 1);
      };
    </script>
  </body>
</html>
