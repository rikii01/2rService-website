  <?php $this->load->view('template/header'); ?>
  <?php $this->load->view('template/sidebar'); ?>

  <div class="layout-page">

<style>
  .profile-card {
    background: #fff;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 4px 16px rgba(0,0,0,0.05);
    margin-top: 50px;
    margin-bottom: 120px;
  }

  .profile-header {
    height: 140px;
    background: linear-gradient(135deg, #a48bdc, #7c6dd7);
    position: relative;
  }

  .profile-avatar {
    width: 110px;
    height: 110px;
    object-fit: cover;
    border: 4px solid #fff;
    border-radius: 50%;
    position: absolute;
    bottom: -55px;
    left: 50%;
    transform: translateX(-50%);
    background-color: #fff;
    box-shadow: 0 0 8px rgba(0, 0, 0, 0.1);
  }

  .profile-content {
    padding-top: 70px;
  }

  .btn-subscribe {
    background: linear-gradient(to right, #ff51b6, #e264ff);
    color: white;
    border: none;
    padding: 6px 18px;
    border-radius: 6px;
    font-weight: 500;
  }

</style>


<div class="container">
  <div class="profile-card">
    <!-- Header background -->
    <div class="profile-header">
      <img src="<?= base_url('assets/img/avatars/' . $user['foto_profile']) ?>" class="profile-avatar" alt="Foto Profil">
    </div>

    <!-- Konten profil -->
    <div class="profile-content text-center px-3 pb-4">
      <p class="username text-muted mb-1">@<?= strtolower(str_replace(' ', '', $user['nama'])) ?></p>
      <h3 class="fw-bold mb-1"><?= $user['nama'] ?> 
        <?php if ($user['role'] == 'operator'): ?>
        <?php endif; ?>
      </h3>
      <h5 class="text-bold">2RService</h5>

      <p class="text-muted small">
        <?= $user['email'] ?><br>
        Bergabung pada <?= date('d M Y', strtotime($user['dibuat_pada'])) ?>
      </p>

      <div class="d-flex justify-content-center gap-2 mt-3">
        <a href="<?= base_url(
          ($this->session->userdata('role') === 'operator') 
            ? 'Riwayat_operator' 
            : 'Riwayat'
          ) ?>" class="btn btn-subscribe">Servis Saya</a>
        <a href="<?= base_url('profil/edit') ?>" class="btn btn-outline-dark">Edit Profil</a>
      </div>
    </div>
  </div>
</div>