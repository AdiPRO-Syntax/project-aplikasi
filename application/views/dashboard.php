<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard - Penerimaan Karyawan</title>

  <!-- AdminLTE & Bootstrap -->
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/plugins/fontawesome-free/css/all.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/adminlte/css/adminlte.min.css') ?>">
</head>
<body class="hold-transition sidebar-mini layout-fixed">
<div class="wrapper">

  <!-- NAVBAR -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <!-- TOMBOL MENU TAMPIL HANYA DI MOBILE -->
      <li class="nav-item d-block d-md-none">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button">
          <i class="fas fa-bars"></i>
        </a>
      </li>
      <li class="nav-item d-none d-sm-inline-block">
        <a href="<?= site_url('dashboard') ?>" class="nav-link">Dashboard</a>
      </li>
    </ul>

    <!-- Logout -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a href="<?= site_url('auth/logout') ?>" class="nav-link text-danger">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
    </ul>
  </nav>

  <!-- SIDEBAR -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link text-center">
      <span class="brand-text font-weight-light">Penerimaan Karyawan</span>
    </a>

    <div class="sidebar">
      <!-- FOTO USER -->
      <div class="user-panel mt-3 pb-3 d-flex">
        <div class="image">
          <img src="<?= base_url('uploads/foto/' . $this->session->userdata('foto')) ?>" class="img-circle elevation-2" alt="User Image" width="40">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= $this->session->userdata('nama') ?></a>
        </div>
      </div>

      <!-- MENU -->
      <nav>
        <ul class="nav nav-pills nav-sidebar flex-column">
          <li class="nav-item">
            <a href="<?= site_url('dashboard') ?>" class="nav-link active">
              <i class="nav-icon fas fa-home"></i><p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= site_url('pelamar') ?>" class="nav-link">
              <i class="nav-icon fas fa-users"></i><p>Data Pelamar</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('index.php/lowongan') ?>" class="nav-link">
              <i class="nav-icon fas fa-briefcase"></i>
              <p>Lowongan Pekerjaan</p>
           </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  <!-- KONTEN -->
  <div class="content-wrapper">
    <section class="content pt-4">
      <div class="container-fluid">
        <div class="card text-center">
          <div class="card-body">
            <img src="<?= base_url('uploads/foto/' . $this->session->userdata('foto')) ?>" class="img-circle mb-3" width="100">
            <h3 class="font-weight-bold"><?= $this->session->userdata('nama') ?></h3>
            <p>Selamat datang di sistem penerimaan karyawan</p>
          </div>
        </div>
      </div>
    </section>
  </div>

</div>

<!-- SCRIPT -->
<script src="<?= base_url('assets/adminlte/plugins/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/plugins/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/adminlte/js/adminlte.min.js') ?>"></script>
</body>
</html>
