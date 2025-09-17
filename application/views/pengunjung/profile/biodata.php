<!-- Profil -->
<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header">
        <ul class="nav nav-tabs card-header-tabs">
            <li class="nav-item">
                <a class="nav-link fw-bold active disabled" href="<?= base_url('profil'); ?>">Biodata</a>
            </li>
            <li class="nav-item">
                <a class="nav-link fw-bold" href="<?= base_url('profil/password'); ?>">Password</a>
            </li>
        </ul>
    </div>
    <?= form_open_multipart('profil/ubah_biodata') ?>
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
            <div class="col-lg-4">
                <div class=" text-center ">
                    <input type='hidden' name="foto_default" value="<?= $user->gambar ?>">
                    <label for="foto">Foto Profil</label>
                    <p><input accept="image/*" type='file' id="ubah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                    <span><img class="rounded border border-primary" id="output" width="250px" src="<?= base_url('assets/images/foto_profil/') . $user->gambar ?>" /></span>
                    <p><label for="ubah" class="btn btn-info mt-2 text-light" style="cursor: pointer;">Unggah Foto</label></p>
                    <span>Tipe Gambar : <b>jpeg | jpg | png</b></span><br>
                    <span>Ukuran : <b>3MB</b></span> <br>
                    <span>Panjang Maksimal : <b>3000px</b></span> <br>
                    <span>Lebar Maksimal : <b>3000px</b></span>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama_user" name="nama_user" value="<?= $user->nama_user ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="<?= $user->username ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="text" class="form-control" id="email" name="email" value="<?= $user->email ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="tlp" class="form-label">Telepon</label>
                    <input type="number" class="form-control" id="tlp" name="tlp" value="<?= $bio->tlp ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="tgl_lahir" class="form-label">Tanggal Lahir</label>
                    <input type="date" class="form-control" id="tgl_lahir" name="tgl_lahir" value="<?= $bio->tgl_lahir ?>" autocomplete="off">
                </div>
                <div class="mb-3">
                    <label for="kelamin" class="form-label">Jenis Kelamin</label>
                    <select class="custom-select" name="kelamin" id="kelamin">
                        <option value="0" selected disabled>-- Pilih Jenis Kelamin --</option>
                        <option value="l" <?= $bio->kelamin == 'l' ? 'selected' : null ?>>Laki-Laki</option>
                        <option value="p" <?= $bio->kelamin == 'p' ? 'selected' : null ?>>Perempuan</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="alamat" class="form-label">Alamat</label>
                    <textarea name="alamat" id="alamat" rows="5" class="form-control"><?= $bio->alamat ?></textarea>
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
<!-- End Profil -->