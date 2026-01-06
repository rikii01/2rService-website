<!doctype html>
<html
  lang="en"
  class="light-style layout-navbar-fixed layout-wide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?= base_url('assets/') ?>"
  data-template="front-pages"
  data-style="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
  <title>Landing Page - 2R Service</title>
  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon/favicon.ico') ?>" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/tabler-icons.css') ?>" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/core.css') ?>" class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/theme-default.css') ?>" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= base_url('assets/css/demo.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/pages/front-page.css') ?>" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/node-waves/node-waves.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/nouislider/nouislider.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/swiper/swiper.css') ?>" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/pages/front-page-landing.css') ?>" />

  <!-- Helpers -->
  <script src="<?= base_url('assets/vendor/js/helpers.js') ?>"></script>

  <script src="<?= base_url('assets/js/front-config.js') ?>"></script>
</head>

<body>
  <script src="<?= base_url('assets/vendor/js/dropdown-hover.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/js/mega-dropdown.js') ?>"></script>

    <!-- Navbar: Start -->
    <nav class="layout-navbar shadow-none py-0">
      <div class="container">
        <div class="navbar navbar-expand-lg landing-navbar px-3 px-md-8">
          <!-- Menu logo wrapper: Start -->
          <div class="navbar-brand app-brand demo d-flex py-0 py-lg-2 me-4 me-xl-8">
            <!-- Mobile menu toggle: Start-->
            <button
              class="navbar-toggler border-0 px-0 me-4"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent"
              aria-controls="navbarSupportedContent"
              aria-expanded="false"
              aria-label="Toggle navigation">
              <i class="ti ti-menu-2 ti-lg align-middle text-heading fw-medium"></i>
            </button>
  <!-- Mobile menu toggle: End -->
    <!-- logo -->
              <a href="<?= base_url() ?>" class="app-brand-link">
                <span class="app-brand-logo demo">
                  <img src="<?= base_url('assets/img/branding/logo.png') ?>" alt="Logo" style="height: 60px;">
                </span>
                <span class="app-brand-text demo menu-text fw-bold ms-2 ps-1">2R Service</span>
              </a>
          </div>
          <!-- Menu logo wrapper: End -->
          <!-- Menu wrapper: Start -->
          <div class="collapse navbar-collapse landing-nav-menu" id="navbarSupportedContent">
            <button
              class="navbar-toggler border-0 text-heading position-absolute end-0 top-0 scaleX-n1-rtl"
              type="button"
              data-bs-toggle="collapse"
              data-bs-target="#navbarSupportedContent"
              aria-controls="navbarSupportedContent"
              aria-expanded="false"
              aria-label="Toggle navigation">
              <i class="ti ti-x ti-lg"></i>
            </button>
            <ul class="navbar-nav me-auto">
              <li class="nav-item">
                <a href="#hero-animation" class="nav-link fw-medium scroll-link">Home</a>
              </li>
              <li class="nav-item">
                  <a href="#tentang-2r" class="nav-link fw-medium scroll-link">About Us</a>
              </li>
              <li class="nav-item">
                <a href="#LandingFeatures" class="nav-link fw-medium scroll-link">Features</a>
              </li>
              <li class="nav-item">
                <a href="#landingTeam" class="nav-link fw-medium scroll-link">Contact Us</a>
              </li>
              <li class="nav-item">
                <a href="#landingFunFacts" class="nav-link fw-medium scroll-link">Achievment</a>
              </li>
            </ul>
          </div>
          <div class="landing-menu-overlay d-lg-none"></div>
          <!-- Menu wrapper: End -->
          <!-- Toolbar: Start -->
          <ul class="navbar-nav flex-row align-items-center ms-auto">

            <!-- navbar button: Start -->
            <li>
              <a href="<?= base_url('auth/login') ?>" class="btn btn-primary">
                <span class="tf-icons ti ti-login scaleX-n1-rtl me-md-1"></span>
                <span class="d-none d-md-block">Login/Register</span></a>
            </li>
            <!-- navbar button: End -->
          </ul>
          <!-- Toolbar: End -->
        </div>
      </div>
    </nav>
    <!-- Navbar: End -->

    <!-- Sections:Start -->

    <div data-bs-spy="scroll" class="scrollspy-example">
      <!-- Hero: Start -->
      <section id="hero-animation">
        <div id="landingHero" class="section-py landing-hero position-relative">
          <img
            src="assets/img/front-pages/backgrounds/hero-bg.png"
            alt="hero background"
            class="position-absolute top-0 start-50 translate-middle-x object-fit-cover w-100 h-100"
            data-speed="1" />
          <div class="container">
            <div class="hero-text-box text-center position-relative">
          <h1 class="headline-2r">Selamat Datang di <span>2R Service</span> !</h1>
            </div>
            <div id="heroDashboardAnimation" class="hero-animation-img">
                <div id="heroAnimationImg" class="position-relative hero-dashboard-img">
                  <img
                    src="assets/img/front-pages/landing-page/hero-dashboard-light.png"
                    alt="hero dashboard"
                    class="animation-img"
                    data-app-light-img="front-pages/landing-page/hero-dashboard-light.png"
                    data-app-dark-img="front-pages/landing-page/hero-dashboard-light.png" />
                </div>
              </a>
            </div>
          </div>
        </div>
        <div class="landing-hero-blank"></div>
      </section>
      <!-- Hero: End -->

