    <?php $this->load->view('template/header'); ?>
    <?php $this->load->view('template/sidebar'); ?>

    <div class="layout-page">

<div class="container text-center mt-4 p-9">
    <h4>Riwayat Servis Semua Pengguna</h4>
<form method="get" class="row mb-3">
    <div class="col-md-2">
        <select name="bulan" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">Pilih Bulan</option>
        <?php for ($b = 1; $b <= 12; $b++): ?>
            <option value="<?= $b ?>" <?= ($bulan == $b ? 'selected' : '') ?>>
            <?= date('F', mktime(0, 0, 0, $b, 1)) ?>
            </option>
        <?php endfor; ?>
        </select>
    </div>
    <div class="col-md-2">
        <select name="tahun" class="form-select form-select-sm" onchange="this.form.submit()">
        <option value="">Pilih Tahun</option>
        <?php
            $tahun_now = date('Y');
            for ($t = $tahun_now; $t >= $tahun_now - 3; $t--):
        ?>
            <option value="<?= $t ?>" <?= ($tahun == $t ? 'selected' : '') ?>><?= $t ?></option>
        <?php endfor; ?>
        </select>
    </div>
    </form>
    <?php if ($bulan && $tahun): ?>
    <div class="alert alert-info small py-2">
        Menampilkan data servis bulan <strong><?= date('F', mktime(0, 0, 0, $bulan, 1)) ?></strong>
        tahun <strong><?= $tahun ?></strong>.
        <a href="<?= base_url('Riwayat_operator') ?>" class="text-danger ms-2 small">Reset Filter</a>
    </div>
    <?php endif; ?>
                <a href="<?= base_url('riwayat/export_pdf') ?>" class="btn btn-danger btn-sm mb-3" target="_blank">
            <i class="ti ti-download"></i> Export PDF
        </a>

    <table class="table table-bordered table-striped mt-3">
        <thead>
        <tr>
            <th>No</th>
            <th>Nama Pengguna</th>
            <th>Layanan</th>
            <th>Tanggal</th>
            <th>Status</th>
            <th>Catatan</th>
        </tr>
        </thead>
        <tbody>
        <?php $no = 1; foreach ($riwayat as $r): ?>
            <tr>
            <td><?= $no++ ?></td>
            <td><?= $r['nama'] ?? '-' ?></td>
            <td><?= $r['layanan'] ?></td>
            <td><?= date('d M Y, H:i', strtotime($r['tanggal'])) ?></td>
            <td><span class="badge bg-label-<?= $r['status'] == 'selesai' ? 'success' : 'danger' ?>">
                <?= ucfirst($r['status']) ?>
            </span></td>
            <td><?= $r['catatan'] ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
    <div>
    </div>
        </div>
