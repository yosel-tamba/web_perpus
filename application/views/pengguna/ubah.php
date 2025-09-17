<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Content Row -->
    <div class="row">

        <!-- Content Column -->
        <div class="col-lg-12 mb-4">

            <div class="row">
                <!-- card -->
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header d-sm-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Ubah Data Pengguna</h6>
                        </div>
                        <?= form_open_multipart('administrator/pengguna/aksi_ubah') ?>
                        <div class="card-body">
                            <?php if ($this->session->flashdata('failed')) : ?>
                                <div class="alert alert-danger text-center" role="alert">
                                    <b><?php echo $this->session->flashdata('failed'); ?></b>
                                </div>
                            <?php endif; ?>
                            <?php
                            $no = 1;
                            foreach ($users as $row) {
                            ?>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class=" text-center ">
                                            <input type='hidden' name="foto_default" value="<?= $row->gambar ?>">
                                            <label for="foto">Foto Profil</label>
                                            <p><input accept="image/*" type='file' id="ubah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                                            <span><img class="rounded border border-primary" id="output" width="250px" src="<?= base_url('assets/images/foto_profil/') . $row->gambar ?>" /></span>
                                            <p><label for="ubah" class="btn btn-info mt-2" style="cursor: pointer;">Unggah Foto</label></p>
                                            <span>Tipe Gambar : <b>jpeg | jpg | png</b></span><br>
                                            <span>Ukuran : <b>3MB</b></span> <br>
                                            <span>Panjang Maksimal : <b>3000px</b></span> <br>
                                            <span>Lebar Maksimal : <b>3000px</b></span>
                                        </div>
                                    </div>
                                    <input type="hidden" name="id_user" value="<?= $row->id_user ?>">
                                    <div class="col-lg-8">
                                        <div class="mb-3">
                                            <label for="nis" class="form-label">NIS</label>
                                            <input type="text" class="form-control" id="nis" name="nis" value="<?= $row->nis ?>" placeholder="Masukkan NIS" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="nama" class="form-label">Nama Lengkap</label>
                                            <input type="text" class="form-control" id="nama_user" name="nama_user" value="<?= $row->nama_user ?>" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="email" class="form-label">Email</label>
                                            <input type="text" class="form-control" id="email" name="email" value="<?= $row->email ?>" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="username" class="form-label">Username</label>
                                            <input type="text" class="form-control" id="username" name="username" value="<?= $row->username ?>" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="password" class="form-label">Password</label>
                                            <input type="password" class="form-control" id="password" name="password" value="<?= $row->passconf ?>" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="passconf" class="form-label">Password Confirmation</label>
                                            <input type="password" class="form-control" id="passconf" name="passconf" value="<?= $row->passconf ?>" autocomplete="off">
                                        </div>
                                        <div class="mb-3">
                                            <label for="level" class="form-label">Level</label>
                                            <select class="custom-select" name="level" id="level">
                                                <option value="0" <?= $row->level == '0' ? 'selected' : null ?>>Administrator</option>
                                                <option value="1" <?= $row->level == '1' ? 'selected' : null ?>>Pengunjung</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-footer bg-light text-primary">
                            <a class="btn btn-secondary" href="<?= base_url('administrator/pengguna') ?>">Kembali</a>
                            <input type="submit" class="btn btn-primary " value="Simpan Data">
                        </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Content Column -->
    </div>
    <!-- End Content Row -->
</div>
<!-- End Container Fluid -->