<!-- Rak Buku -->
<div class="card shadow-sm mt-4 mb-5">
    <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
        <span>Rak Buku</span>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="table-responsive">
                <table class="table nowrap display" id="tableBuku" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <td class="text-center">Diurutkan berdasarkan tanggal upload</td>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $no = 1;
                        foreach ($dipinjam as $row) {
                            $where = array(
                                'id_buku' => $row->id_buku
                            );
                            $book = $this->m_data->buku_peminjaman($row->id_buku)->row();
                            $buku_kategori = $this->m_crud->edit_data($where, 'buku_kategori')->result();
                        ?>
                            <tr>
                                <td>
                                    <h6 class="visually-hidden"><?= $book->id_peminjaman; ?></h6>
                                    <div class="card h-100">
                                        <div class="card-body">
                                            <div class="row d-flex justify-content-around">
                                                <div class="col-xl-3 mb-2">
                                                    <img src="<?= base_url('assets/images/sampul_buku/') . $book->gambar ?>" style="width:11rem;" class="rounded shadow" alt="katalog">
                                                </div>
                                                <div class="col-xl-8 text-wrap">
                                                    <h3 class="fw-bold"><?= $book->judul; ?></h3>
                                                    <h5 class="card-text"><?= $book->penulis; ?></h5>
                                                    <div class="mt-3 d-flex flex-wrap">
                                                        <?php foreach ($kategori as $kat) : ?>
                                                            <?php foreach ($buku_kategori as $data) : ?>
                                                                <?php if ($data->id_kategori == $kat->id_kategori) : ?>
                                                                    <a href="<?= base_url('katalog/kategori/' . $data->id_kategori); ?>" class="btn btn-warning btn-sm rounded rounded-5 text-light fw-bold me-1 mb-1 text-decoration-none">
                                                                        <?= $kat->nama_kategori; ?>
                                                                    </a>
                                                                <?php endif ?>
                                                            <?php endforeach ?>
                                                        <?php endforeach ?>
                                                    </div>
                                                    <div class="mt-2">
                                                        <span class="fw-bold"> Upload : </span><?= date("d M Y H:i", strtotime($book->tgl_add)); ?>
                                                        <br>
                                                        <span class="fw-bold"> Score : </span><?= $book->skor_total == '' ? 'T/A' : $book->skor_total ?> / 10
                                                        <br>
                                                        <a href="<?= base_url('katalog/buku/' . $book->id_buku); ?>" class="btn btn-primary mt-2">Detail</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<!-- End Rak Buku -->