<section id="tentang-2r" style="padding-top: 400px; padding-bottom: 150px; class= py-5 bg-white">
  <div class="container text-center">
          <h2 class="text-center mb-1">
                        <span class="position-relative fw-extrabold z-1">
              Tentang Kami
              <img
                src="assets/img/front-pages/icons/section-title-icon.png"
                alt="laptop charging"
                class="section-title-img position-absolute object-fit-contain bottom-0 z-n1" />
            </span>
          </h2>
    <h5 class="text-muted mb-5">
      <strong>2R Service</strong> adalah bengkel motor terpercaya yang mengutamakan kecepatan, transparansi, dan kenyamanan pelanggan.
      Kami menyediakan berbagai layanan perawatan motor dengan tim profesional dan sistem antrian modern.
    </h5>
    <div class="masonry-grid">
      <img src="<?= base_url('assets/img/landing/about/bengkel1.jpg') ?>" alt="Foto 1">
      <img src="<?= base_url('assets/img/landing/about/bengkel2.jpg') ?>" alt="Foto 2">
      <img src="<?= base_url('assets/img/landing/about/bengkel3.jpg') ?>" alt="Foto 3">
      <img src="<?= base_url('assets/img/landing/about/bengkel4.jpg') ?>" alt="Foto 4">
      <img src="<?= base_url('assets/img/landing/about/bengkel5.jpg') ?>" alt="Foto 5">
      <img src="<?= base_url('assets/img/landing/about/bengkel6.jpg') ?>" alt="Foto 6">
      <img src="<?= base_url('assets/img/landing/about/bengkel7.jpg') ?>" alt="Foto 7">
      <img src="<?= base_url('assets/img/landing/about/bengkel8.jpg') ?>" alt="Foto 8">
    </div>
  </div>
</section>
<style>
  .masonry-grid {
  column-count: 3;
  column-gap: 1rem;
}

.masonry-grid img {
  width: 100%;
  margin-bottom: 1rem;
  border-radius: 8px;
  display: block;
  break-inside: avoid;
  box-shadow: 0 2px 8px rgba(0,0,0,0.1);
  transition: transform 0.2s ease;
}

.masonry-grid img:hover {
  transform: scale(1.03);
}

/* Responsive */
@media (max-width: 768px) {
  .masonry-grid {
    column-count: 2;
  }
}

@media (max-width: 576px) {
  .masonry-grid {
    column-count: 1;
  }
}

