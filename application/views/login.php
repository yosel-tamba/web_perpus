<?php date_default_timezone_set('Asia/Jakarta'); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

  <title>Form Login | PUSTAKA 7</title>
  <link href="<?= base_url('assets/fontawesome/css/all.min.css') ?>" rel="stylesheet" type="text/css">
  <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css">

  <?php
  $about = $this->m_crud->get_data('id', 'about')->result();
  $logo = $about[0]->logo ?? ''; // Use default if $about is empty
  $nama = $about[0]->nama ?? 'Website Perpustakan'; // Use default name
  ?>
  <link rel="icon" href="<?= base_url('assets/images/') . $logo ?>">

  <style>
    .bg-gradient {
      background: linear-gradient(to right, #6a11cb, #2575fc);
    }

    .form-control {
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    }

    .form-control:focus {
      border-color: #2575fc;
      box-shadow: 0 4px 15px rgba(37, 117, 252, 0.3);
    }

    .btn-primary {
      border-radius: 10px;
      padding: 12px 25px;
    }
  </style>
</head>

<body class="bg-gradient">
  <div class="d-flex justify-content-center align-items-center vh-100 container">
    <main class="form-signin bg-white shadow-lg rounded p-4 w-100" style="max-width: 400px;">
      <?php if ($this->session->flashdata('success')) : ?>
        <div class="alert alert-info text-center" role="alert">
          <b><?php echo $this->session->flashdata('success'); ?></b>
        </div>
      <?php endif; ?>
      <?php if ($this->session->flashdata('failed')) : ?>
        <div class="alert alert-danger text-center" role="alert">
          <b><?php echo $this->session->flashdata('failed'); ?></b>
        </div>
      <?php endif; ?>
      <form method="post" action="<?= $this->uri->segment(2) == "admin" ? base_url('login/auth_admin') : base_url('login/auth_pengunjung') ?>">
        <div class="text-center mb-4">
          <img class="mb-3" src="<?= base_url('assets/images/' . $logo) ?>" alt="" width="72">
          <h1 class="h3 mb-2 text-primary"><?= $nama ?></h1>
          <h2 class="h5 mb-4 text-muted">Masuk <?= $this->uri->segment(2) == "admin" ? 'Admin' : 'Pengunjung' ?></h2>
        </div>
        <div class="form-floating mb-3">
          <input type="text" class="form-control" id="floatingUsername" name="username" placeholder="Username">
          <label for="floatingUsername">Username</label>
        </div>
        <div class="form-floating mb-4">
          <input type="password" class="form-control" id="floatingPassword" name="password" placeholder="Password">
          <label for="floatingPassword">Password</label>
        </div>
        <button class="btn btn-primary w-100" type="submit">Masuk</button>
      </form>
    </main>
  </div>

  <script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>

</html>