<!doctype html>
<html lang="en" class="light-style layout-wide customizer-hide" dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?= base_url('assets/') ?>"
  data-template="horizontal-menu-template"
  data-style="light">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login - 2R Service</title>
  <meta name="description" content="Halaman Login 2R Service" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon/favicon.ico') ?>" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/fontawesome.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/tabler-icons.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/flag-icons.css') ?>" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/core.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/theme-default.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/css/demo.css') ?>" />

  <!-- Vendor CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/node-waves/node-waves.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/typeahead-js/typeahead.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/@form-validation/form-validation.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/pages/page-auth.css') ?>" />

  <!-- Helpers -->
  <script src="<?= base_url('assets/vendor/js/helpers.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/js/template-customizer.js') ?>"></script>
  <script src="<?= base_url('assets/js/config.js') ?>"></script>


</head>

  <body >
    <!-- Content -->

    <div class="authentication-wrapper authentication-cover" >
      <!-- Logo -->
      <a href="<?= base_url() ?>" class="app-brand auth-cover-brand">
                <span class="app-brand-logo demo">
                  <img src="<?= base_url('assets/img/branding/logo.png') ?>" alt="Logo" style="height: 60px;">
                </span>
        <span class="app-brand-text demo text-heading fw-bold">2R Service</span>
      </a>
      <!-- /Logo -->
      <div class="authentication-inner row m-0">
        <!-- /Left Text -->
        <div class="d-none d-lg-flex col-lg-8 p-0" >
          <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
            <img
              src="/assets/img/illustrations/auth-login-illustration-light.png"
              alt="auth-login-cover"
              class="my-5 auth-illustration"
              data-app-light-img="illustrations/auth-login-illustration-light.png"
              />

            <img
              src="/assets/img/illustrations/bg-shape-image-light.png"
              alt="auth-login-cover"
              class="platform-bg"
              data-app-light-img="illustrations/bg-shape-image-light.png"
              />
          </div>
        </div>
        <!-- /Left Text -->

        <!-- Login -->
        <div class="d-flex col-12 col-lg-4 align-items-center authentication-bg p-sm-12 p-6">
          <div class="w-px-400 mx-auto mt-12 pt-5" >
            <h4 class="mb-1">Selamat Datang di 2R Service 🔥</h4>
            <p class="mb-6">Silakan Login Terlebih Dahulu</p>

              <?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger alert-dismissible" role="alert">
    <?= $this->session->flashdata('error') ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
  </div>
<?php endif; ?>

<form id="formAuthentication" class="mb-6" action="<?= base_url('auth/login') ?>" method="post">
  <div class="mb-6">
    <label for="email" class="form-label">Email Atau Username</label>
    <input
      type="text"
      class="form-control"
      id="email"
      name="email-username"
      placeholder="Enter your email or username"
      required
      autofocus />
  </div>
  <div class="mb-6 form-password-toggle">
    <label class="form-label" for="password">Password</label>
    <div class="input-group input-group-merge">
      <input
        type="password"
        id="password"
        class="form-control"
        name="password"
        placeholder="••••••••••••"
        required
        aria-describedby="password" />
      <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
    </div>
  </div>
  <div class="my-8">
    <div class="d-flex justify-content-between">
      <div class="form-check mb-0 ms-2">
        <input class="form-check-input" type="checkbox" id="remember-me" />
        <label class="form-check-label" for="remember-me"> Ingat Saya </label>
      </div>
<a href="<?= base_url('auth/forgot_password') ?>">
  <p class="mb-0">Forgot Password?</p>
</a>

    </div>
  </div>

  <!-- ✅ Tombol submit yang sesuai -->
  <button type="submit" class="btn btn-primary d-grid w-100">Sign in</button>
</form> 

            <p class="text-center">
              <span>New on our platform?</span>
              <a href="<?= base_url('auth/register') ?>">
                <span>Create an account</span>
              </a>
            </p>

                        <div class="divider my-6">
              <div class="divider-text">or</div>
            </div>
          
                          <a href="<?= base_url('auth/login_google') ?>" class="btn btn-outline-danger w-100 mb-3">
              <img src="<?= base_url('assets/img/icons/brands/google.png') ?>" alt="Google" style="width: 18px; margin-right: 8px;">
              Login dengan Google
            </a>
          </div>
        </div>
        <!-- /Login -->
      </div>
    </div>

    <!-- / Content -->

    <!-- Core JS -->
    <!-- build:js assets/vendor/js/core.js -->

<!-- Core JS -->
<script src="<?= base_url('assets/vendor/libs/jquery/jquery.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/popper/popper.js') ?>"></script>
<script src="<?= base_url('assets/vendor/js/bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/node-waves/node-waves.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/hammer/hammer.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/i18n/i18n.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/typeahead-js/typeahead.js') ?>"></script>
<script src="<?= base_url('assets/vendor/js/menu.js') ?>"></script>

<!-- Vendors JS -->
<script src="<?= base_url('assets/vendor/libs/@form-validation/popular.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/@form-validation/bootstrap5.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/@form-validation/auto-focus.js') ?>"></script>

<!-- Main JS -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>

<!-- Page JS -->
<script src="<?= base_url('assets/js/pages-auth.js') ?>"></script>

  </body>
</html>
