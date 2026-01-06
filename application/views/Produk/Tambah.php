<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="layout-page">

<div class="container">
  <h3>Form Tambah Produk</h3>
  <form action="<?= base_url('produk/simpan') ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
<form method="post" enctype="multipart/form-data">
  <div class="mb-3">
    <label for="nama" class="form-label">Nama Produk</label>
    <input type="text" class="form-control" name="nama" required>
  </div>
  <div class="mb-3">
    <label for="deskripsi" class="form-label">Deskripsi</label>
    <textarea class="form-control" name="deskripsi" rows="3"></textarea>
  </div>
<div class="mb-3">
  <label for="harga" class="form-label">Harga Produk</label>
  <input type="number" name="harga" id="harga" class="form-control" placeholder="Masukkan harga produk" required>
</div>
<div class="mb-3">
  <label for="stok" class="form-label">Stok Produk</label>
  <input type="number" name="stok" id="stok" class="form-control" placeholder="Jumlah stok tersedia" required>
</div>
  <div class="mb-3">
    <label for="foto" class="form-label">Upload foto</label>
    <input type="file" class="form-control" name="foto">
  </div>
  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="ditampilkan" value="1" checked>
    <label class="form-check-label">Tampilkan ke pengguna</label>
  </div>
  <button type="submit" class="btn btn-primary">Simpan</button>
  <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Batal</a>
</form>

</div>

<?php $this->load->view('template/footer'); ?>
</div>