</style>

      <!-- Useful features: Start -->
      <div data-bs-spy="scroll" class="scrollspy-example">
      <section id="LandingFeatures" class="section-py landing-features bg-light">
          <h2 class="text-center fw-extrabold z-1">
            Semua yang Anda Butuhkan Ada di
                        <span class="position-relative fw-extrabold z-1">
              2R Service
              <img
                src="assets/img/front-pages/icons/section-title-icon.png"
                alt="laptop charging"
                class="section-title-img position-absolute object-fit-contain bottom-0 z-n1" />
            </span>
          </h2>
          <h4 class="text-center mb-12">
            Jenis Pelayanan Utama
          </h4>
          <div class="features-icon-wrapper row gx-0 gy-6 g-sm-12">
            <div class="col-lg-4 col-sm-6 text-center features-icon-box">
              <div class="text-center mb-4">
                <img src="assets/img/front-pages/icons/laptop.png" alt="laptop charging" />
              </div>
              <h5 class="mb-2">Service Berat</h5>
              <p class="features-icon-description">
              Menyediakan berbagai macam jenis service berat seperti pemeliharaan mesin.
              </p>
            </div>
            <div class="col-lg-4 col-sm-6 text-center features-icon-box">
              <div class="text-center mb-4">
                <img src="assets/img/front-pages/icons/rocket.png" alt="transition up" />
              </div>
              <h5 class="mb-2">Service Ringan</h5>
              <p class="features-icon-description">
                Mengganti ban sepeda motor, oli, dan lainnya.
              </p>
            </div>
            <div class="col-lg-4 col-sm-6 text-center features-icon-box">
              <div class="text-center mb-4">
                <img src="assets/img/front-pages/icons/paper.png" alt="edit" />
              </div>
              <h5 class="mb-2">Sparepart</h5>
              <p class="features-icon-description">
                Menyediakan berbagai sparepart untuk kebutuhan sepeda motor anda.
              </p>
            </div>
          </div>
        </div>
      </section>
      
      <!-- Our great team: Start -->
      <section id="landingTeam" class="section-py landing-team">
        <div class="container">
          <h2 class="text-center mb-1">
            <span class="position-relative fw-extrabold z-1"
              >Sosok di Balik 2R Service
              <img
                src="assets/img/front-pages/icons/section-title-icon.png"
                alt="laptop charging"
                class="section-title-img position-absolute object-fit-contain bottom-0 z-n1" />
            </span>
          </h2>
          <p class="text-center mb-md-11 pb-0 pb-xl-12">Siapakah Sosok Dibalik Bengkel 2R Service?</p>
          <div class="row gy-12 mt-2 justify-content-center">
            <div class="col-lg-3 col-sm-6">
              <div class="card mt-3 mt-lg-0 shadow-none">
                <div class="bg-label-info border border-bottom-0 border-label-info position-relative team-image-box">
                  <img
                    src="assets/img/front-pages/landing-page/team-member-2.png"
                    class="position-absolute card-img-position bottom-0 start-50 scaleX-n1-rtl"
                    alt="human image" />
                </div>
                <div class="card-body border border-top-0 border-label-info text-center">
                  <h5 class="card-title mb-0">Riki Andrian</h5>
                  <p class="text-muted mb-0">UI Designer</p>
                </div>
              </div>
            </div>
            <div class="col-lg-3 col-sm-6">
              <div class="card mt-3 mt-lg-0 shadow-none">
                <div
                  class="bg-label-success border border-bottom-0 border-label-success position-relative team-image-box">
                  <img
                    src="assets/img/front-pages/landing-page/team-member-4.png"
                    class="position-absolute card-img-position bottom-0 start-50 scaleX-n1-rtl"
                    alt="human image" />
                </div>
                <div class="card-body border border-top-0 border-label-success text-center">
                  <h5 class="card-title mb-0">Erlangga Lingga Bhuana</h5>
                  <p class="text-muted mb-0">Full Stack Developer</p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- Our great team: End -->

      <!-- Fun facts: Start -->
      <section id="landingFunFacts" class="section-py landing-fun-facts">
            <section id="landingTeam" class="section-py landing-team">
        <div class="container">
        <h2 class="text-center" style="margin-bottom: 50px;">
            <span class="position-relative fw-extrabold z-1">
              2R Service Achievment
              <img
                src="assets/img/front-pages/icons/section-title-icon.png"
                alt="laptop charging"
                class="section-title-img position-absolute object-fit-contain bottom-0 z-n1" />
            </span>
          </h2>
        <div class="container">
          <div class="row gy-6">
            <div class="col-sm-6 col-lg-3">
              <div class="card border border-primary shadow-none">
                <div class="card-body text-center">
                  <img src="assets/img/front-pages/icons/laptop.png" alt="laptop" class="mb-4" />
                  <h3 class="mb-0">30k+</h3>
                  <p class="fw-medium mb-0">
                    Total Motor<br/>
                    Diperbaiki
                  </p>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card border border-success shadow-none">
                <div class="card-body text-center">
                  <img src="assets/img/front-pages/icons/user-success.png" alt="laptop" class="mb-4" />
                  <h3 class="mb-0">4,5k+</h3>
                  <p class="fw-medium mb-0">
                    Total Pelanggan<br/>
                    Tahunan
                  </p>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card border border-info shadow-none">
                <div class="card-body text-center">
                  <img src="assets/img/front-pages/icons/diamond-info.png" alt="laptop" class="mb-4" />
                  <h3 class="mb-0">4.8/5</h3>
                  <p class="fw-medium mb-0">
                    Rating Pelayanan<br />
                    Tertinggi
                  </p>
                </div>
              </div>
            </div>
            <div class="col-sm-6 col-lg-3">
              <div class="card border border-warning shadow-none">
                <div class="card-body text-center">
                  <img src="assets/img/front-pages/icons/check-warning.png" alt="laptop" class="mb-4" />
                  <h3 class="mb-0">100%</h3>
                  <p class="fw-medium mb-0">
                    Garansi Dalam<br />
                    Sebulan
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
      <!-- Fun facts: End -->

    </div>

    <!-- / Sections:End -->

    <!-- Footer: Start -->
    <footer class="landing-footer bg-body footer-text">
      <div class="footer-top position-relative overflow-hidden z-1">
        <img
          src="<?= base_url('assets/img/front-pages/backgrounds/footer-bg-light.png') ?>"
          alt="footer bg"
          class="footer-bg banner-bg-img z-n1"
          data-app-light-img="front-pages/backgrounds/footer-bg-light.png"
          data-app-dark-img="front-pages/backgrounds/footer-bg-dark.png" />
        <div class="container">
          <div class="row gx-0 gy-6 g-lg-10">
            <div class="col-lg-5">
              <a href="landing-page.html" class="app-brand-link mb-6">
                <span class="app-brand-logo demo">
              <a href="<?= base_url() ?>" class="app-brand-link mt-n8 mb-3 d-flex align-items-center">

  <span class="app-brand-logo demo">
    <img src="<?= base_url('assets/img/branding/logo.png') ?>" alt="Logo" style="height: 60px;">
  </span>
  <span class="app-brand-text demo footer-link fw-bold ms-2 ps-1">2R Service</span>
