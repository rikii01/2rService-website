<!doctype html>
<html
  lang="en"
  class="light-style layout-wide customizer-hide"
  dir="ltr"
  data-theme="theme-default"
  data-assets-path="<?= base_url('assets/') ?>"
  data-template="vertical-menu-template"
  data-style="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />

  <title>Two Steps Verifications Basic - Pages | Vuexy - Bootstrap Admin Template</title>
  <meta name="description" content="" />

  <!-- Favicon -->
  <link rel="icon" type="image/x-icon" href="<?= base_url('assets/img/favicon/favicon.ico') ?>" />

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Public+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,300;1,400;1,500;1,600;1,700&display=swap" rel="stylesheet" />

  <!-- Icons -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/fontawesome.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/tabler-icons.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/fonts/flag-icons.css') ?>" />

  <!-- Core CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/core.css') ?>" class="template-customizer-core-css" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/rtl/theme-default.css') ?>" class="template-customizer-theme-css" />
  <link rel="stylesheet" href="<?= base_url('assets/css/demo.css') ?>" />

  <!-- Vendors CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/node-waves/node-waves.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/typeahead-js/typeahead.css') ?>" />
  <link rel="stylesheet" href="<?= base_url('assets/vendor/libs/@form-validation/form-validation.css') ?>" />

  <!-- Page CSS -->
  <link rel="stylesheet" href="<?= base_url('assets/vendor/css/pages/page-auth.css') ?>" />

  <!-- Helpers -->
  <script src="<?= base_url('assets/vendor/js/helpers.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/js/template-customizer.js') ?>"></script>
  <script src="<?= base_url('assets/js/config.js') ?>"></script>
</head>


  <body>
    <!-- Content -->

    <div class="authentication-wrapper authentication-basic px-6">
      <div class="authentication-inner py-6">
        <!-- Verify Email -->
        <div class="card">
          <div class="card-body">
            <!-- Logo -->
            <div class="app-brand justify-content-center mb-5">
              <a href="<?= base_url() ?>" class="app-brand-link">
                <span class="app-brand-logo demo">
                  <img src="<?= base_url('assets/img/branding/logo.png') ?>" alt="Logo" style="height: 80px;">
                </span>
                  <h3 class="app-brand-text demo menu-text fw-bold ms-2 ps-1">2R Service</h3>
              </a>
            </div>
            <!-- /Logo -->
<h4 class="mb-1">Masukkan Kode OTP</h4>
<p class="text-start mb-6">
  Kami telah mengirim 6 digit kode OTP ke email anda
</p>

<!-- ✅ Tampilkan flashdata jika ada -->
<?php if ($this->session->flashdata('error')): ?>
  <div class="alert alert-danger">
    <?= $this->session->flashdata('error') ?>
  </div>
<?php endif; ?>

<p class="mb-0">Masukkan 6 digit kode OTP anda</p>

<form id="twoStepsForm" action="<?= base_url('auth/verify_otp') ?>" method="post">
  <div class="mb-6">
    <div class="auth-input-wrapper d-flex align-items-center justify-content-between numeral-mask-wrapper">
      <?php for ($i = 1; $i <= 6; $i++): ?>
        <input
          type="tel"
          class="form-control auth-input h-px-50 text-center numeral-mask mx-sm-1 my-2 otp-input"
          maxlength="1"
          data-index="<?= $i ?>"
          required />
      <?php endfor; ?>
    </div>

    <!-- Hidden input gabungan OTP -->
    <input type="hidden" name="otp" id="otpFinal" />
  </div>

  <button type="submit" class="btn btn-primary d-grid w-100 mb-6">Verifikasi OTP</button>

  <div class="text-center">
    Tidak menerima kode?
    <a href="javascript:void(0);">Kirim Ulang</a>
  </div>
</form>

<!-- Script: Gabungkan 6 input menjadi satu value -->
<script>
  const inputs = document.querySelectorAll('.otp-input');
  const hiddenOTP = document.getElementById('otpFinal');

  inputs.forEach((input, i) => {
    input.addEventListener('input', () => {
      // Pindah fokus otomatis
      if (input.value.length === 1 && i < inputs.length - 1) {
        inputs[i + 1].focus();
      }
      // Gabungkan semua input ke satu string
      let otp = '';
      inputs.forEach(inp => otp += inp.value);
      hiddenOTP.value = otp;
    });

    // Arah panah kiri/kanan navigasi
    input.addEventListener('keydown', (e) => {
      if (e.key === "Backspace" && input.value === '' && i > 0) {
        inputs[i - 1].focus();
      }
    });
  });
</script>


    <!-- / Content -->

<!-- Core JS -->
<!-- build:js assets/vendor/js/core.js -->

<script src="<?= base_url('assets/vendor/libs/jquery/jquery.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/popper/popper.js') ?>"></script>
<script src="<?= base_url('assets/vendor/js/bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/node-waves/node-waves.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/hammer/hammer.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/i18n/i18n.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/typeahead-js/typeahead.js') ?>"></script>
<script src="<?= base_url('assets/vendor/js/menu.js') ?>"></script>

<!-- endbuild -->

<!-- Vendors JS -->
<script src="<?= base_url('assets/vendor/libs/cleavejs/cleave.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/@form-validation/popular.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/@form-validation/bootstrap5.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/@form-validation/auto-focus.js') ?>"></script>

<!-- Main JS -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>

<!-- Page JS -->
<script src="<?= base_url('assets/js/pages-auth.js') ?>"></script>
<script src="<?= base_url('assets/js/pages-auth-two-steps.js') ?>"></script>

</body>
</html>
