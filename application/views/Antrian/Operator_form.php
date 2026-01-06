<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="layout-page">

<div class="container-xxl flex-grow-1 container-p-y pt-5">
  <h4 class="fw-bold mb-4 text-center">Tambah Antrian</h4>

  <div class="row justify-content-center p-11">
    <div class="col-md-6">
      <div class="card shadow">
        <div class="card-body">
          <form action="<?= base_url('antrian/admin_tambah') ?>" method="post">
            <!-- Nama Pelanggan -->
            <div class="mb-3">
              <label for="nama" class="form-label">Nama Pelanggan</label>
              <input type="text" class="form-control" id="nama" name="nama" placeholder="Nama Pelanggan (Opsional)">
            </div>

            <!-- Jenis Layanan -->
            <div class="mb-3">
              <label for="jenis_layanan" class="form-label">Jenis Layanan</label>
              <select name="jenis_layanan" id="jenis_layanan" class="form-select" required>
                <option value="">-- Pilih Jenis Layanan --</option>
                <option value="servis ringan">Servis Ringan</option>
                <option value="servis berat">Servis Berat</option>
                <option value="ganti oli">Ganti Oli</option>
                <option value="suku cadang">Pembelian Suku Cadang</option>
              </select>
            </div>
            
            <button type="submit" class="btn btn-primary w-100">+ Tambah Antrian</button>
          </form>
        </div>
      </div>
    </div>
  </div>
    <?php $this->load->view('template/footer'); ?>
</div>  
</div>

