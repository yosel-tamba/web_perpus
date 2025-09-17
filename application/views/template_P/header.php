<?php
$this->load->model('m_crud');
$where = array(
  'status' => 'dipinjamkan',
  'id_user' => $this->session->userdata('id')
);
$peminjaman_buku = $this->m_crud->edit_data($where, 'peminjaman')->result();

foreach ($peminjaman_buku as $pinjam) {
  if ($pinjam->tgl_kembali < date('Y-m-d H:i:s')) {
    $data = [
      'status' => 'dikembalikan'
    ];
    $where = [
      'id_peminjaman' => $pinjam->id_peminjaman
    ];

    $this->m_crud->update_data($where, $data, 'peminjaman');
  }
}
?>
<!DOCTYPE html>

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link href="<?= base_url('assets/fontawesome/css/all.min.css') ?>" rel="stylesheet" type="text/css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/4.5.2/css/bootstrap.css">
  <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css">
  <link href="<?= base_url('assets/bootstrap/datatables/Bootstrap-5-5.3.0/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css">

  <?php
  $about = $this->m_crud->get_data('id', 'about')->result();
  foreach ($about as $key) { ?>
    <link rel="icon" href="<?= base_url('assets/images/') . $key->logo ?>">
  <?php } ?>

  <title><?= $judul ?> | <?= $key->nama ?></title>

  <style>
    .nav-item>a {
      text-decoration: none !important;
    }

    .nav-item>a:hover {
      text-decoration: underline !important;
    }
  </style>

</head>

<body>
  <nav class="navbar navbar-expand-lg shadow shadow-sm" style="background-color:#0BBADF;">
    <div class="container mt-1">
      <button class="ms-3 navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup" aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div>
        <a class="navbar-brand fs-6 fw-bold text-white" href="<?= base_url() ?>">
          <?php
          $about = $this->m_crud->get_data('id', 'about')->result();
          foreach ($about as $key) { ?>
            <img src="<?= base_url('assets/images/') . $key->logo ?>" alt="" width="30">
            <?= $key->nama; ?>
          <?php } ?>
        </a>
      </div>
      <div class="collapse navbar-collapse justify-content-end ms-3" id="navbarNavAltMarkup">
        <div class="navbar-nav">
          <a class="nav-link text-white fw-bold me-2" href="<?= base_url('berita') ?>">Berita</a>
          <a class="nav-link text-white fw-bold me-2" href="<?= base_url('katalog') ?>">Katalog</a>
          <a class="nav-link text-white fw-bold me-2" href="<?= base_url('galeri') ?>">Galeri</a>
          <a class="nav-link text-white fw-bold me-2" href="#kontak">Kontak</a>
          <a class="nav-link text-white fw-bold me-2" href="#tentang">Tentang</a>
          <a class="nav-link text-white fw-bold me-2" href="<?= base_url('rak_buku'); ?>">Rak Buku</a>
          <?php if ($this->session->userdata('level') == 'Pengunjung') { ?>
            <div class="btn-group">
              <a class="dropdown-toggle text-decoration-none text-white" type="button" data-bs-toggle="dropdown" data-bs-display="static" aria-expanded="false">
                <img src="<?= base_url('assets/images/foto_profil/' . $this->session->userdata('gambar')) ?>" alt="Foto Profil" width="32" height="32" class="rounded-circle">
              </a>
              <ul class="dropdown-menu dropdown-menu-lg-end">
                <li><a href="<?= base_url('profil') ?>" class="dropdown-item fw-bold" type="button">Profil</a></li>
                <hr class="dropdown-divider">
                <li><a href="<?= base_url('logout') ?>" class="dropdown-item text-danger fw-bold" type="button">Logout</a></li>
              </ul>
            </div>
          <?php } else { ?>
            <a class="nav-link fw-bold me-2" href="<?= base_url('login') ?>" style="color: #FECA57;">Login</a>
          <?php } ?>
        </div>
      </div>
    </div>
  </nav>
  <div class="container">