<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="layout-page">

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y pt-5">
      <h4 class="fw-bold mb-3 text-center">Kelola Antrian Hari Ini</h4>

<div class="d-flex justify-content-center mb-3 gap-3">
  <a href="<?= base_url('antrian/form') ?>" class="btn btn-primary">+ Tambah Antrian</a>
  <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#scanModal">
    <i class="ti ti-qrcode"></i> Scan QR
  </button>
</div>

      <div class="row justify-content-center">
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
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $no = 1; foreach ($antrian as $a): ?>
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
                      <td>
                        <div class="d-flex flex-column flex-sm-row gap-2">
                        <form method="post" action="<?= base_url('antrian/ubah_status/' . $a->id) ?>">
                          <select name="status" class="form-select form-select-sm" onchange="this.form.submit()">
                            <option value="menunggu" <?= $a->status == 'menunggu' ? 'selected' : '' ?>>Menunggu</option>
                            <option value="proses" <?= $a->status == 'proses' ? 'selected' : '' ?>>Proses</option>
                            <option value="selesai" <?= $a->status == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                          </select>
                        </form>
                        <form method="post" action="<?= base_url('antrian/hapus/' . $a->id) ?>" onsubmit="return confirm('Yakin ingin menghapus antrian ini?');">
                          <button class= "btn btn-sm btn-danger" type="submit">Hapus</button>
                        </form>
                      </div>
                    </td>
                  </td>
                    </tr>
                  <?php endforeach; ?>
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
    </div>

    <div class="modal fade" id="scanModal" tabindex="-1" aria-labelledby="scanModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="scanModalLabel">Scan QR Antrian</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
      </div>
      <div class="modal-body text-center">
        <div id="reader" style="width: 100%; max-width: 500px; margin: 0 auto;"></div>
        <div id="scan-result" class="mt-3"></div>
      </div>
    </div>
  </div>
</div>

    <!-- ✅ Footer -->
    <?php $this->load->view('template/footer'); ?>
  </div> <!-- /content-wrapper -->
</div> <!-- /layout-page -->
