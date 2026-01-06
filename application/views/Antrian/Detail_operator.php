<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="layout-page">

<div class="container-xxl flex-grow-1 container-p-y pt-5">
  <h4 class="fw-bold mb-4 text-center">Detail Antrian</h4>

  <div class="row justify-content-center">
    <div class="col-md-6 col-lg-5">
      <div class="card shadow p-4">
        <p><strong>Nama:</strong> <?= $antrian->nama ?? $antrian->nama_manual ?? 'Umum' ?></p>
        <p><strong>Nomor Antrian:</strong> <?= $antrian->nomor_antrian ?></p>
        <p><strong>Layanan:</strong> <?= $antrian->jenis_layanan ?></p>
        <p><strong>Status:</strong> 
          <span class="badge bg-<?= 
            $antrian->status == 'selesai' ? 'success' :
            ($antrian->status == 'proses' ? 'warning' : 'secondary') ?>">
            <?= ucfirst($antrian->status) ?>
          </span>
        </p>
        <a href="<?= base_url('antrian') ?>" class="btn btn-primary mt-3 w-100">Kembali</a>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('template/footer'); ?>
</div>
</div>
