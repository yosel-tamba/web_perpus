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
                            <h6 class="m-0 font-weight-bold text-primary">Data Galeri</h6>
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#AddDataModal" title="Tambah"><i class="fas fa-plus"></i> Tambah Data</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($galeri)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Foto!</b>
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
                                                <th scope="col">Keterangan</th>
                                                <th scope="col">Tanggal</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($galeri as $row) {
                                            ?>
                                                <tr>
                                                    <td class="align-middle"><?= $no++; ?></td>
                                                    <td class="align-middle"><img src="<?= base_url('assets/images/foto_galeri/') . $row->gambar ?>" width="150px" class="rounded border border-primary"></td>
                                                    <td class="align-middle"><?= $row->keterangan; ?></td>
                                                    <td class="align-middle"><?= date("d M Y H:i:s", strtotime($row->tanggal)); ?></td>
                                                    <td class="text-center align-middle">
                                                        <a href="<?= base_url('administrator/galeri/ubah/' . $row->id) ?>" class="btn btn-warning btn-sm" title="Ubah"><i class="fas fa-pen"></i></a>
                                                        <a href="#" data-toggle="modal" data-target="#DeleteDataModal<?= $row->id ?>" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col">No</th>
                                                <th scope="col">Gambar</th>
                                                <th scope="col">Keterangan</th>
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
            </div>
        </div>
        <!-- End Content Column -->
    </div>
    <!-- End Content Row -->
</div>
<!-- End Container Fluid -->

<!-- Add Data Modal-->
<div class="modal fade" id="AddDataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Tambah Data Galeri</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?= form_open_multipart('administrator/galeri/aksi_tambah') ?>
            <div class="modal-body">
                <div class="text-center">
                    <input type='hidden' name="foto_default" value="galeri.png">
                    <label for="foto">Foto</label>
                    <p><input accept="image/*" type='file' id="tambah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                    <span><img class="rounded border border-primary" id="output" width="200px" height="200px" src="<?= base_url('assets/images/foto_galeri/galeri.png') ?>" /></span>
                    <p><label for="tambah" class="btn btn-info mt-2" style="cursor: pointer;">Unggah Foto</label></p>
                    <span>Tipe Gambar : <b>jpeg | jpg | png</b></span><br>
                    <span>Ukuran : <b>3MB</b></span> <br>
                    <span>Panjang Maksimal : <b>3000px</b></span> <br>
                    <span>Lebar Maksimal : <b>3000px</b></span>
                </div>
                <div class="mb-3">
                    <label for="keterangan" class="form-label">Keterangan</label>
                    <textarea class="form-control" id="keterangan" name="keterangan" placeholder="Masukkan Keterangan Foto" autocomplete="off"></textarea>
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
<!-- akhir add data modal -->

<!-- Delete data Modal-->
<?php
foreach ($galeri as $row) {
?>
    <div class="modal fade" id="DeleteDataModal<?= $row->id ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Yakin ingin menghapus?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg">
                            <div class=" text-center">
                                <label for="foto" class="form-label">Foto</label>
                                <img class="rounded border border-primary" id="output" width="150px" src="<?= base_url('assets/images/foto_galeri/') . $row->gambar ?>" />
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="mb-3 text-center">
                                <label class="form-label mb-0">Judul</label>
                                <p class="font-weight-bold"><?= $row->keterangan ?></p>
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
                    <a href="<?= base_url() . 'administrator/galeri/hapus/' . $row->id; ?>" class="btn btn-danger" title="Hapus">Delete</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir delete data modal -->