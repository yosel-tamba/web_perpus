<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Content Row -->
    <div class="row">
        <div class="col-lg-12 mb-5">
            <!-- Project Card Example -->
            <div class="card shadow">
                <div class="card-header d-sm-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Aktivitas Peminjaman Terkini</h6>
                    <div class="d-flex justify-content-end">
                        <a class="btn btn-secondary btn-sm mr-1" href="<?= base_url('administrator/dashboard') ?>" title="Kembali"><i class="fas fa-arrow-left"></i> Kembali</a>
                    </div>
                </div>
                <div class="card-body">
                    <?php if (empty($peminjaman)) { ?>
                        <div class="alert alert-info text-center" role="alert">
                            <b class="mt-2">Tidak Ada Data Peminjaman Terkini.</b>
                        </div>
                    <?php } else { ?>
                        <?php if ($this->session->flashdata('success')) : ?>
                            <div class="alert alert-success text-center" role="alert">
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
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Foto</th>
                                        <th scope="col">NIS</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Kelas</th>
                                        <th scope="col">Jumlah Buku</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $no = 1;
                                    $totalBukuPerKelas = array();
                                    foreach ($peminjaman as $row) {
                                        foreach ($hadir as $data) {
                                            foreach ($users as $user) {
                                                if ($row['id_user'] == $user->id_user && $data->nis == $user->nis) { ?>
                                                    <tr>
                                                        <td class="align-middle"><?= $no++; ?></td>
                                                        <td class="align-middle">
                                                            <img src="<?= base_url('assets/images/foto_profil/') .  $user->gambar ?>" width="50px" class="rounded border border-primary">
                                                        </td>
                                                        <td class="align-middle"><?= $user->nis; ?></td>
                                                        <td class="align-middle"><?= $user->nama_user; ?></td>
                                                        <?php foreach ($jurusan as $j) { ?>
                                                            <?php foreach ($kelas as $k) { ?>
                                                                <?php if ($j->id_jurusan == $data->id_jurusan && $k->id_kelas == $data->id_kelas) { ?>
                                                                    <?php
                                                                    if ($id_kelas == 'kosong') {
                                                                        $kelasSiswa = $k->tingkatan . ' ' . $j->inisial . ' ' . $k->nama_kelas;
                                                                    } else {
                                                                        $kelasSiswa = $user->nama_user;
                                                                    }

                                                                    // Tambahkan jumlah buku ke kelas yang sesuai dalam array total
                                                                    if (array_key_exists($kelasSiswa, $totalBukuPerKelas)) {
                                                                        $totalBukuPerKelas[$kelasSiswa] += $row['jumlah_kemunculan'];
                                                                    } else {
                                                                        $totalBukuPerKelas[$kelasSiswa] = $row['jumlah_kemunculan'];
                                                                    }
                                                                    ?>
                                                                    <td class="align-middle"><?= $k->tingkatan; ?> <?= $j->inisial; ?> <?= $k->nama_kelas; ?></td>
                                                                <?php } ?>
                                                            <?php } ?>
                                                        <?php } ?>
                                                        <td class="align-middle"><?= $row['jumlah_kemunculan'];; ?></td>
                                                    </tr>
                                                <?php } ?>
                                            <?php } ?>
                                        <?php } ?>
                                    <?php } ?>
                                </tbody>
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Foto</th>
                                        <th scope="col">NIS</th>
                                        <th scope="col">Nama</th>
                                        <th scope="col">Kelas</th>
                                        <th scope="col">Jumlah Buku</th>
                                    </tr>
                                </thead>
                            </table>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
        <?php if (!empty($peminjaman)) { ?>
            <div class="col-lg-6 mb-5">
                <!-- Project Card Example -->
                <div class="card shadow">
                    <div class="card-header d-sm-flex align-items-center justify-content-between">
                        <h6 class="m-0 font-weight-bold text-primary">Diagram Jumlah Pembaca</h6>
                    </div>
                    <div class="card-body">

                        <!-- Tambahkan perpustakaan Chart.js -->
                        <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/3.7.0/chart.min.js"></script>

                        <!-- Buat elemen canvas untuk grafik -->
                        <canvas id="barChart" width="400" height="200"></canvas>

                        <script>
                            // Ambil referensi ke elemen canvas
                            var ctx = document.getElementById('barChart').getContext('2d');

                            // Data yang sudah diolah dari PHP
                            var data = {
                                labels: <?php echo json_encode(array_keys($totalBukuPerKelas)); ?>,
                                datasets: [{
                                    label: 'Jumlah Buku per Kelas', // Berikan label pada dataset
                                    data: <?php echo json_encode(array_values($totalBukuPerKelas)); ?>,
                                    backgroundColor: [], // Dihandle melalui loop
                                    borderColor: [],
                                    borderWidth: 1
                                }]
                            };

                            // Fungsi untuk menghasilkan warna acak
                            function getRandomColor(opacity) {
                                var r = Math.floor(Math.random() * 255);
                                var g = Math.floor(Math.random() * 255);
                                var b = Math.floor(Math.random() * 255);
                                return `rgba(${r}, ${g}, ${b}, ${opacity})`;
                            }

                            // Tambahkan warna latar belakang dan border untuk setiap batang secara dinamis
                            for (var i = 0; i < data.labels.length; i++) {
                                data.datasets[0].backgroundColor.push(getRandomColor(0.2));
                                data.datasets[0].borderColor.push(getRandomColor(1));
                            }

                            // Konfigurasi grafik
                            var config = {
                                type: 'doughnut', // Tipe grafik bisa diubah, seperti 'bar' jika ingin grafik batang
                                data: data,
                                options: {
                                    scales: {
                                        y: {
                                            beginAtZero: true
                                        }
                                    },
                                    plugins: {
                                        legend: {
                                            display: false // Menghilangkan kotak (legend)
                                        }
                                    }
                                }
                            };

                            // Buat grafik
                            var myChart = new Chart(ctx, config);
                        </script>

                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

</div>
<!-- /.container-fluid -->