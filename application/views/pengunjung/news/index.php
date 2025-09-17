<!-- Berita -->
<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
        <span>Berita</span>
    </div>
    <div class="card-body">
        <div class="row row-cols-1 row-cols-md-3">
            <?php
            $no = 1;
            foreach ($news as $row) {
            ?>
                <div class="col-lg-4 mb-4">
                    <div class="card shadow shadow-sm h-100">
                        <img src="<?= base_url('assets/images/foto_berita/') . $row->gambar ?>" class="card-img-top w-100" alt="news" width="">
                        <div class="card-body">
                            <h5 class="card-title"><?= $row->judul; ?></h5>
                            <p class="card-text">
                                <?php
                                $text = $row->isi;

                                $words = explode(" ", $text);
                                $limit = 10;
                                $limitedWords = array_slice($words, 0, $limit);
                                $limitedText = implode(" ", $limitedWords);

                                echo $limitedText . '...';
                                ?>
                            </p>
                            <a href="<?= base_url('berita/detail/' . $row->id); ?>" class="btn btn-primary">Lihat Selengkapnya</a>
                        </div>
                        <div class="card-footer">
                            <small class="text-body-secondary"><?= date("d M Y H:i:s", strtotime($row->tanggal)); ?></small>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>
</div>
<!-- End Berita -->