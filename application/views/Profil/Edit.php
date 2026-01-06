    <?php $this->load->view('template/header'); ?>
    <?php $this->load->view('template/sidebar'); ?>

    <div class="layout-page">

<style>
    .edit-card {
        background: #fff;
        border-radius: 1rem;
        box-shadow: 0 4px 16px rgba(0,0,0,0.05);
        padding: 30px;
        margin-top: 50px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .edit-card h4 {
        font-weight: bold;
    }

    .form-control:disabled {
        background-color: #f8f9fa;
    }

    .img-preview {
        width: 110px;
        height: 110px;
        object-fit: cover;
        border-radius: 50%;
        border: 4px solid #eee;
        margin-bottom: 1rem;
    }
    </style>

    <div class="container p-11">
    <div class="edit-card">
        <h4 class="text-center mb-4">Edit Profil</h4>
        
        <form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
        <input type="hidden" name="foto_lama" value="<?= $user['foto_profile'] ?>">

        <div class="text-center">
            <img src="<?= base_url('assets/img/avatars/' . $user['foto_profile']) ?>" class="img-preview">
        </div>

        <div class="mb-3">
            <label for="nama" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" name="nama" id="nama" value="<?= $user['nama'] ?>" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email (tidak bisa diubah)</label>
            <input type="email" class="form-control" id="email" value="<?= $user['email'] ?>" disabled>
        </div>

        <div class="mb-3">
            <label for="foto_profile" class="form-label">Ganti Foto Profil</label>
            <input type="file" class="form-control" name="foto_profile" id="foto_profile">
        </div>

        <div class="d-flex justify-content-between">
            <a href="<?= base_url('profil') ?>" class="btn btn-secondary">Batal</a>
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
        </form>
    </div>
    </div>
