<!-- Berita -->
<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
        <span>Berita</span>
        <div class="d-flex justify-content-end">
            <a href="<?= base_url('berita'); ?>" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        </div>
    </div>
    <div class="card-body">
        <?php
        $no = 1;
        foreach ($news as $row) {
        ?>
            <h1 class="card-title text-center mb-4"><?= $row->judul; ?></h1>
            <div class="row">
                <div class="col-md-6 mb-2">
                    <img src="<?= base_url('assets/images/foto_berita/') . $row->gambar ?>" class="card-img-top w-100" alt="berita">
                    <span class="fs-6 fw-semibold"><?= date("d/m/Y H:i", strtotime($row->tanggal)); ?></span>
                </div>
                <div class="col-md-6 mb-2">
                    <?= $row->isi; ?>
                </div>
            </div>
        <?php } ?>
    </div>
</div>
<!-- End Berita -->