<!-- Sidebar -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
  <div class="app-brand demo">
    <a href="<?= base_url('dashboard') ?>" class="app-brand-link">
      <span class="app-brand-logo demo">
        <img src="<?= base_url('assets/img/branding/logo.png') ?>" alt="logo" width="30">
      </span>
      <span class="app-brand-text demo menu-text fw-bold">2R Service</span>
    </a>
    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto d-block d-xl-none">
      <i class="ti ti-x ti-sm align-middle"></i>
    </a>
  </div>

  <div class="menu-inner-shadow"></div>

  <ul class="menu-inner py-1">
    <!-- Dashboard -->
    <li class="menu-item <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
      <a href="<?= base_url('dashboard') ?>" class="menu-link">
        <i class="menu-icon tf-icons ti ti-smart-home"></i>
        <div data-i18n="Dashboard">Dashboard</div>
      </a>
    </li>

    <li class="menu-item <?= ($this->uri->segment(1) == 'antrian') ? 'active' : '' ?>">
      <a href="<?= base_url('antrian') ?>" class="menu-link">
    <i class="menu-icon tf-icons ti ti-list-check"></i>
    <div data-i18n="Antrian">Antrian</div>
  </a>
</li>

<li class="menu-item <?= $this->uri->segment(1) == 'produk' ? 'active' : '' ?>">
  <a href="<?= base_url('produk') ?>" class="menu-link">
    <i class="menu-icon tf-icons ti ti-package"></i>
    <div data-i18n="Produk">Produk</div>
  </a>
</li>

<?php if ($this->session->userdata('role') == 'user'): ?>
  <li class="menu-item <?= $this->uri->segment(1) == 'Riwayat' ? 'active' : '' ?>">
    <a href="<?= base_url('Riwayat') ?>" class="menu-link">
      <i class="menu-icon tf-icons ti ti-history"></i>
      <div data-i18n="Riwayat Servis">Riwayat Servis</div>
    </a>
  </li>
<?php endif; ?>


<?php if ($this->session->userdata('role') == 'operator'): ?>
  <li class="menu-item <?= $this->uri->segment(1) == 'Riwayat_operator' ? 'active' : '' ?>">
    <a href="<?= base_url('Riwayat_operator') ?>" class="menu-link">
      <i class="menu-icon tf-icons ti ti-clipboard-list"></i>
      <div data-i18n="Laporan Servis">Laporan Servis</div>
    </a>
  </li>
<?php endif; ?>


<?php if ($this->session->userdata('role') == 'operator'): ?>
  <li class="menu-item <?= $this->uri->segment(1) == 'Promo' ? 'active' : '' ?>">
    <a href="<?= base_url('Promo/Edit') ?>" class="menu-link">
      <i class="menu-icon tf-icons ti ti-discount"></i>
      <div data-i18n="Edit Promo">Edit Promo</div>
    </a>
  </li>
<?php endif; ?>


    <!-- Tambahkan menu lain di sini -->

  </ul>
</aside>
