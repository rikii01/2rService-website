<!-- Footer -->
<footer class="footer bg-dark">
                  <div
                    class="container-fluid d-flex flex-md-row flex-column justify-content-between align-items-md-center gap-1 container-p-x py-4">
                    <div>
                      <a
                        href="https://demos.pixinvent.com/vuexy-html-admin-template/landing/"
                        target="_blank"
                        class="footer-text fw-medium"
                        >Vuexy</a
                      >
                      ©
                    </div>
                    <div class="d-flex flex-column flex-sm-row">
                      <a href="https://themeforest.net/licenses/standard" class="footer-link me-6" target="_blank"
                        >License</a
                      >
                      <a href="javascript:void(0)" class="footer-link me-6">Help</a>
                      <a href="javascript:void(0)" class="footer-link me-6">Contact</a>
                      <a href="javascript:void(0)" class="footer-link">Terms &amp; Conditions</a>
                    </div>
                  </div>
                </footer> 
<!-- / Footer -->

</div> <!-- /content-wrapper -->
</div> <!-- /layout-page -->  
</div> <!-- /layout-container -->
</div> <!-- /layout-wrapper -->

<div class="layout-overlay layout-menu-toggle"></div>
<div class="drag-target"></div>

<script src="<?= base_url('assets/vendor/libs/jquery/jquery.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/popper/popper.js') ?>"></script>
<script src="<?= base_url('assets/vendor/js/bootstrap.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/node-waves/node-waves.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js') ?>"></script>
<script src="<?= base_url('assets/vendor/js/menu.js') ?>"></script>

<!-- Swiper -->
<script src="<?= base_url('assets/vendor/libs/swiper/swiper.js') ?>"></script>

<!-- ApexCharts -->
<script src="<?= base_url('assets/vendor/libs/apex-charts/apexcharts.js') ?>"></script>

<!-- DataTables -->
<script src="<?= base_url('assets/vendor/libs/datatables/jquery.dataTables.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/datatables-bs5/datatables.bootstrap5.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/datatables-responsive/datatables.responsive.js') ?>"></script>
<script src="<?= base_url('assets/vendor/libs/datatables-responsive-bs5/responsive.bootstrap5.js') ?>"></script>

<!-- Main & Dashboard JS -->
<script src="<?= base_url('assets/js/main.js') ?>"></script>
<!-- Custom JS untuk Dashboard -->
<script src="<?= base_url('assets/js/dashboard-custom.js') ?>"></script>
<script src="<?= base_url('assets/js/custom-slider.js') ?>"></script>


<script src="<?= base_url('assets/js/dashboards-analytics.js') ?>"></script>

<!-- Swiper -->
<script src="<?= base_url('assets/vendor/libs/swiper/swiper.js') ?>"></script>

<!-- Dashboard Custom JS -->
<script src="<?= base_url('assets/js/Dashboard-custom.js') ?>"></script>


<!-- Custom Init Swiper -->
<script src="<?= base_url('assets/js/custom-swiper.js') ?>"></script>

<script>
  function updateAntrianStatus() {
    fetch(base_url + 'api/antrian')
      .then(response => response.json())
      .then(data => {
        document.getElementById('menunggu-count').innerText = data.menunggu;
        document.getElementById('proses-count').innerText   = data.proses;
        document.getElementById('selesai-count').innerText  = data.selesai;
        document.getElementById('total-count').innerText    = data.total;
      })
      .catch(error => console.error('Gagal ambil data:', error));
  }

  // Jalankan pertama kali & setiap 10 detik
  updateAntrianStatus();
  setInterval(updateAntrianStatus, 10000);
</script>

<script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
<script>
  let qrScanner;
  function startScanner() {
    qrScanner = new Html5Qrcode("reader");
    qrScanner.start(
      { facingMode: "environment" },
      { fps: 10, qrbox: 250 },
      qrCodeMessage => {
        document.getElementById('scan-result').innerHTML =
          `<div class="alert alert-success">QR Terdeteksi: ${qrCodeMessage}</div>`;
        qrScanner.stop().then(() => {
          window.location.href = qrCodeMessage;
        });
      },
      error => {
        // console.log("Scan error", error);
      }
    ).catch(err => {
      document.getElementById('scan-result').innerHTML =
        `<div class="alert alert-danger">Gagal membuka kamera: ${err}</div>`;
    });
  }

  const modal = document.getElementById('scanModal');
  modal.addEventListener('shown.bs.modal', startScanner);
  modal.addEventListener('hidden.bs.modal', () => {
    if (qrScanner) qrScanner.stop();
    document.getElementById('reader').innerHTML = '';
    document.getElementById('scan-result').innerHTML = '';
  });
</script>

<script>
  function loadDetail(url) {
    // Kosongkan konten sebelum isi baru
    document.getElementById('detailContent').innerHTML = '<div class="text-center text-muted">Memuat data...</div>';
    
    // Tampilkan modal
    var modal = new bootstrap.Modal(document.getElementById('modalDetail'));
    modal.show();

    // Ambil detail produk via AJAX
    fetch(url)
      .then(res => res.text())
      .then(html => {
        document.getElementById('detailContent').innerHTML = html;
      })
      .catch(err => {
        document.getElementById('detailContent').innerHTML = '<div class="alert alert-danger">Gagal memuat data.</div>';
      });
  }
</script>


</body>
</html>
