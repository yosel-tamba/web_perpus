<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">

  <title><?= $judul ?> |
    <?php $about = $this->m_crud->get_data('id', 'about')->result();
    foreach ($about as $key) {
      echo $key->nama;
    } ?></title>

  <!-- Custom fonts for this template-->
  <link href="<?= base_url('assets/sbadmin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet" type="text/css">
  <link href="<?= base_url('assets/sbadmin/vendor/datatables/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/sbadmin/css/sb-admin-2.min.css') ?>" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i" rel="stylesheet">
  <link href="<?= base_url('assets/bootstrap-select/dist/css/bootstrap-select.min.css') ?>" rel="stylesheet">

  <?php
  $about = $this->m_crud->get_data('id', 'about')->result();
  foreach ($about as $key) { ?>
    <link rel="icon" href="<?= base_url('assets/images/') . $key->logo ?>">
  <?php } ?>

  <!-- Custom styles for this template-->
  <style>
    ::-webkit-scrollbar {
      width: 10px;
    }

    ::-webkit-scrollbar-track {
      border-radius: 5px;
      background-color: #e6e6e6;
    }

    ::-webkit-scrollbar-thumb {
      border-radius: 5px;
      background-color: #789afa;
    }

    ::-webkit-scrollbar-thumb:hover {
      background-color: #4e73df;
    }

    p img {
      max-width: 100% !important;
      height: 100% !important;
    }
  </style>

</head>

<body id="page-top">

  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="#">
        <?php if ($this->session->userdata('level') == 'Administrator') { ?>
          <i class="fas fa-fw fa-user-cog"></i>
          <div class="sidebar-brand-text mx-1"> Administrator</div>
        <?php } else if ($this->session->userdata('level') == 'Wali Kelas') { ?>
          <i class="fas fa-fw fa-user"></i>
          <div class="sidebar-brand-text mx-1"> Wali Kelas</div>
        <?php } ?>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-2" />
      <!-- Heading -->
      <div class="sidebar-heading text-center text-uppercase">menu utama</div>
      <!-- Divider -->
      <hr class="sidebar-divider my-2" />

      <li class="nav-item <?= $judul == 'Dashboard' ? 'active' : null ?>">
        <a class="nav-link" href="<?= base_url('administrator/dashboard') ?>">
          <i class="fas fa-th-large"></i>
          <span>Dashboard</span></a>
      </li>

      <li class="nav-item <?= $judul == 'Data Pengguna' ? 'active' : null ?>">
        <a class="nav-link" href="<?= base_url('administrator/pengguna') ?>">
          <i class="fa fa-users" aria-hidden="true"></i>
          <span>Pengguna</span></a>
      </li>

      <li class="nav-item <?= $judul == 'Data Kategori' || $judul == 'Data Buku' || $judul == 'Data Tanggapan Buku' || $judul == 'Data Peminjaman Buku' ? 'active' : null ?>">
        <a class="nav-link <?= $judul == 'Data Kategori' || $judul == 'Data Buku' || $judul == 'Data Tanggapan' || $judul == 'Data Peminjaman Buku' ? null : 'collapsed' ?>" href="#" data-toggle="collapse" data-target="#collapseKatalog" aria-expanded="true" aria-controls="collapseKatalog">
          <i class="fa fa-book" aria-hidden="true"></i>
          <span>Katalog</span>
        </a>
        <div id="collapseKatalog" class="collapse <?= $judul == 'Data Kategori' || $judul == 'Data Buku' || $judul == 'Data Tanggapan Buku' || $judul == 'Data Peminjaman Buku' ? 'show' : null ?>" aria-labelledby="headingKatalog" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Data Katalog</h6>
            <a class="collapse-item <?= $judul == 'Data Kategori' ? 'active' : null ?>" href="<?= base_url('administrator/kategori') ?>">Kategori</a>
            <a class="collapse-item <?= $judul == 'Data Buku' ? 'active' : null ?>" href="<?= base_url('administrator/buku') ?>">Buku</a>
            <a class="collapse-item <?= $judul == 'Data Peminjaman Buku' ? 'active' : null ?>" href="<?= base_url('administrator/peminjaman') ?>">Peminjaman</a>
            <a class="collapse-item <?= $judul == 'Data Tanggapan Buku' ? 'active' : null ?>" href="<?= base_url('administrator/tanggapan') ?>">Tanggapan</a>
          </div>
        </div>
      </li>

      <li class="nav-item <?= $judul == 'Data Berita' ? 'active' : null ?>">
        <a class="nav-link" href="<?= base_url('administrator/berita') ?>">
          <i class="fas fa-newspaper"></i>
          <span>Berita</span></a>
      </li>

      <li class="nav-item <?= $judul == 'Data Galeri' ? 'active' : null ?>">
        <a class="nav-link" href="<?= base_url('administrator/galeri') ?>">
          <i class="fas fa-images"></i>
          <span>Galeri</span></a>
      </li>

      <li class="nav-item <?= $judul == 'Tentang Perpustakaan' || $judul == 'Informasi Penting' ? 'active' : null ?>">
        <a class="nav-link <?= $judul == 'Tentang Perpustakaan' || $judul == 'Informasi Penting' ? null : 'collapsed' ?>" href="#" data-toggle="collapse" data-target="#collapsePerpustakaan" aria-expanded="true" aria-controls="collapsePerpustakaan">
          <i class="fas fa-info-circle"></i>
          <span>Perpustakaan</span>
        </a>
        <div id="collapsePerpustakaan" class="collapse <?= $judul == 'Tentang Perpustakaan' || $judul == 'Informasi Penting' ? 'show' : null ?>" aria-labelledby="headingPerpustakaan" data-parent="#accordionSidebar">
          <div class="bg-white py-2 collapse-inner rounded">
            <h6 class="collapse-header">Data Perpustakaan</h6>
            <a class="collapse-item <?= $judul == 'Informasi Penting' ? 'active' : null ?>" href="<?= base_url('administrator/informasi') ?>">Informasi Penting</a>
            <a class="collapse-item <?= $judul == 'Tentang Perpustakaan' ? 'active' : null ?>" href="<?= base_url('administrator/tentang') ?>">Tentang</a>
          </div>
        </div>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block" />

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>
    </ul>
    <!-- End of Sidebar -->