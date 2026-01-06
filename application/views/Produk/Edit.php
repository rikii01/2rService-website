<?php $this->load->view('template/header'); ?>
<?php $this->load->view('template/sidebar'); ?>

<div class="layout-page">

<div class="container-xxl flex-grow-1 container-p-y pt-4">
  <h4 class="fw-bold">🛠 Edit Produk</h4>

  <form action="<?= base_url('produk/update/' . $produk->id) ?>" method="post" enctype="multipart/form-data">
    <div class="mb-3">
      <label for="nama" class="form-label">Nama Produk</label>
      <input type="text" class="form-control" name="nama" value="<?= $produk->nama ?>" required>
    </div>

    <div class="mb-3">
      <label for="deskripsi" class="form-label">Deskripsi</label>
      <textarea class="form-control" name="deskripsi" rows="3"><?= $produk->deskripsi ?></textarea>
    </div>

    <div class="mb-3">
      <label for="harga" class="form-label">Harga</label>
      <input type="number" class="form-control" name="harga" value="<?= $produk->harga ?>" required>
    </div>

    <div class="mb-3">
      <label for="stok" class="form-label">Stok</label>
      <input type="number" class="form-control" name="stok" value="<?= $produk->stok ?>" required>
    </div>

    <div class="mb-3">
      <label for="foto" class="form-label">Foto Produk</label><br>
      <img src="<?= base_url($produk->foto) ?>" alt="Foto Produk" style="max-height:150px;" class="mb-2"><br>
      <input type="file" name="foto" class="form-control">
      <small class="text-muted">Biarkan kosong jika tidak ingin mengganti foto</small>
    </div>

    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    <a href="<?= base_url('produk') ?>" class="btn btn-secondary">Kembali</a>
  </form>
</div>

<?php $this->load->view('template/footer'); ?>
</div>