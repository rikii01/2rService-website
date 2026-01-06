<div class="layout-page">

<div class="row">
  <!-- KIRI: Swiper -->
  <div class="col-lg-6">
    <div class="swiper-container swiper-card-advance-bg" id="swiper-with-pagination-cards">
      <div class="swiper-wrapper">

        <!-- Slide 1: Status Antrian -->
        <div class="swiper-slide">
          <div class="row">
            <div class="col-12">
              <h5 class="text-white mb-0">Status Antrian</h5>
              <small>Update real-time jumlah antrian</small>
            </div>
            <div class="row">
<div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
  <h6 class="text-white mt-0 mt-md-3 mb-4">Antrian Hari Ini</h6>
  <div class="row">
    <div class="col-6">
      <ul class="list-unstyled mb-0">
        <li class="d-flex mb-4 align-items-center">
          <p class="mb-0 fw-medium me-2 website-analytics-text-bg" id="antrian-menunggu">0</p>
          <p class="mb-0">Sedang Mengantri</p>
        </li>
        <li class="d-flex align-items-center">
          <p class="mb-0 fw-medium me-2 website-analytics-text-bg" id="antrian-proses">0</p>
          <p class="mb-0">Sedang Proses</p>
        </li>
      </ul>
    </div>
    <div class="col-6">
      <ul class="list-unstyled mb-0">
        <li class="d-flex mb-4 align-items-center">
          <p class="mb-0 fw-medium me-2 website-analytics-text-bg" id="antrian-selesai">0</p>
          <p class="mb-0">Selesai</p>
        </li>
        <li class="d-flex align-items-center">
          <p class="mb-0 fw-medium me-2 website-analytics-text-bg" id="antrian-total">0</p>
          <p class="mb-0">Total Antrian</p>
        </li>
      </ul>
    </div>
  </div>
</div>
              <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
                <img src="<?= base_url('assets/img/illustrations/card-website-analytics-1.png') ?>" alt="Status Antrian" height="150" class="card-website-analytics-img" />
              </div>
            </div>
          </div>
        </div>

      <!-- Slide 2: Jadwal Bengkel -->
      <div class="swiper-slide">
        <div class="row">
          <div class="col-12">
            <h5 class="text-white mb-0">Jadwal Bengkel</h5>
            <small>Jam operasional & istirahat</small>
          </div>
          <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
            <h6 class="text-white mt-0 mt-md-3 mb-4">Jam Buka Hari Ini</h6>
            <ul class="list-unstyled mb-0">
              <li class="d-flex mb-3 align-items-center">
                <p class="mb-0 fw-medium me-2 website-analytics-text-bg">08:00</p>
                <p class="mb-0">Buka</p>
              </li>
              <li class="d-flex mb-3 align-items-center">
                <p class="mb-0 fw-medium me-2 website-analytics-text-bg">12:00 - 13:00</p>
                <p class="mb-0">Istirahat</p>
              </li>
              <li class="d-flex align-items-center">
                <p class="mb-0 fw-medium me-2 website-analytics-text-bg">17:00</p>
                <p class="mb-0">Tutup</p>
              </li>
            </ul>
          </div>
          <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
            <img src="<?= base_url('assets/img/illustrations/card-website-analytics-2.png') ?>" alt="Jadwal" height="150" class="card-website-analytics-img" />
          </div>
        </div>
      </div>

      <!-- Slide 3: Kontak Operator -->
      <div class="swiper-slide">
        <div class="row">
          <div class="col-12">
            <h5 class="text-white mb-0">Kontak Operator</h5>
            <small>Hubungi kami langsung</small>
          </div>
          <div class="col-lg-7 col-md-9 col-12 order-2 order-md-1 pt-md-9">
            <h6 class="text-white mt-0 mt-md-3 mb-4">Informasi Kontak</h6>
            <ul class="list-unstyled mb-0">
              <li class="d-flex mb-3 align-items-center">
                <p class="mb-0 fw-medium me-2 website-analytics-text-bg">0812-3456-7890</p>
                <p class="mb-0">WhatsApp</p>
              </li>
              <li class="d-flex mb-3 align-items-center">
                <p class="mb-0 fw-medium me-2 website-analytics-text-bg">@2rservice.id</p>
                <p class="mb-0">Instagram</p>
              </li>
              <li class="d-flex align-items-center">
                <p class="mb-0 fw-medium me-2 website-analytics-text-bg">2rservice@gmail.com</p>
                <p class="mb-0">Email</p>
              </li>
            </ul>
          </div>
          <div class="col-lg-5 col-md-3 col-12 order-1 order-md-2 my-4 my-md-0 text-center">
            <img src="<?= base_url('assets/img/illustrations/card-website-analytics-3.png') ?>" alt="Kontak" height="150" class="card-website-analytics-img" />
          </div>
        </div>
      </div>

      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

  <!-- Card Akses Form Antrian -->
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="card-body d-flex flex-column justify-content-between">
        <div>
          <h5 class="mb-3 card-title">Antrian Bengkel</h5>
          <p class="mb-4 text-body">
            <?= ($this->session->userdata('role') == 'operator') ? 'Tambah & kelola antrian pelanggan.' : 'Ambil nomor antrian layanan bengkel.' ?>
          </p>
        </div>
        <div class="d-flex justify-content-between align-items-center">
