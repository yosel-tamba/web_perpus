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
                            <h6 class="m-0 font-weight-bold text-primary">Ubah Data Buku</h6>
                        </div>
                        <?= form_open_multipart('administrator/buku/aksi_ubah') ?>
                        <div class="card-body">
                            <?php if ($this->session->flashdata('failed')) : ?>
                                <div class="alert alert-danger text-center" role="alert">
                                    <b><?php echo $this->session->flashdata('failed'); ?></b>
                                </div>
                            <?php endif; ?>
                            <?php
                            $no = 1;
                            foreach ($buku as $row) {
                            ?>
                                <input type='hidden' name="id_buku" value="<?= $row->id_buku ?>">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <div class=" text-center ">
                                            <input type='hidden' name="foto_default" value="<?= $row->gambar ?>">
                                            <label for="foto" class="mb-0">Foto Sampul</label>
                                            <p><input accept="image/*" type='file' id="tambah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                                            <span><img class="rounded border border-primary" id="output" width="200px" src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" /></span>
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
                                                    <label for="file_buku">File Buku</label>
                                                    <input type="file" accept="application/pdf" class="form-control-file" name="file_buku" id="file_buku">
                                                    <small class="font-weight-bold font-italic text-danger">*Max size : 40MB *Kosongkan jika tidak akan diubah</small>

                                                    <input type="hidden" value="<?= $row->file ?>" name="prev_book">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="judul" class="form-label">Judul</label>
                                                    <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukan Judul" value="<?= $row->judul ?>" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="penulis" class="form-label">Penulis</label>
                                                    <input type="text" class="form-control" id="penulis" name="penulis" placeholder="Masukan Penulis" value="<?= $row->penulis ?>" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="penerbit" class="form-label">Penerbit</label>
                                                    <input type="text" class="form-control" id="penerbit" name="penerbit" placeholder="Masukan Penerbit" value="<?= $row->penerbit ?>" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
                                                    <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" placeholder="Tahun Terbit" value="<?= $row->tahun_terbit ?>" autocomplete="off">
                                                </div>
                                            </div>
                                            <div class="col-lg-6">
                                                <div class="mb-3">
                                                    <label for="stok" class="form-label">Stok</label>
                                                    <input type="number" class="form-control" id="stok" name="stok" placeholder="Stok" value="<?= $row->stok ?>" autocomplete="off">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <label for="sinposis" class="form-label">Sinopsis</label>
                                            <textarea name="sinopsis" id="sinopsis" class="form-control" rows="8" placeholder="Masukan Sinopsis"><?= $row->sinopsis ?></textarea>
                                        </div>
                                        <div class="mb-3">
                                            <div class="row container">
                                                <?php foreach ($kategori as $row) : ?>
                                                    <div class="col-lg-3">
                                                        <div class="form-check">
                                                            <input class="form-check-input" name="id_kategori[]" type="checkbox" id="<?= $row->id_kategori ?>" value="<?= $row->id_kategori ?>" <?php foreach ($buku_kategori as $data) {
                                                                                                                                                                                                    echo ($data->id_kategori == $row->id_kategori) ? 'checked' : '';
                                                                                                                                                                                                } ?>>
                                                            <label class='form-check-label' for="<?= $row->id_kategori ?>">
                                                                <?= $row->nama_kategori ?>
                                                            </label>
                                                        </div>
                                                    </div>
                                                <?php endforeach ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-footer bg-light text-primary">
                            <a class="btn btn-secondary" href="<?= base_url('administrator/buku') ?>">Kembali</a>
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