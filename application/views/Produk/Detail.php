<div class="row">
  <div class="col-md-5 text-center">
    <img src="<?= base_url($produk->foto) ?>" class="img-fluid rounded" style="max-height: 250px; object-fit: contain;" alt="<?= $produk->nama ?>">
  </div>
  <div class="col-md-7">
    <h4><?= $produk->nama ?></h4>
    <p><?= $produk->deskripsi ?></p>
    <p><strong>Harga:</strong> Rp<?= number_format($produk->harga, 0, ',', '.') ?></p>
    <p><strong>Stok:</strong> <?= $produk->stok ?> item</p>
  </div>
</div>
