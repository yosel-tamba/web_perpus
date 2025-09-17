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
                            <h6 class="m-0 font-weight-bold text-primary">Data Peminjaman Buku</h6>
                            <div class="d-flex justify-content-end">
                                <a class="btn btn-primary btn-sm" href="#" data-toggle="modal" data-target="#AddDataModal" title="Tambah"><i class="fas fa-plus"></i> Tambah Data</a>
                            </div>
                        </div>
                        <div class="card-body">
                            <?php if (empty($peminjaman)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Peminjaman!</b>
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
                                    <table class="display nowrap table table-bordered table-stripped" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col">No</th>
                                                <th scope="col">Judul Buku</th>
                                                <th scope="col">Nama Peminjam</th>
                                                <th scope="col">Lama Peminjaman</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($peminjaman as $row) {
                                            ?>
                                                <tr>
                                                    <td class="align-middle"><?= $no++; ?></td>
                                                    <?php
                                                    $where = ['id_buku' => $row->id_buku];
                                                    $buku = $this->m_crud->edit_data($where, 'buku')->result();
                                                    foreach ($buku as $data) {
                                                    ?>
                                                        <td class="align-middle"><?= $data->judul; ?></td>
                                                    <?php } ?>
                                                    <?php
                                                    $where = ['id_user' => $row->id_user];
                                                    $user = $this->m_crud->edit_data($where, 'users')->result();
                                                    foreach ($user as $data) {
                                                    ?>
                                                        <td class="align-middle"><?= $data->nama_user; ?></td>
                                                    <?php } ?>
                                                    <td class="align-middle"><?= date("d-m-Y", strtotime($row->tgl_pinjam)); ?> - <?= date("d-m-Y", strtotime($row->tgl_kembali)); ?></td>
                                                    <td class="text-center align-middle">
                                                        <a href="#" data-toggle="modal" data-target="#EditDataModal<?= $row->id_peminjaman ?>" class="btn btn-warning btn-sm" title="Ubah"><i class="fas fa-pen"></i></a>
                                                        <a href="#" data-toggle="modal" data-target="#DeleteDataModal<?= $row->id_peminjaman ?>" class="btn btn-danger btn-sm" title="Hapus"><i class="fas fa-trash"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col">No</th>
                                                <th scope="col">Judul Buku</th>
                                                <th scope="col">Nama Peminjam</th>
                                                <th scope="col">Lama Peminjaman</th>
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
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Tambah Data Kategori</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <?= form_open_multipart('administrator/peminjaman/aksi_tambah') ?>
            <div class="modal-body">
                <div class="mb-3">
                    <label for="id_buku" class="form-label">Judul Buku</label>
                    <select name="id_buku" class="tambah-buku form-control" data-live-search="true" id="id_buku">
                        <option value="" disabled selected>-- Pilih Judul Buku --</option>
                        <?php foreach ($books as $book) : ?>
                            <option value="<?= $book->id_buku ?>"><?= $book->judul ?></option>
                        <?php endforeach ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="id_user" class="form-label">Nama Peminjam</label>
                    <select name="id_user" class="tambah-peminjam form-control" data-live-search="true" id="id_user">
                        <option value="" disabled selected>-- Pilih Judul Buku --</option>
                        <?php foreach ($users as $user) : ?>
                            <option value="<?= $user->id_user ?>"><?= $user->nama_user ?></option>
                        <?php endforeach ?>
                    </select>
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

<!-- Ubah Data Modal-->
<?php
$no = 1;
foreach ($peminjaman as $row) {
?>
    <div class="modal fade" id="EditDataModal<?= $row->id_peminjaman ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Ubah Peminjaman</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <?= form_open_multipart('administrator/peminjaman/aksi_ubah') ?>
                <div class="modal-body">
                    <input type="hidden" name="id_peminjaman" value="<?= $row->id_peminjaman ?>">
                    <div class="mb-3">
                        <label for="id_buku" class="form-label">Judul Buku</label>
                        <select name="id_buku" class="ubah-buku form-control" data-live-search="true" id="id_buku">
                            <?php foreach ($books as $book) : ?>
                                <option value="<?= $book->id_buku ?>" <?= $book->id_buku == $row->id_buku ? 'selected' : null ?>><?= $book->judul ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="id_user" class="form-label">Nama Peminjam</label>
                        <select name="id_user" class="ubah-peminjam form-control" data-live-search="true" id="id_user">
                            <?php foreach ($users as $user) : ?>
                                <option value="<?= $user->id_user ?>" <?= $user->id_user == $row->id_user ? 'selected' : null ?>><?= $user->nama_user ?></option>
                            <?php endforeach ?>
                        </select>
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
<?php } ?>
<!-- akhir Ubah data modal -->

<!-- Delete data Modal-->
<?php
foreach ($peminjaman as $row) {
?>
    <div class="modal fade" id="DeleteDataModal<?= $row->id_peminjaman ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Yakin ingin menghapus ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    Anda akan menghapus tanggapan peminjaman,<br>
                    <h3 class="font-weight-bold font-italic mt-2">
                        <?php
                        $where = ['id_user' => $row->id_user];
                        $users = $this->m_crud->edit_data($where, 'users')->result();
                        foreach ($users as $data) {
                            echo $data->nama_user;
                        }
                        ?>
                    </h3>
                    <hr>
                    <div class="mt-3">
                        <i class="text-danger"> Tekan tombol <strong>Delete</strong> untuk menghapus data</i>
                    </div>
                </div>
                <div class="modal-footer bg-light text-primary">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">
                        Cancel
                    </button>
                    <a href="<?= base_url() . 'administrator/peminjaman/hapus/' . $row->id_peminjaman; ?>" class="btn btn-danger" title="Hapus">Delete</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir delete data modal -->