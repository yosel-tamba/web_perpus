<!-- Detail -->
<div class="mt-4 mb-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow-sm  mb-3">
                <?php
                $no = 1;
                foreach ($buku as $row) {
                ?>
                    <div class="card-header fw-bold text-center"><?= $row->judul; ?></div>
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
                        <div class="mb-2"></div>
                        <div class="row row-cols-1 row-cols-md-3 g-4">
                            <div class="col-xl-5 col-lg-12 col-md-12">
                                <div class="text-center">
                                    <img class="rounded border border-primary" id="output" width="200px" src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" />
                                </div>
                                <div class="table-responsive mt-3">
                                    <table class="nowrap table table-borderless">
                                        <tr>
                                            <th>
                                                <span>Judul</span>
                                            </th>
                                            <th>
                                                :
                                            </th>
                                            <td>
                                                <?= $row->judul ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                <span>Penulis </span>
                                            </th>
                                            <th>
                                                :
                                            </th>
                                            <td>
                                                <?= $row->penulis ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                <span>Penerbit </span>
                                            </th>
                                            <th>
                                                :
                                            </th>
                                            <td>
                                                <?= $row->penerbit ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                Diterbitkan
                                            </th>
                                            <th>
                                                :
                                            </th>
                                            <td>
                                                <?= $row->tahun_terbit ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                <span>Skor </span>
                                            </th>
                                            <th>
                                                :
                                            </th>
                                            <td>
                                                <?= $row->skor_total == '' ? 'T/A' : $row->skor_total ?> / 10
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                <span>Diunggah </span>
                                            </th>
                                            <th>
                                                :
                                            </th>
                                            <td>
                                                <?= date("d M Y H:i", strtotime($row->tgl_add)); ?>
                                            </td>
                                        </tr>
                                        <tr>
                                            <th>
                                                <span>Kategori </span>
                                            </th>
                                            <th>
                                                :
                                            </th>
                                            <td>
                                                <?php foreach ($kategori as $kat) : ?>
                                                    <?php foreach ($buku_kategori as $data) : ?>
                                                        <?php if ($data->id_kategori == $kat->id_kategori) : ?>
                                                            <a href="<?= base_url('katalog/kategori/' . $data->id_kategori); ?>" class="btn btn-warning btn-sm rounded rounded-5 text-light fw-bold me-1 mb-1 text-decoration-none">
                                                                <?= $kat->nama_kategori; ?>
                                                            </a>
                                                        <?php endif ?>
                                                    <?php endforeach ?>
                                                <?php endforeach ?>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                            <div class="col-xl-7 col-lg-12 col-md-12">
                                <span class="fw-bold">Sinopsis :</span>
                                <p><?= $row->sinopsis; ?></p>
                                <?php
                                $where_buku = array(
                                    'id_buku' => $row->id_buku
                                );
                                $cek_buku = $this->m_crud->edit_data($where_buku, 'buku')->row(); // cek jumlah stok

                                $where_peminjaman = array(
                                    'status' => 'dipinjamkan',
                                    'id_buku' => $row->id_buku
                                );
                                $cek_sisa_buku = $this->m_crud->edit_data($where_peminjaman, 'peminjaman')->num_rows(); // cek banyak buku yang terpinjam

                                $where_peminjaman = array(
                                    'status' => 'dipinjamkan',
                                    'id_user' => $this->session->userdata('id')
                                );
                                $cek_kuota = $this->m_crud->edit_data($where_peminjaman, 'peminjaman')->num_rows(); // cek berapa banyak buku yg telah dipinjam user

                                $where_peminjaman = array(
                                    'status' => 'dipinjamkan',
                                    'id_buku' => $row->id_buku,
                                    'id_user' => $this->session->userdata('id')
                                );
                                $cek_peminjaman = $this->m_crud->edit_data($where_peminjaman, 'peminjaman')->num_rows(); // cek apakah buku ini sudah dipinjam

                                if ($cek_peminjaman > 0) { ?>
                                    <a href="<?= base_url('katalog/baca/' . $row->id_buku); ?>" target="_blank" class="btn btn-primary mt-3 mb-3">Baca Buku</a>

                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#kembali<?= $row->id_buku ?>">
                                        Kembalikan
                                    </button>
                                <?php } else { ?>
                                    <a href="<?= base_url('katalog/aksi_pinjam/' . $row->id_buku); ?>" class="btn btn-primary mt-3 mb-3 <?= $cek_kuota < 10 && $cek_buku->stok - $cek_sisa_buku != 0 ? '' : 'disabled'; ?>">Pinjam Buku</a>
                                <?php } ?><br>
                                <span>
                                    <b>Stok Buku :</b> <?= $cek_buku->stok - $cek_sisa_buku; ?>/<?= $cek_buku->stok; ?> <button type="button" class="btn btn-info btn-sm rounded-circle" data-bs-toggle="modal" data-bs-target="#info_stok">
                                        <i class="fa-solid fa-question fs-6"></i>
                                    </button>
                                </span>
                                <br>
                                <span>
                                    <b>Kuota peminjaman Anda</b> : <?= 10 - $cek_kuota; ?>/10 <button type="button" class="btn btn-info btn-sm rounded-circle" data-bs-toggle="modal" data-bs-target="#info_kuota">
                                        <i class="fa-solid fa-question fs-6"></i>
                                    </button>
                                </span>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer"><a href="<?= base_url('katalog'); ?>" class="btn btn-secondary">Menu Katalog</a></div>
                <?php } ?>
            </div>
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
                    <span>Buku Terkait</span>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php foreach ($buku_terkait as $data) : ?>
                            <?php
                            $where = array(
                                'id_buku' => $data['id_buku'],
                            );
                            $buku_terkait_kategori = $this->m_crud->edit_data($where, 'buku')->result();
                            foreach ($buku_terkait_kategori as $row) :
                                $buku_kategori = $this->m_crud->edit_data($where, 'buku_kategori')->result();
                            ?>
                                <div class="col-lg-6 d-flex mb-1">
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
            </div>

            <!-- tanggapan -->
            <div class="card shadow-sm mb-3">
                <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
                    <span><?= $total_tanggapan; ?> KOMENTAR</span>
                    <?php if ($this->session->userdata('status') == "telah_login") { ?>
                        <?php if (!empty($cek_tanggapan_user)) { ?>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-warning text-light btn-sm" data-bs-toggle="modal" data-bs-target="#editModal">
                                    <i class="fas fa-pen"></i> Ubah Komentar Anda
                                </button>
                            </div>
                        <?php } else { ?>
                            <div class="d-flex justify-content-end">
                                <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addModal">
                                    <i class="fas fa-plus"></i> Tambah Komentar Anda
                                </button>
                            </div>
                        <?php } ?>
                    <?php } ?>
                </div>
                <div class="card-body">
                    <?php foreach ($tanggapan as $data) : ?>
                        <?php
                        $where = array(
                            'id_user' => $data->id_pengguna
                        );
                        $users = $this->m_crud->edit_data($where, 'users')->row();
                        ?>
                        <div class="d-flex">
                            <div class="me-3 mb-2">
                                <img src="<?= base_url('assets/images/foto_profil/') . $users->gambar ?>" width="50px" class="rounded border border-primary">
                            </div>
                            <div class="mb-1">
                                <h6>
                                    <?= $users->nama_user; ?> <i><?= $this->session->userdata('nama') == $users->nama_user ? '(Anda)' : ''; ?></i>
                                    <small class="text-primary fw-bold ms-2"><?= $users->id_user == $data->id_pengguna ? $data->skor : ''; ?> / 10</small>
                                </h6>
                                <p>
                                    <?= $data->komentar; ?><br>
                                    <small class="mt-0 fst-italic fw-semibold"><?= $data->tgl ?></small>
                                </p>
                            </div>
                        </div>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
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
                                    <span> Score : </span><b><?= $row->skor_total == '' ? 'T/A' : $row->skor_total ?> / 10</b>
                                </div>
                            </div>
                        <?php endforeach ?>
                    <?php endforeach ?>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- End Detail -->

