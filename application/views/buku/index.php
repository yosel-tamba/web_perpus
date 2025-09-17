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
                            <h6 class="m-0 font-weight-bold text-primary">Data Buku</h6>
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#AddDataModal" title="Tambah"><i class="fas fa-plus"></i> Tambah Data</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if ($this->session->flashdata('success')) : ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b><?= $this->session->flashdata('success'); ?></b>
                                </div>
                            <?php endif; ?>
                            <?php if ($this->session->flashdata('failed')) : ?>
                                <div class="alert alert-danger text-center" role="alert">
                                    <b><?= $this->session->flashdata('failed'); ?></b>
                                </div>
                            <?php endif; ?>
                            <?php if (empty($buku)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Buku</b>
                                </div>
                            <?php } else { ?>
                                <div class="table-responsive">
                                    <table class="dataTable nowrap table table-bordered table-stripped" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col" class="text-center">No</th>
                                                <th scope="col">Gambar</th>
                                                <th scope="col">Judul</th>
                                                <th scope="col">Penulis</th>
                                                <th scope="col">Skor</th>
                                                <th scope="col" class="text-center">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($buku as $row) {
                                            ?>
                                                <tr>
                                                    <td class="align-middle text-center"><?= $no++; ?></td>
                                                    <td class="align-middle"><img src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" width="150px" class="rounded border border-primary"></td>
                                                    <td class="align-middle"><?= $row->judul; ?></td>
                                                    <td class="align-middle"><?= $row->penulis; ?></td>
                                                    <td class="align-middle"><?= empty($row->skor_total) ? 'T/A' : $row->skor_total; ?></td>
                                                    <td class="text-center align-middle">
                                                        <a href="<?= base_url('administrator/buku/ubah/' . $row->id_buku) ?>" class="btn btn-warning btn-sm" title="Ubah"><i class="fas fa-pen"></i></a>
                                                        <a href="#" data-toggle="modal" data-target="#DeleteDataModal<?= $row->id_buku ?>" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col" class="text-center">No</th>
                                                <th scope="col">Gambar</th>
                                                <th scope="col">Judul</th>
                                                <th scope="col">Penulis</th>
                                                <th scope="col">Skor</th>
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

<!-- Add Data Modal-->
<div class="modal fade" id="AddDataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Tambah Data Buku</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?= form_open_multipart('administrator/buku/aksi_tambah') ?>
            <div class="modal-body">
                <div class="row">
                    <div class="col-lg-3">
                        <div class=" text-center ">
                            <input type='hidden' name="foto_default" value="cover.jpg">
                            <label for="foto">Foto Sampul</label>
                            <p><input accept="image/jpeg,image/png,image/jpg" type='file' id="tambah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                            <span><img class="rounded border border-primary" id="output" width="200px" src="<?= base_url('assets/images/sampul_buku/cover.jpg') ?>" /></span>
                            <p><label for="tambah" class="btn btn-info mt-2" style="cursor: pointer;">Unggah Foto</label></p>
                            <span>Tipe Gambar : <b>jpeg | jpg | png</b></span><br>
                            <span>Ukuran : <b>3MB</b></span> <br>
                            <span>Panjang Maksimal : <b>3000px</b></span> <br>
                            <span>Lebar Maksimal : <b>3000px</b></span>
                        </div>
                    </div>
                    <div class="col-lg-9">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label for="file_buku">File Buku </label>
                                    <input type="file" accept="application/pdf" class="form-control-file" name="file_buku" id="file_buku">
                                    <small class="font-weight-bold font-italic text-danger">*Max size : 40MB *Kosongkan jika tidak akan diubah</small>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="judul" class="form-label">Judul</label>
                                    <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukan Judul" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="penulis" class="form-label">Penulis</label>
                                    <input type="text" class="form-control" id="penulis" name="penulis" placeholder="Masukan Penulis" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="penerbit" class="form-label">Penerbit</label>
                                    <input type="text" class="form-control" id="penerbit" name="penerbit" placeholder="Masukan Penerbit" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                                    <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" placeholder="Tahun Terbit" autocomplete="off">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="mb-3">
                                    <label for="stok" class="form-label">Stok</label>
                                    <input type="number" class="form-control" id="stok" name="stok" placeholder="Stok" autocomplete="off">
                                </div>
                            </div>
                        </div>
                        <div class="mb-3">
                            <label for="sinposis" class="form-label">Sinopsis</label>
                            <textarea name="sinopsis" id="sinopsis" class="form-control" rows="5" placeholder="Masukan Sinopsis"></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="sinposis" class="form-label">Kategori</label>
                            <div class="row">
                                <?php foreach ($kategori as $row) : ?>
                                    <div class="col-lg-3">
                                        <div class="form-check">
                                            <input class="form-check-input" name="id_kategori[]" type="checkbox" id="<?= $row->id_kategori ?>" value="<?= $row->id_kategori ?>">
                                            <label class='form-check-label' for="<?= $row->id_kategori ?>"><?= $row->nama_kategori ?></label>
                                        </div>
                                    </div>
                                <?php endforeach ?>
                            </div>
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
<!-- akhir add data modal -->

<!-- Delete data Modal-->
<?php
foreach ($buku as $row) {
?>
    <div class="modal fade" id="DeleteDataModal<?= $row->id_buku ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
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
                                <label for="foto" class="form-label">Sampul Buku</label>
                                <img class="rounded border border-primary" id="output" width="150px" src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" />
                            </div>
                        </div>
                        <div class="col-lg">
                            <div class="mb-3 text-center">
                                <label class="form-label mb-0">Judul</label>
                                <p class="font-weight-bold"><?= $row->judul ?></p>
                            </div>
                            <div class="mb-3 text-center">
                                <label class="form-label mb-0">Penulis</label>
                                <p class="font-weight-bold"><?= $row->penulis ?></p>
                            </div>
                            <div class="mb-3 text-center">
                                <label class="form-label mb-0">Tahun Terbit</label>
                                <p class="font-weight-bold"><?= $row->tahun_terbit ?></p>
                            </div>
                            <div class="mb-3 text-center">
                                <label class="form-label mb-0">Stok Buku</label>
                                <p class="font-weight-bold"><?= $row->stok ?> buah</p>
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
                    <a href="<?= base_url() . 'administrator/buku/hapus/' . $row->id_buku; ?>" class="btn btn-danger" title="Hapus">Delete</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir delete data modal -->