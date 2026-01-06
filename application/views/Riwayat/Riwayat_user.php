    <?php $this->load->view('template/header'); ?>
    <?php $this->load->view('template/sidebar'); ?>

    <div class="layout-page">

  <div class="content-wrapper">
    <div class="container-xxl flex-grow-1 container-p-y pt-5">
        <div class="card-header d-flex justify-content-between align-items-center">
        <h5 class="card-title m-0 me-2">Riwayat Servis</h5>
        </div>

            <form method="get" class="row mb-3">
    <div class="col-md-2">
        <select name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">Pilih Bulan</option>
        <?php
            for ($b = 1; $b <= 12; $b++) {
            $selected = ($bulan == $b) ? 'selected' : '';
            echo "<option value='$b' $selected>" . date('F', mktime(0, 0, 0, $b, 10)) . "</option>";
            }
        ?>
        </select>
    </div>

    <div class="col-md-2">
        <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">Pilih Tahun</option>
        <?php
            $tahun_sekarang = date('Y');
            for ($t = $tahun_sekarang; $t >= $tahun_sekarang - 3; $t--) {
            $selected = ($tahun == $t) ? 'selected' : '';
            echo "<option value='$t' $selected>$t</option>";
            }
        ?>
        </select>
    </div>
    </form>
    <?php if ($bulan && $tahun): ?>
    <div class="alert alert-info small py-2">
    Menampilkan data servis bulan <strong><?= date('F', mktime(0, 0, 0, $bulan, 1)) ?></strong>
    tahun <strong><?= $tahun ?></strong>.
    <a href="<?= base_url('Riwayat') ?>" class="text-danger ms-2 small">Reset Filter</a>
    </div>
<?php endif; ?>
        <a href="<?= base_url('riwayat/export_pdf') ?>" class="btn btn-danger btn-sm mb-3" target="_blank">
            <i class="ti ti-download"></i> Export PDF
        </a>    
        <div class="table-responsive">
        <table class="table table-borderless border-top">
            <thead class="border-bottom">
            <tr>
                <th>Layanan</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
            </thead>
            <tbody>
            <?php if (empty($riwayat)) : ?>
                <tr>
                <td colspan="4" class="text-center text-muted py-4">Belum ada riwayat servis.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($riwayat as $r) : ?>
                <tr>
                    <td class="pt-4">
                    <div class="d-flex align-items-center">
                        <div class="d-flex flex-column">
                        <p class="mb-0 text-heading"><?= ucfirst($r['layanan'] ?? 'Servis Umum') ?></p>
                        </div>
                    </div>
                    </td>

                    <td class="pt-4">
                    <div class="d-flex flex-column">
                        <p class="mb-0 text-heading"><?= date('d M Y', strtotime($r['tanggal'])) ?></p>
                        <small class="text-body"><?= date('H:i', strtotime($r['tanggal'])) ?> WIB</small>
                    </div>
                    </td>

                    <td class="pt-4">
                    <span class="badge 
                        <?= ($r['status'] == 'selesai') ? 'bg-label-success' : 
                            (($r['status'] == 'proses') ? 'bg-label-warning' : 'bg-label-secondary') ?>">
                        <?= ucfirst($r['status']) ?>
                    </span>
                    </td>

                    <td class="pt-4">
                    <p class="mb-0 text-heading"><?= !empty($r['catatan']) ? $r['catatan'] : '-' ?></p>
                    </td>
                </tr>
                <?php endforeach; ?>
            <?php endif; ?>
            </tbody>
        </table>

        </div>
    </div>
    </div>
