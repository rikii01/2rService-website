<!doctype html>

<html
  lang="en"
  class="light-style layout-wide customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="assets/"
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


  <body>
    <!-- Content -->

    <div class="authentication-wrapper authentication-cover">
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
        <div class="d-none d-lg-flex col-lg-8 p-0">
          <div class="auth-cover-bg auth-cover-bg-color d-flex justify-content-center align-items-center">
<img
  src="<?= base_url('assets/img/illustrations/auth-register-illustration-light.png') ?>"
  alt="auth-register-cover"
  class="my-5 auth-illustration"/>

<img
  src="<?= base_url('assets/img/illustrations/bg-shape-image-light.png') ?>"
  alt="auth-register-cover"
  class="platform-bg"/>

          </div>
        </div>
        <!-- /Left Text -->

        <!-- Register -->
        <div class="d-flex col-12 col-lg-4 align-items-center authentication-bg p-sm-12 p-6">
          <div class="w-px-400 mx-auto mt-12 pt-5">
            <h4 class="mb-1">Jadilah Bagian dari 2R Service 🚀</h4>

    <form id="formAuthentication" class="mb-6" action="<?= base_url('auth/regis') ?>" method="POST">
        <div class="mb-6">
          <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible" role="alert">
          <?= $this->session->flashdata('error'); ?>
      <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
          </div>
    <?php endif; ?>

    <label for="username" class="form-label">Username</label>
    <input type="text" class="form-control" id="username" name="nama" placeholder="Enter your username" required />
  </div>
  <div class="mb-6">
    <label for="email" class="form-label">Email</label>
    <input type="email" class="form-control" id="email" name="email" placeholder="Enter your email" required />
  </div>
  <div class="mb-6 form-password-toggle">
    <label class="form-label" for="password">Password</label>
    <div class="input-group input-group-merge">
      <input
        type="password"
        id="password"
        class="form-control"
        name="password"
        placeholder="••••••••••"
        required />
      <span class="input-group-text cursor-pointer"><i class="ti ti-eye-off"></i></span>
    </div>
  </div>
  <div class="mb-6 mt-8">
    <div class="form-check mb-8 ms-2">
      <input class="form-check-input" type="checkbox" id="terms-conditions" name="terms" required />
      <label class="form-check-label" for="terms-conditions">
        I agree to <a href="javascript:void(0);">privacy policy & terms</a>
      </label>
    </div>
  </div>
  <div class="mb-3">
  <label for="captcha" class="form-label">Captcha</label>
  <div class="mb-2">
    <?= $captcha_image ?>
  </div>
  <input type="text" class="form-control" name="captcha" placeholder="Masukkan kode di atas" required>
</div>

  <button type="submit" class="btn btn-secondary d-grid w-100">Sign up</button>
</form>


            <p class="text-center">
              <span>Already have an account?</span>
              <a href="<?= base_url('auth/login') ?>">
                <span>Sign in instead</span>
              </a>
            </p>


            </div>
          </div>
        </div>
        <!-- /Register -->
      </div>
    </div>

    <!-- / Content -->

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

