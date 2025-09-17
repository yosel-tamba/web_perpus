<!-- Galeri -->
<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
        <span>Galeri</span>
    </div>
    <div class="card-body">
        <div class="row row-cols-1 row-cols-md-3 g-4">
            <?php
            $no = 1;
            foreach ($galeri as $row) {
            ?>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <img src="<?= base_url('assets/images/foto_galeri/') . $row->gambar ?>" class="card-img-top w-100" alt="galeri">
                        <div class="card-body">
                            <h5 class="card-title"><?= $row->keterangan; ?></h5>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary"><?= date("d/m/Y H:i", strtotime($row->tanggal)); ?></small>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<!-- End Galeri -->