</a>
              <p class="footer-text footer-logo-description mb-6">
                Bengkel motor terpercaya yang mengutamakan kecepatan, transparansi, dan kenyamanan pelanggan.
              </p>
            </div>
  <div class="footer-bottom py-4 mt-3 border-top">
    <div class="container d-flex flex-wrap justify-content-between text-center text-md-start">
      <div class="mb-2 mb-md-0">
        <span class="footer-bottom-text">&copy; <script>document.write(new Date().getFullYear());</script> 2R Service. All rights reserved.</span>
      </div>
      <div>
        <a href="https://github.com" class="me-3" target="_blank">
          <img src="<?= base_url('assets/img/front-pages/icons/github.svg') ?>" alt="GitHub Icon" />
        </a>
        <a href="https://facebook.com" class="me-3" target="_blank">
          <img src="<?= base_url('assets/img/front-pages/icons/facebook.svg') ?>" alt="Facebook Icon" />
        </a>
        <a href="https://twitter.com" class="me-3" target="_blank">
          <img src="<?= base_url('assets/img/front-pages/icons/twitter.svg') ?>" alt="Twitter Icon" />
        </a>
        <a href="https://instagram.com" target="_blank">
          <img src="<?= base_url('assets/img/front-pages/icons/instagram.svg') ?>" alt="Instagram Icon" />
        </a>
      </div>
    </div>
  </div>
</footer>
<!-- Footer End -->

<!-- Core JS -->
<script src="<?= base_url('assets/vendor/libs/popper/popper.js') ?>"></script>
<script src="<?= base_url('assets/vendor/js/bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/node-waves/node-waves.js') ?>"></script>

<!-- Vendors JS -->
<script src="<?= base_url('assets/vendor/libs/nouislider/nouislider.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/swiper/swiper.js') ?>"></script>

<!-- Main JS -->
<script src="<?= base_url('assets/js/front-main.js') ?>"></script>
<script src="<?= base_url('assets/js/front-page-landing.js') ?>"></script>
<script>
  document.querySelectorAll('.scroll-link').forEach(link => {
    link.addEventListener('click', function (e) {
      e.preventDefault(); // cegah hash masuk ke URL

      const targetID = this.getAttribute('href');
      const targetEl = document.querySelector(targetID);

      if (targetEl) {
        const offset = 80; // sesuaikan dengan tinggi navbar
        const targetPos = targetEl.offsetTop - offset;

        window.scrollTo({
          top: targetPos,
          behavior: 'smooth'
        });

        // Hapus hash dari URL setelah scroll
        history.replaceState(null, '', window.location.pathname);
      }
    });
  });
</script>

</body>
</html>
