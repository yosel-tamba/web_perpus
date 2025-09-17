<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Content Row -->
    <div class="row">

        <!-- Content Column -->
        <div class="col-lg-12 mb-4">

            <!-- profil -->
            <div class="row">

                <!-- card -->
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header d-sm-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Data Profil Perpustakaan</h6>
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-warning btn-sm" href="#" data-toggle="modal" data-target="#EditDataModalProfil" title="Ubah"><i class="fas fa-pen"></i> Ubah Data</a>
                            </div>
                        </div>
                        <?= form_open_multipart('administrator/tentang/ubah_profil') ?>
                        <div class="card-body">
                            <?php if (empty($about)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Profil Perpustakaan.</b>
                                </div>
                            <?php } else { ?>
                                <?php if ($this->session->flashdata('success_profil')) : ?>
                                    <div class="alert alert-info text-center" role="alert">
                                        <b><?php echo $this->session->flashdata('success_profil'); ?></b>
                                    </div>
                                <?php endif; ?>
                                <?php if ($this->session->flashdata('failed_profil')) : ?>
                                    <div class="alert alert-danger text-center" role="alert">
                                        <b><?php echo $this->session->flashdata('failed_profil'); ?></b>
                                    </div>
                                <?php endif; ?>
                                <?php
                                $no = 1;
                                foreach ($about as $row) {
                                ?>
                                    <div class="row">
                                        <div class="col-lg-4 mb-3">
                                            <div class="text-center">
                                                <p for="foto" class="font-weight-bold">Foto</p>
                                                <span><img class="rounded border border-primary" width="200px" src="<?= base_url('assets/images/' . $row->logo) ?>" /></span>
                                            </div>
                                        </div>
                                        <input type="hidden" name="id" value="<?= $row->id ?>">
                                        <div class="col-lg-8">
                                            <div class="mb-3">
                                                <label for="nama" class="form-label font-weight-bold">Nama Perpustakaan</label>
                                                <p><?= $row->nama ?></p>
                                            </div>
                                            <div class="mb-3">
                                                <label for="deskripsi" class="form-label font-weight-bold">Deskripsi</label>
                                                <p><?= $row->deskripsi ?></p>
                                            </div>
                                        </div>
                                    </div>
                                <?php } ?>
                            <?php } ?>
                        </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>

            <div class="row">

                <!-- alamat -->
                <div class="col-lg-6">
                    <div class="card shadow mb-4">
                        <div class="card-header d-sm-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Data Alamat Perpustakaan</h6>
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-warning btn-sm" href="#" data-toggle="modal" data-target="#EditDataModalAlamat" title="Ubah"><i class="fas fa-pen"></i> Ubah Data</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if ($this->session->flashdata('success_alamat')) : ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b><?php echo $this->session->flashdata('success_alamat'); ?></b>
                                </div>
                            <?php endif; ?>
                            <?php if ($this->session->flashdata('failed_alamat')) : ?>
                                <div class="alert alert-danger text-center" role="alert">
                                    <b><?php echo $this->session->flashdata('failed_alamat'); ?></b>
                                </div>
                            <?php endif; ?>
                            <?php
                            $no = 1;
                            foreach ($alamat as $row) {
                            ?>
                                <div class="row">
                                    <input type="hidden" name="id" value="<?= $row->id ?>">
                                    <div class="col-lg-12">
                                        <div class="mb-3">
                                            <label for="alamat" class="form-label font-weight-bold">Alamat Perpustakaan</label>
                                            <p><?= $row->alamat ?></p>
                                        </div>
                                        <div class="mb-3">
                                            <label for="link" class="form-label font-weight-bold">Link Maps</label>
                                            <p><?= $row->link ?></p>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- kontak -->
                <div class="col-lg-6">
                    <div class="card shadow mb-4">
                        <div class="card-header d-sm-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Data Kontak Perpustakaan</h6>
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#InfoModal" title="Informasi Update Data Kontak">Info <i class="fas fa-question"></i></a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($kontak)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Kontak Perpustakaan.</b>
                                </div>
                            <?php } else { ?>
                                <?php if ($this->session->flashdata('success_kontak')) : ?>
                                    <div class="alert alert-info text-center" role="alert">
                                        <b><?php echo $this->session->flashdata('success_kontak'); ?></b>
                                    </div>
                                <?php endif; ?>
                                <?php if ($this->session->flashdata('failed_kontak')) : ?>
                                    <div class="alert alert-danger text-center" role="alert">
                                        <b><?php echo $this->session->flashdata('failed_kontak'); ?></b>
                                    </div>
                                <?php endif; ?>
                                <div class="table-responsive">
                                    <table class="display nowrap table table-bordered table-stripped" width="100%" cellspacing="0">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col">Nama</th>
                                                <th scope="col">Kontak</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($kontak as $row) {
                                            ?>
                                                <tr>
                                                    <td class="align-middle"><?= $row->nama; ?></td>
                                                    <td class="align-middle"><?= $row->link; ?></td>
                                                    <td class="text-center align-middle">
                                                        <a href="#" data-toggle="modal" data-target="#EditDataModalKontak<?= $row->id ?>" class="btn btn-warning btn-sm" title="Ubah"><i class="fas fa-pen"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-footer d-flex justify-content-between">
                            <span class="mt-1">Jam Pelayanan : <strong><?= date("H:i", strtotime($jam->buka)) ?> - <?= date("H:i", strtotime($jam->tutup)) ?></strong></span>
                            <a href="#" data-toggle="modal" data-target="#EditJamPelayanan<?= $jam->id ?>" class="btn btn-warning btn-sm" title="Ubah"><i class="fas fa-pen"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Content Column -->
    </div>
    <!-- End Content Row -->
</div>
<!-- End Container Fluid -->

<!-- Edit Data Modal Profil-->

<?php
$no = 1;
foreach ($about as $row) {
?>
    <div class="modal fade" id="EditDataModalProfil" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Ubah Data Profil</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?= form_open_multipart('administrator/tentang/ubah_profil') ?>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="text-center">
                                <input type='hidden' name="foto_default" value="<?= $row->logo ?>">
                                <label for="foto">Foto</label>
                                <p><input accept="image/*" type='file' id="tambah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                                <span><img class="rounded border border-primary" id="output" width="200px" src="<?= base_url('assets/images/' . $row->logo) ?>" /></span>
                                <p><label for="tambah" class="btn btn-info mt-2" style="cursor: pointer;">Unggah Foto</label></p>
                            </div>
                        </div>
                        <input type="hidden" name="id" value="<?= $row->id ?>">
                        <div class="col-lg-8">
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Perpustakaan</label>
                                <input type="text" class="form-control" id="nama" name="nama" value="<?= $row->nama ?>" autocomplete="off">
                            </div>
                            <div class="mb-3">
                                <label for="deskripsi" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="deskripsi" name="deskripsi" placeholder="Masukkan Deskripsi" autocomplete="off" rows="10"><?= $row->deskripsi ?></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light text-primary">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        Cancel
                    </button>
                    <input type="submit" class="btn btn-primary " value="Simpan Data">
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir Edit data modal profil -->

<!-- Edit Data Modal Alamat-->
<?php
$no = 1;
foreach ($alamat as $row) {
?>
    <div class="modal fade" id="EditDataModalAlamat" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Ubah Data Alamat</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?= form_open_multipart('administrator/tentang/ubah_alamat') ?>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row->id ?>">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="alamat" class="form-label">Alamat Perpustakaan</label>

                            <textarea class="form-control" id="alamat" name="alamat" autocomplete="off" rows="3"><?= $row->alamat ?></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="link" class="form-label">Link Maps</label>
                            <textarea class="form-control" id="link" name="link" autocomplete="off" rows="8"><?= $row->link ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light text-primary">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        Cancel
                    </button>
                    <input type="submit" class="btn btn-primary " value="Simpan Data">
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir Edit data modal alamat -->

<!-- info Data Modal Kontak -->
<div class="modal fade" id="InfoModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Petunjuk Pengisian</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Youtube -->
                <div class="mb-3">
                    <div class="card shadow shadow-sm mb-4">
                        <a href="#Youtube" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="Youtube">
                            <h6 class="m-0 font-weight-bold text-primary">Youtube</h6>
                        </a>
                        <div class="collapse" id="Youtube">
                            <div class="card-body">
                                Masukan <strong>Link Channel Youtube </strong> yang Anda inginkan ke dalam input <strong>Youtube</strong>, lalu tekan tombol <strong>Simpan Data</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Instagram -->
                <div class="mb-3">
                    <div class="card shadow shadow-sm mb-4">
                        <a href="#Instagram" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="Instagram">
                            <h6 class="m-0 font-weight-bold text-primary">Instagram</h6>
                        </a>
                        <div class="collapse" id="Instagram">
                            <div class="card-body">
                                Masukan <strong>Link Profil Instagram</strong> yang Anda inginkan ke dalam input <strong>Instagram</strong>, lalu tekan tombol <strong>Simpan Data</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Whatsapp -->
                <div class="mb-3">
                    <div class="card shadow shadow-sm mb-4">
                        <a href="#Whatsapp" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="Whatsapp">
                            <h6 class="m-0 font-weight-bold text-primary">Whatsapp</h6>
                        </a>
                        <div class="collapse" id="Whatsapp">
                            <div class="card-body">
                                <ol>
                                    <li>
                                        Salin link berikut <strong>https://api.whatsapp.com/send?phone=XXXXX</strong>
                                    </li>
                                    <li>
                                        Lalu tempel link yang telah disalin tadi ke input <strong>Whatsapp</strong>
                                    </li>
                                    <li>
                                        Ganti teks <strong>XXXXX</strong> dengan nomor Anda
                                    </li>
                                    <li>
                                        Setelah itu, tekan tombol <strong>Simpan Data</strong>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Email -->
                <div class="mb-3">
                    <div class="card shadow shadow-sm mb-4">
                        <a href="#Email" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="Email">
                            <h6 class="m-0 font-weight-bold text-primary">Email</h6>
                        </a>
                        <div class="collapse" id="Email">
                            <div class="card-body">
                                Masukan Email Anda sesuai format email yang benar. Contohnya yaitu
                                <strong>perpustakaan@gmail.com</strong>, atau <strong>perpustakaan@smk.belajar.id</strong>, atau anda bisa melihat contoh email <a href="https://www.maxmanroe.com/contoh-alamat-email.html">di sini</a>. Setelah itu tekan tombol <strong>Simpan Data</strong>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Telepon -->
                <div class="mb-3">
                    <div class="card shadow shadow-sm mb-4">
                        <a href="#Telepon" class="d-block card-header py-3 collapsed" data-toggle="collapse" role="button" aria-expanded="true" aria-controls="Telepon">
                            <h6 class="m-0 font-weight-bold text-primary">Telepon</h6>
                        </a>
                        <div class="collapse" id="Telepon">
                            <div class="card-body">
                                Masukan <strong>Nomor Telepon</strong> Anda yang valid. Lalu tekan tombol <strong>Simpan Data</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- akhir info data modal kontak -->

<!-- Edit Data Modal Kontak-->
<?php
$no = 1;
foreach ($kontak as $row) {
?>
    <div class="modal fade" id="EditDataModalKontak<?= $row->id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <?= form_open_multipart('administrator/tentang/ubah_kontak') ?>
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Ubah Data <?= $row->nama ?></h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row->id ?>">
                    <div class="col-lg-12">
                        <div class="mb-3">
                            <label for="link" class="form-label"></label>
                            <textarea class="form-control" id="link" name="link" autocomplete="off" rows="5"><?= $row->link ?></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light text-primary">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        Cancel
                    </button>
                    <input type="submit" class="btn btn-primary " value="Simpan Data">
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir Edit data modal kontak -->

<!-- Edit Data Modal Kontak-->
<div class="modal fade" id="EditJamPelayanan<?= $jam->id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <?= form_open_multipart('administrator/tentang/ubah_jam') ?>
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Ubah Data Jam Pelayan</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id" value="<?= $jam->id ?>">
                <div class="row">
                    <div class="col">
                        <label for="buka" class="form-label">Dari</label>
                        <input type="time" step="any" class="form-control" name="buka" value="<?= $jam->buka ?>">
                    </div>
                    <div class="col">
                        <label for="tutup" class="form-label">Sampai</label>
                        <input type="time" step="any" class="form-control" name="tutup" value="<?= $jam->tutup ?>">
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light text-primary">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">
                    Cancel
                </button>
                <input type="submit" class="btn btn-primary " value="Simpan Data">
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<!-- akhir Edit data modal kontak -->