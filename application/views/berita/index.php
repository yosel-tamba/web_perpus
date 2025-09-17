<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Content Row -->
    <div class="row">

        <!-- Content Column -->
        <div class="col-lg-12 mb-4">

            <div class="row">

                <!-- card artikel-->
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header d-sm-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Data Berita</h6>
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#AddDataModal" title="Tambah"><i class="fas fa-plus"></i> Tambah Data</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($news)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Berita!</b>
                                </div>
                            <?php } else { ?>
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
                                <div class="table-responsive">
                                    <table class="dataTable nowrap table table-bordered table-stripped" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col">No</th>
                                                <th scope="col">Gambar</th>
                                                <th scope="col">Judul</th>
                                                <th scope="col">Isi Berita</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($news as $row) {
                                            ?>
                                                <tr>
                                                    <td class="align-middle"><?= $no++; ?></td>
                                                    <td class="align-middle"><img src="<?= base_url('assets/images/foto_berita/') . $row->gambar ?>" width="150px" class="rounded border border-primary"></td>
                                                    <td class="align-middle"><?= $row->judul; ?></td>
                                                    <td class="align-middle">
                                                        <?php
                                                        $text = $row->isi;

                                                        $words = explode(" ", $text);
                                                        $limit = 10;
                                                        $limitedWords = array_slice($words, 0, $limit);
                                                        $limitedText = implode(" ", $limitedWords);

                                                        echo $limitedText . '...';
                                                        ?>

                                                    </td>
                                                    <td class="align-middle"><?= date("d M Y H:i:s", strtotime($row->tanggal)); ?></td>
                                                    <td class="text-center align-middle">
                                                        <a href="<?= base_url('administrator/berita/ubah/' . $row->id) ?>" class="btn btn-warning btn-sm" title="Ubah"><i class="fas fa-pen"></i></a>
                                                        <a href="#" data-toggle="modal" data-target="#DeleteDataModal<?= $row->id ?>" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col">No</th>
                                                <th scope="col">Gambar</th>
                                                <th scope="col">Judul</th>
                                                <th scope="col">Isi Berita</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>

                <!-- card yt -->
                <div class="col-lg-12">
                    <div class="card shadow mb-4">
                        <div class="card-header d-sm-flex align-items-center justify-content-between">
                            <h6 class="m-0 font-weight-bold text-primary">Data Youtube</h6>
                            <?php if ($this->m_crud->get_data('id', 'youtube')->num_rows() < 3) { ?>
                                <div class="d-flex justify-content-end">
                                    <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#AddDataModalYT" title="Tambah"><i class="fas fa-plus"></i> Tambah Data</a>
                                </div>
                            <?php } else { ?>
                                <span class="font-italic">Video Maksimal 3</span>
                            <?php } ?>
                        </div>
                        <div class="card-body">
                            <?php if (empty($youtube)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Youtube!</b>
                                </div>
                            <?php } else { ?>
                                <?php if ($this->session->flashdata('success_yt')) : ?>
                                    <div class="alert alert-info text-center" role="alert">
                                        <b><?php echo $this->session->flashdata('success_yt'); ?></b>
                                    </div>
                                <?php endif; ?>
                                <?php if ($this->session->flashdata('failed_yt')) : ?>
                                    <div class="alert alert-danger text-center" role="alert">
                                        <b><?php echo $this->session->flashdata('failed_yt'); ?></b>
                                    </div>
                                <?php endif; ?>
                                <div class="table-responsive">
                                    <table class="display nowrap table table-bordered table-stripped" width="100%" cellspacing="0">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col" class="text-center">No</th>
                                                <th scope="col">Video</th>
                                                <th scope="col" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($youtube as $row) {
                                            ?>
                                                <tr>
                                                    <td class="align-middle text-center"><?= $no++; ?></td>
                                                    <td class="align-middle">
                                                        <iframe class="rounded" width="335" height="188" src="https://www.youtube.com/embed/<?= $row->link ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <a href="#" data-toggle="modal" data-target="#EditDataModalYT<?= $row->id ?>" class="btn btn-warning btn-sm" title="Ubah"><i class="fas fa-pen"></i></a>
                                                        <a href="#" data-toggle="modal" data-target="#DeleteDataModalYT<?= $row->id ?>" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col" class="text-center">No</th>
                                                <th scope="col">Video</th>
                                                <th scope="col" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                    </table>
                                </div>
                            <?php } ?>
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

<!-- Add Data Modal Artikel-->
<div class="modal fade" id="AddDataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Tambah Data Berita</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?= form_open_multipart('administrator/berita/aksi_tambah') ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-4">
                        <div class="text-center">
                            <input type='hidden' name="foto_default" value="berita.png">
                            <label for="foto">Foto Berita</label>
                            <p><input accept="image/*" type='file' id="tambah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                            <span><img class="rounded border border-primary" id="output" width="200px" height="200px" src="<?= base_url('assets/images/foto_berita/berita.png') ?>" /></span>
                            <p><label for="tambah" class="btn btn-info mt-2" style="cursor: pointer;">Unggah Foto</label></p>
                            <span>Tipe Gambar : <b>jpeg | jpg | png</b></span><br>
                            <span>Ukuran : <b>3MB</b></span> <br>
                            <span>Panjang Maksimal : <b>3000px</b></span> <br>
                            <span>Lebar Maksimal : <b>3000px</b></span>
                        </div>
                        <div class="mb-3">
                            <label for="judul" class="form-label">Judul</label>
                            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul Berita" autocomplete="off">
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="mb-3">
                            <label for="email" class="form-label">Isi Berita</label>
                            <textarea name="isi" id="wysiwyg" placeholder="Masukkan Isi Berita"></textarea>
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
<!-- akhir add data modal artikel -->

<!-- Delete data Modal-->
<?php
foreach ($news as $row) {
?>
    <div class="modal fade" id="DeleteDataModal<?= $row->id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Yakin ingin menghapus ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg">
                            <div class=" text-center">
                                <label for="foto" class="form-label">Foto Berita</label>
                                <img class="rounded border border-primary" id="output" width="150px" src="<?= base_url('assets/images/foto_berita/') . $row->gambar ?>" />
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="mb-3 text-center">
                                <label class="form-label mb-0">Judul</label>
                                <p class="font-weight-bold"><?= $row->judul ?></p>
                            </div>
                        </div>
                    </div>
                    <hr>
                    <div class="mt-3">
                        <h6 class="text-danger text-center font-italic"> Tekan tombol <strong>Delete</strong> untuk menghapus data</h6>
                    </div>
                </div>
                <div class="modal-footer bg-light text-primary">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        Cancel
                    </button>
                    <a href="<?= base_url() . 'administrator/berita/hapus/' . $row->id; ?>" class="btn btn-danger" title="Hapus">Delete</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir delete data modal -->


<!-- Add Data Modal youtube-->
<div class="modal fade" id="AddDataModalYT" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Tambah Data Youtube</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?= form_open_multipart('administrator/berita/tambah_yt') ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="link" class="form-label"><b class="text-danger">*</b>Cara memasukkan link Youtube dengan benar:
                        <ol>
                            <li>Masuk ke video Youtube yang ingin anda tampilkan di website anda</li>
                            <li>Klik tombol <b>Bagikan</b></li>
                            <li>Salin link video youtube yang muncul</li>
                            <li>Masukkan ke input berikut <br>
                                <input type="text" class="form-control" id="link" name="link" placeholder="Contoh: https://youtu.be/Y9i3OIMitRQ" autocomplete="off">
                            </li>
                            <li>Lalu tekan tombol <b>Simpan Data</b></li>
                        </ol>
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
<!-- akhir add data modal youtube -->

<!-- Edit Data Modal Youtube -->
<?php
$no = 1;
foreach ($youtube as $row) {
?>
    <div class="modal fade" id="EditDataModalYT<?= $row->id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Ubah Data Youtube</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?= form_open_multipart('administrator/berita/ubah_yt') ?>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row->id ?>">
                    <div class="mb-3">
                        <label for="link" class="form-label">Link Youtube</label>
                        <input type="text" class="form-control" id="link" name="link" placeholder="Contoh: https://youtu.be/Y9i3OIMitRQ" autocomplete="off" value="https://youtu.be/<?= $row->link ?>">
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
<!-- akhir Edit data modal youtube -->


<!-- Delete data Modal Youtube -->
<?php
foreach ($youtube as $row) {
?>
    <div class="modal fade" id="DeleteDataModalYT<?= $row->id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Yakin ingin menghapus ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="mt-3">
                        <h6 class="text-danger text-center font-italic"> Tekan tombol <strong>Delete</strong> untuk menghapus data</h6>
                    </div>
                </div>
                <div class="modal-footer bg-light text-primary">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        Cancel
                    </button>
                    <a href="<?= base_url() . 'administrator/berita/hapus_yt/' . $row->id; ?>" class="btn btn-danger" title="Hapus">Delete</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir delete data modal youtube -->