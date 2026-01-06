<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="layout-page">

<!-- Konten Produk -->
  <div class="container-xxl flex-grow-1 container-p-y pt-5 produk">
    <!-- Judul -->
    <div class="pb-3 text-center">
      <h3 class="fw-bold text-dark">📦List Produk Bengkel</h3>
    </div>

    <!-- Card Produk -->
    <div class="row">
<?php if ($this->session->userdata('role') === 'operator'): ?>
  <div class="text-end mb-3">
    <a href="<?= base_url('produk/tambah') ?>" class="btn btn-success btn-sm">✚ Tambah Produk</a>
  </div>
<?php endif; ?>


      <?php foreach ($produk as $p): ?>
        <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
          <div class="card produk-card-glow h-100 shadow-sm">
            <img class="card-img-top" src="<?= base_url($p->foto) ?>" alt="<?= $p->nama ?>" />
            <div class="card-body">
              <h5 class="card-title"><?= $p->nama ?></h5>
              <p class="card-text"><?= character_limiter($p->deskripsi, 80) ?></p>
              <div class="d-flex justify-content-between flex-wrap gap-2">
                <a href="javascript:void(0)" class="btn btn-outline-primary btn-sm" onclick="loadDetail('<?= base_url('produk/detail/' . $p->id) ?>')">Detail</a>
                <?php if ($this->session->userdata('role') === 'operator'): ?>
                  <a href="<?= base_url('produk/edit/' . $p->id) ?>" class="btn btn-outline-warning btn-sm">Edit</a>
                  <a href="<?= base_url('produk/delete/' . $p->id) ?>" class="btn btn-outline-danger btn-sm" onclick="return confirm('Yakin ingin menghapus produk ini?')">Hapus</a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>
      <?php endforeach ?>
    </div>
  </div>

<!-- Modal Detail Produk -->
<div class="modal fade" id="modalDetail" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalDetailLabel">Detail Produk</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body" id="detailContent">
        <div class="text-center text-muted">Memuat data...</div>
      </div>
    </div>
  </div>
</div>

  <?php $this->load->view('template/footer'); ?>
</div>