<!-- Modal komen -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tanggapan Anda</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?= form_open_multipart('katalog/aksi_tanggapan/' . $this->uri->segment(3)) ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label mb-0" for="skor">Skor</label>
                    <select class="form-select" name="skor" id="skor">
                        <?php for ($i = 10; $i > 0; $i--) { ?>
                            <option value="<?= $i; ?>"><?= $i; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label mb-0" for="komentar">Komentar</label>
                    <textarea class="form-control" name="komentar" id="komentar" rows="10" placeholder="Masukan komentar Anda mengenai buku ini"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<!-- END modal komen -->

<!-- Edit Modal komen -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tanggapan Anda</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <?= form_open_multipart('katalog/ubah_tanggapan/' . $this->uri->segment(3)) ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label mb-0" for="skor">Skor</label>
                    <select class="form-select" name="skor" id="skor">
                        <?php for ($i = 10; $i > 0; $i--) { ?>
                            <option value="<?= $i; ?>" <?= $cek_tanggapan_user->skor == $i ? 'selected' : '' ?>><?= $i; ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label mb-0" for="komentar">Komentar</label>
                    <textarea class="form-control" name="komentar" id="komentar" rows="10" placeholder="Masukan komentar Anda mengenai buku ini"><?= $cek_tanggapan_user->komentar; ?></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary">Save changes</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>
<!-- END Edit modal komen -->

<!-- modal pengembalian buku -->
<?php
$no = 1;
foreach ($buku as $row) {
?>
    <div class="modal fade" id="kembali<?= $row->id_buku ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Kembali Buku</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <?= form_open_multipart('katalog/ubah_tanggapan/' . $this->uri->segment(3)) ?>
                <div class="modal-body">
                    <div class="mb-3 text-center">
                        <span>
                            Apakah anda yakin ingin mengembalikan buku <br>
                            <h5><?= $row->judul ?></h5>
                            <img class="rounded border border-primary" id="output" width="200px" src="<?= base_url('assets/images/sampul_buku/') . $row->gambar ?>" />
                        </span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="<?= base_url('katalog/aksi_kembalikan/' . $row->id_buku); ?>" class="btn btn-danger">Kembalikan</a>
                </div>
                <?= form_close() ?>
            </div>
        </div>
    </div>
<?php } ?>
<!-- END modal pengembalian buku -->

<!-- info stok -->
<div class="modal fade" id="info_stok" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Info Stok</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                Jika stok buku menunjukan <b>0 / limit</b>, maka stok buku sedang habis dipinjam oleh orang lain.
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<!-- end info stok -->

<!-- info stok -->
<div class="modal fade" id="info_kuota" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Info Kuota</h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Jika kuota peminjaman anda menunjukan <b>10 / 10</b>, artinya kuota peminjaman buku anda sudah habis.</p>
                <p>Anda harus mengembalikan satu atau lebih buku anda di <b>Profile > Lemari Buku</b> untuk dapat meminjam buku lainnya</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>
<!-- end info stok -->