<a href="<?= base_url('antrian'); ?>" class="btn btn-success btn-sm">
  <?= ($this->session->userdata('role') == 'operator') ? 'Kelola Antrian' : 'Isi Form Antrian' ?>
</a>
      <!-- Kanan: Ilustrasi dibatasi ukuran -->
      <div style="width: 180px; height: 180px; flex-shrink: 0;">
        <img src="<?= base_url('assets/img/illustrations/montir.png') ?>" alt="Ilustrasi" 
            class="img-fluid" 
            style="object-fit: contain; width: 100%; height: 100%;">
      </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="row">

  <!-- Produk -->
  <div class="col-lg-3 col-md-6 my-6">
    <div class="card hover-shadow-glow card-produk border h-100">
      <div class="card-body">
        <h5 class="card-title">Produk📦</h5>
        <p class="card-text">Kelola daftar produk yang tersedia di bengkel.</p>
        <a href="<?= base_url('produk') ?>" class="btn btn-outline-info btn-sm">
          <?= ($this->session->userdata('role') == 'operator') ? 'Kelola Produk' : 'Lihat Produk' ?>
        </a>
      </div>
    </div>
  </div>

<!-- Card 2: Riwayat Servis (khusus user) -->
  <div class="col-lg-3 col-md-6 my-6">
    <div class="card hover-shadow-glow card-riwayat border h-100">
      <div class="card-body">
        <h5 class="card-title">Laporan Servis📜</h5>
        <p class="card-text">Lihat semua histori layanan servis di bengkel 2RService.</p>
        <a href="<?= base_url('Riwayat_operator') ?>" class="btn btn-outline-primary btn-sm">Lihat Laporan</a>
        
      </div>
    </div>
  </div>

<!-- Card 4: maps -->
<div class="col-lg-3 col-md-6 my-6">
  <div class="card hover-shadow-glow card-maps border h-100 overflow-hidden">
    <div class="map-container h-100">
      <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d944.194100886086!2d96.69523271207228!3d5.2034997784194745!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3047433ac37f82a1%3A0x51bf15150c2d55d7!2s6M3V%2B9X3%2C%20Bireun%20Mns%20Reuleut%2C%20Kota%20Juang%2C%20Bireuen%20Regency%2C%20Aceh%2C%20Indonesia!5e0!3m2!1sen!2sid!4v1751985002447!5m2!1sen!2sid"
        width="100%" height="100%" style="border:0;" allowfullscreen=""
        loading="lazy" referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</div>


<!-- Promo Card untuk Operator -->
<div class="col-lg-3 col-md-6 my-6">
  <div class="card hover-shadow-glow border h-100 promo-card-operator position-relative overflow-hidden">
    <video class="video-bg" autoplay loop muted playsinline>
      <source src="<?= base_url('assets/video/promo.mp4') ?>" type="video/mp4">
    </video>
    <div class="card-body d-flex flex-column justify-content-between h-100 position-relative text-white" style="z-index: 2;">
      <div>
        <h5 class="promo-title">Kelola Promo</h5>
        <p class="promo-desc">Edit teks promo</p>
      </div>
      <a href="<?= base_url('Promo/Edit') ?>" class="btn btn-sm btn-secondary mt-3">Edit</a>
    </div>
  </div>
</div>


</div>
</div>
</div>
</div>