            <?php $this->load->view('template/header'); ?>
            <?php $this->load->view('template/sidebar'); ?>

            <div class="layout-page">


    <div class="container mt-5 mb-9">
    <h4>Edit Promo</h4>
    <form action="<?= base_url('promo/simpan_promo') ?>" method="post">
        
        <!-- Judul Promo -->
        <div class="mb-3">
        <label for="judul" class="form-label">Judul Promo (max 25 karakter)</label>
        <input type="text" name="judul" id="judul" class="form-control" maxlength="25" value="<?= $judul ?? '' ?>" required>
        </div>

        <!-- Deskripsi Promo -->
        <div class="mb-3">
        <label for="deskripsi" class="form-label">Deskripsi Promo (max 60 karakter)</label>
        <textarea name="deskripsi" id="deskripsi" rows="4" class="form-control" maxlength="60" required><?= $deskripsi ?? '' ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Simpan</button>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">Kembali</a>
    </form>
    </div>





