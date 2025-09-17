<!-- katalog -->
<div class="container-fluid mt-4 mb-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
                    <span>KATALOG</span>
                    <span>Kategori : <?= $kategori_chose; ?></span>
                </div>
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
                <div class="card-body">
                    <div class="row">
                        <div class="table-responsive">
                            <table class="table nowrap no" id="tableBuku" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <td class="text-center">Diurutkan berdasarkan tanggal upload</td>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    foreach ($buku_kategori as $key) {
                                        $where = array(
                                            'id_buku' => $key->id_buku,
                                        );
                                        $buku = $this->m_crud->edit_data($where, 'buku')->result();

                                        foreach ($buku as $row) {
                                            $where_peminjaman = array(
                                                'id_buku' => $row->id_buku
                                            );
                                            $genre = $this->m_crud->edit_data($where, 'buku_kategori')->result();
                                            $where_peminjaman = array(
                                                'status' => 'dipinjamkan',
                                                'id_buku' => $row->id_buku
                                            );
                                            $cek_sisa_buku = $this->m_crud->edit_data($where_peminjaman, 'peminjaman')->num_rows(); // cek banyak buku yang terpinjam
                                    ?>
                                            <tr>
                                                <td>
                                                    <h6 class="visually-hidden"><?= date("d M Y H:i", strtotime($row->tgl_add)); ?></h6>
                                                    <div class="card h-100">
                                                        <div class="card-body">
                                                            <div class="row d-flex justify-content-around">
                                                                <div class="col-xl-3 mb-2">
                                                                    <img src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" style="width:11rem;" class="rounded shadow" alt="katalog">
                                                                </div>
                                                                <div class="col-xl-8 text-wrap">
                                                                    <h3 class="fw-bold"><?= $row->judul; ?></h3>
                                                                    <h5 class="card-text"><?= $row->penulis; ?></h5>
                                                                    <div class="mt-3 d-flex flex-wrap">
                                                                        <?php foreach ($kategori as $kat) : ?>
                                                                            <?php foreach ($genre as $data) : ?>
                                                                                <?php if ($data->id_kategori == $kat->id_kategori) : ?>
                                                                                    <a href="<?= base_url('katalog/kategori/' . $data->id_kategori); ?>" class="btn btn-warning btn-sm rounded rounded-5 text-light fw-bold me-1 mb-1 text-decoration-none">
                                                                                        <?= $kat->nama_kategori; ?>
                                                                                    </a>
                                                                                <?php endif ?>
                                                                            <?php endforeach ?>
                                                                        <?php endforeach ?>
                                                                    </div>
                                                                    <div class="mt-2">
                                                                        <span class="fw-bold"> Upload : </span><?= date("d M Y H:i", strtotime($row->tgl_add)); ?>
                                                                        <br>
                                                                        <span class="fw-bold"> Available : </span><?= $row->stok - $cek_sisa_buku; ?> / <?= $row->stok; ?>
                                                                        <br>
                                                                        <span class="fw-bold"> Score : </span><?= $row->skor_total == '' ? 'T/A' : $row->skor_total ?> / 10
                                                                        <br>
                                                                        <a href="<?= base_url('katalog/buku/' . $row->id_buku); ?>" class="btn btn-primary mt-2">Detail</a>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            </tr>
                                    <?php }
                                    } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold">Kategori</div>
                <div class="card-body">
                    <?php foreach ($kategori as $data) :
                        $where = ['id_kategori' => $data->id_kategori];
                        $jml_buku = $this->m_crud->edit_data($where, 'buku_kategori')->num_rows();
                    ?>
                        <a class="h6 text text-decoration-none" href="<?= base_url('katalog/kategori/' . $data->id_kategori); ?>">
                            <?= $data->nama_kategori; ?>
                            (<?= $jml_buku; ?>)
                            <br>
                        </a>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold">Paling Populer</div>
                <div class="card-body">
                    <?php foreach ($most_popular as $data) : ?>
                        <?php
                        $where = array(
                            'id_buku' => $data['id_buku'],
                        );
                        $buku_populer = $this->m_crud->edit_data($where, 'buku')->result();
                        foreach ($buku_populer as $row) :
                            $buku_kategori = $this->m_crud->edit_data($where, 'buku_kategori')->result();
                        ?>
                            <div class="d-flex mb-1">
                                <div class="me-3 mb-2">
                                    <img src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" style="width:5rem;" class="rounded shadow" alt="katalog">
                                </div>
                                <div class="mb-1">
                                    <a href="<?= base_url('katalog/buku/' . $row->id_buku); ?>" class="fw-bold fs-6 text-decoration-none text-dark"><?= $row->judul; ?></a>
                                    <p class="mb-1">Kategori :
                                        <?php foreach ($buku_kategori as $value) :
                                            $where = array(
                                                'id_kategori' => $value->id_kategori,
                                            );
                                            $buku_kategori_populer = $this->m_crud->edit_data($where, 'kategori')->result();
                                            foreach ($buku_kategori_populer as $key) :
                                        ?>
                                                <a href="<?= base_url('katalog/kategori/' . $key->id_kategori); ?>" class="text-primary fw-bold fs-6 me-1 mb-1 text-decoration-none">
                                                    <?= $key->nama_kategori; ?>,
                                                </a>
                                            <?php endforeach ?>
                                        <?php endforeach ?>
                                    </p>
                                    <span> Score : </span><b><?= $row->skor_total == '' ? 'T/A' : $row->skor_total ?> / 10</b>
                                </div>
                            </div>
                        <?php endforeach ?>
                    <?php endforeach ?>
                </div>
            </div>
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold">Skor Tertinggi</div>
                <div class="card-body">
                    <?php foreach ($top_score as $data) : ?>
                        <?php
                        $where = array(
                            'id_buku' => $data->id_buku,
                        );
                        $buku_populer = $this->m_crud->edit_data($where, 'buku')->result();
                        foreach ($buku_populer as $row) :
                            $buku_kategori = $this->m_crud->edit_data($where, 'buku_kategori')->result();
                        ?>
                            <div class="d-flex mb-1">
                                <div class="me-3 mb-2">
                                    <img src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" style="width:5rem;" class="rounded shadow" alt="katalog">
                                </div>
                                <div class="mb-1">
                                    <a href="<?= base_url('katalog/buku/' . $row->id_buku); ?>" class="fw-bold fs-6 text-decoration-none text-dark"><?= $row->judul; ?></a>
                                    <p class="mb-1">Kategori :
                                        <?php foreach ($buku_kategori as $value) :
                                            $where = array(
                                                'id_kategori' => $value->id_kategori,
                                            );
                                            $buku_kategori_populer = $this->m_crud->edit_data($where, 'kategori')->result();
                                            foreach ($buku_kategori_populer as $key) :
                                        ?>
                                                <a href="<?= base_url('katalog/kategori/' . $key->id_kategori); ?>" class="text-primary fw-bold fs-6 me-1 mb-1 text-decoration-none">
                                                    <?= $key->nama_kategori; ?>,
                                                </a>
                                            <?php endforeach ?>
                                        <?php endforeach ?>
                                    </p>
                                    <span"> Score : </span><b><?= $row->skor_total == '' ? 'T/A' : $row->skor_total ?> / 10</b>
                                </div>
                            </div>
                        <?php endforeach ?>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End katalog -->