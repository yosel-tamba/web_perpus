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
                            <h6 class="m-0 font-weight-bold text-primary">Ubah Data Berita</h6>
                        </div>
                        <?= form_open_multipart('administrator/berita/aksi_ubah') ?>
                        <div class="card-body">
                            <?php if ($this->session->flashdata('failed')) : ?>
                                <div class="alert alert-danger text-center" role="alert">
                                    <b><?php echo $this->session->flashdata('failed'); ?></b>
                                </div>
                            <?php endif; ?>
                            <?php
                            $no = 1;
                            foreach ($news as $row) {
                            ?>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="text-center">
                                            <input type='hidden' name="foto_default" value="<?= $row->gambar ?>">
                                            <label for="foto">Foto Berita</label>
                                            <p><input accept="image/*" type='file' id="ubah" name="foto" onchange="loadFile(event)" style="display: none;"></p>
                                            <span><img class="rounded border border-primary" id="output" width="200px" height="200px" src="<?= base_url('assets/images/foto_berita/' . $row->gambar) ?>" /></span>
                                            <p><label for="ubah" class="btn btn-info mt-2" style="cursor: pointer;">Unggah Foto</label></p>
                                            <span>Tipe Gambar : <b>jpeg | jpg | png</b></span><br>
                                            <span>Ukuran : <b>3MB</b></span> <br>
                                            <span>Panjang Maksimal : <b>3000px</b></span> <br>
                                            <span>Lebar Maksimal : <b>3000px</b></span>
                                        </div>
                                        <div class="mb-3">
                                            <label for="judul" class="form-label">Judul</label>
                                            <input type="text" class="form-control" id="judul" name="judul" placeholder="Masukkan Judul Berita" value="<?= $row->judul ?>" autocomplete="off">
                                        </div>
                                    </div>
                                    <input type="hidden" name="id" value="<?= $row->id ?>">
                                    <div class="col-lg-8">
                                        <div class="mb-3">
                                            <label for="wysiwyg" class="form-label">Isi Berita</label>
                                            <textarea name="isi" id="wysiwyg" placeholder="Masukkan Isi Berita"><?= $row->isi ?></textarea>
                                        </div>
                                    </div>
                                </div>
                            <?php } ?>
                        </div>
                        <div class="card-footer bg-light text-primary">
                            <a class="btn btn-secondary" href="<?= base_url('administrator/berita') ?>">Kembali</a>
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