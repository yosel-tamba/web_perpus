<!-- Password -->
<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link fw-bold" href="<?= base_url('profil'); ?>">Biodata</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold active disabled" href="<?= base_url('profil/password'); ?>">Password</a>
            </li>
        </ul>
    </div>
    <?= form_open_multipart('profil/ubah_password') ?>
    <div class="card-body">
        <?php if ($this->session->flashdata('failed')) : ?>
            <div class="alert alert-danger text-center" role="alert">
                <b><?= $this->session->flashdata('failed'); ?></b>
            </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('success')) : ?>
            <div class="alert alert-success text-center" role="alert">
                <b><?= $this->session->flashdata('success'); ?></b>
            </div>
        <?php endif; ?>
        <div class="row">
            <div class="col-lg-6">
                <div class="mb-3">
                    <label for="password" class="form-label">Password Lama</label>
                    <input type="password" class="form-control" id="password" name="password" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="passconf" class="form-label">Ulangi Password Lama</label>
                    <input type="password" class="form-control" id="passconf" name="passconf" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="new_password" class="form-label">Password Baru</label>
                    <input type="password" class="form-control" id="new_password" name="new_password" autocomplete="off">
                </div>
            </div>
        </div>
    </div>
    <div class="card-footer bg-light text-primary">
        <a class="btn btn-secondary" href="<?= base_url() ?>"><i class="fa fa-house"></i> Kembali</a>
        <input type="submit" class="btn btn-primary " value="Simpan Data">
    </div>
    <?= form_close() ?>
</div>
<!-- End Password -->