<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="layout-page">

<div class="container">
  <h4 class="fw-bold mb-3 text-center">Antrian Hari Ini</h4>

  <!-- 🔘 Tombol Ambil Antrian -->
  <div class="d-flex justify-content-center mb-4">
    <form method="post" action="<?= base_url('antrian/daftar') ?>" class="d-flex gap-2">
      <select name="jenis_layanan" class="form-select" required>
        <option value="">-- Pilih Layanan --</option>
        <option value="servis ringan">Servis Ringan</option>
        <option value="servis berat">Servis Berat</option>
        <option value="ganti oli">Ganti Oli</option>
        <option value="suku cadang">Pembelian Suku Cadang</option>
      </select>
      <button type="submit" class="btn btn-primary">Ambil Antrian</button>
    </form>
  </div>

  <!-- 🔁 Daftar Antrian Hari Ini -->
  <div class="row justify-content-center p-11">
    <div class="col-lg-10">
      <div class="card shadow">
        <div class="card-body table-responsive">
          <table class="table table-bordered table-hover">
            <thead class="table-light">
              <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nomor</th>
                <th>Layanan</th>
                <th>Status</th>
                <th>QR Code</th>
              </tr>
            </thead>
            <tbody>
              <?php $no=1; foreach($antrian as $a): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td><?= $a->nama ?? $a->nama_manual ?? 'Umum' ?></td>
                <td><strong><?= $a->nomor_antrian ?></strong></td>
                <td><?= ucfirst($a->jenis_layanan) ?></td>
                <td>
                  <span class="badge bg-<?= 
                    $a->status == 'selesai' ? 'success' :
                    ($a->status == 'proses' ? 'warning' : 'secondary') ?>">
                    <?= ucfirst($a->status) ?>
                  </span>
                </td>
<td class="text-center">
  <?php if ($a->id_pengguna === $this->session->userdata('user_uuid')): ?>
    <?php if (!empty($a->qr_kode) && file_exists(FCPATH . $a->qr_kode)): ?>
      <img src="<?= base_url($a->qr_kode) ?>" width="100" alt="QR Code" class="img-thumbnail">
    <?php else: ?>
      <a href="<?= base_url('antrian/generate_qr/' . $a->id) ?>" class="btn btn-sm btn-success">
        Generate QR
      </a>
    <?php endif; ?>
  <?php else: ?>
    <span class="text-muted">-</span>
  <?php endif; ?>
</td>

              </tr>
              <?php endforeach ?>
              <?php if (empty($antrian)): ?>
              <tr>
                <td colspan="6" class="text-center text-muted">Belum ada antrian hari ini</td>
              </tr>
              <?php endif ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <?php $this->load->view('template/footer'); ?>
</div>
</div>



