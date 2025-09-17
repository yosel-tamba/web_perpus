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
                            <h6 class="m-0 font-weight-bold text-primary">Data Tanggapan Pengunjung</h6>
                            <small class="text-danger font-italic font-weight-bold">Anda hanya bisa melihat dan menghapus komentar</small>
                        </div>
                        <div class="card-body">
                            <?php if (empty($tanggapan)) { ?>
                                <div class="alert alert-info text-center" role="alert">
                                    <b class="mt-2">Tidak Ada Data Tanggapan!</b>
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
                                                <th scope="col">Judul</th>
                                                <th scope="col">Pengunjung</th>
                                                <th scope="col">Komentar</th>
                                                <th scope="col">Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            $no = 1;
                                            foreach ($tanggapan as $row) {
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
                                                    $where = ['id_user' => $row->id_pengguna];
                                                    $users = $this->m_crud->edit_data($where, 'users')->result();
                                                    foreach ($users as $data) {
                                                    ?>
                                                        <td class="align-middle"><?= $data->nama_user; ?></td>
                                                    <?php } ?>
                                                    <td class="align-middle">
                                                        <?php
                                                        $text = $row->komentar;

                                                        $words = explode(" ", $text);
                                                        $limit = 10;
                                                        $limitedWords = array_slice($words, 0, $limit);
                                                        $limitedText = implode(" ", $limitedWords);

                                                        echo $limitedText . '...';
                                                        ?>

                                                    </td>
                                                    <td class="text-center align-middle">
                                                        <a href="#" data-toggle="modal" data-target="#DetailDataModal<?= $row->id_tanggapan ?>" class="btn btn-info btn-sm" title="Detail"><i class="fas fa-eye"></i></a>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                        <thead>
                                            <tr class="text-uppercase">
                                                <th scope="col">No</th>
                                                <th scope="col">Judul</th>
                                                <th scope="col">Pengunjung</th>
                                                <th scope="col">Komentar</th>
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

<!-- Detail Data Modal-->
<?php
$no = 1;
foreach ($tanggapan as $row) {
?>
    <div class="modal fade" id="DetailDataModal<?= $row->id_tanggapan ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Detail Tanggapan</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="judul" class="form-label font-weight-bold">Judul Buku</label>
                            <?php
                            $where = ['id_buku' => $row->id_buku];
                            $buku = $this->m_crud->edit_data($where, 'buku')->result();
                            foreach ($buku as $data) {
                            ?>
                                <p><?= $data->judul ?></p>
                            <?php } ?>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="judul" class="form-label font-weight-bold">Nama Peminjam</label>
                            <?php
                            $where = ['id_user' => $row->id_pengguna];
                            $users = $this->m_crud->edit_data($where, 'users')->result();
                            foreach ($users as $data) {
                            ?>
                                <p><?= $data->nama_user ?></p>
                            <?php } ?>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="wysiwyg" class="form-label font-weight-bold">Skor</label>
                            <p><?= $row->skor ?>/10</p>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="wysiwyg" class="form-label font-weight-bold">Tanggal</label>
                            <p><?= $row->tgl ?></p>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="wysiwyg" class="form-label font-weight-bold">Komentar</label>
                        <p><?= $row->komentar ?></p>
                    </div>
                </div>
                <div class="modal-footer bg-light text-primary">
                    <a href="#" data-toggle="modal" data-target="#DeleteDataModal<?= $row->id_tanggapan ?>" class="btn btn-danger" title="Hapus">Delete</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir Detail data modal -->

<!-- Delete data Modal-->
<?php
foreach ($tanggapan as $row) {
?>
    <div class="modal fade" id="DeleteDataModal<?= $row->id_tanggapan ?>" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header bg-light text-primary">
                    <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Yakin ingin menghapus ?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    Anda akan menghapus tanggapan peminjam,<br>
                    <h3 class="font-weight-bold font-italic mt-2">
                        <?php
                        $where = ['id_user' => $row->id_pengguna];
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
                    <a href="<?= base_url() . 'administrator/tanggapan/hapus/' . $row->id_tanggapan; ?>" class="btn btn-danger" title="Hapus">Delete</a>
                </div>
            </div>
        </div>
    </div>
<?php } ?>
<!-- akhir delete data modal -->