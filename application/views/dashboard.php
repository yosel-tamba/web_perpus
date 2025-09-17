<!-- Begin Page Content -->
<div class="container-fluid">

	<!-- Content Row -->
	<div class="row">

		<!-- Content Column -->
		<div class="col-lg-12 mb-4">
			<div class="row">

				<!-- Earnings (Monthly) Card Example -->
				<div class="col-xl-3 col-md-6 mb-4">
					<div class="card border-left-primary shadow h-100 py-2">
						<div class="card-body">
							<div class="row no-gutters align-items-center">
								<div class="col mr-2">
									<div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
										Pengguna</div>
									<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_user; ?></div>
								</div>
								<div class="col-auto">
									<i class="fas fa-users fa-2x text-gray-300"></i>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Earnings (Monthly) Card Example -->
				<div class="col-xl-3 col-md-6 mb-4">
					<div class="card border-left-success shadow h-100 py-2">
						<div class="card-body">
							<div class="row no-gutters align-items-center">
								<div class="col mr-2">
									<div class="text-xs font-weight-bold text-success text-uppercase mb-1">
										Pengunjung</div>
									<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_peminjam; ?></div>
								</div>
								<div class="col-auto">
									<i class="fas fa-user fa-2x text-gray-300"></i>
								</div>
							</div>
						</div>
					</div>
				</div>

				<!-- Pending Requests Card Example -->
				<div class="col-xl-3 col-md-6 mb-4">
					<div class="card border-left-info shadow h-100 py-2">
						<div class="card-body">
							<div class="row no-gutters align-items-center">
								<div class="col mr-2">
									<div class="text-xs font-weight-bold text-info text-uppercase mb-1">
										Buku</div>
									<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_buku; ?></div>
								</div>
								<div class="col-auto">
									<i class="fas fa-book fa-2x text-gray-300"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
				<!-- Pending Requests Card Example -->
				<div class="col-xl-3 col-md-6 mb-4">
					<div class="card border-left-warning shadow h-100 py-2">
						<div class="card-body">
							<div class="row no-gutters align-items-center">
								<div class="col mr-2">
									<div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
										Kategori</div>
									<div class="h5 mb-0 font-weight-bold text-gray-800"><?= $jml_kategori; ?></div>
								</div>
								<div class="col-auto">
									<i class="fas fa-list fa-2x text-gray-300"></i>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="row">
		<div class="col-lg-12 mb-5">
			<!-- Project Card Example -->
			<div class="card shadow">
				<div class="card-header d-sm-flex align-items-center justify-content-between">
					<h6 class="m-0 font-weight-bold text-primary">Aktivitas Peminjaman Siswa Terkini</h6>
					<div class="d-flex justify-content-end">
						<a class="btn btn-info btn-sm mr-2" href="#" data-toggle="modal" data-target="#FilterDataModal" title="Filter"><i class="fas fa-filter mr-1"></i> Filter Data</a>
					</div>
				</div>
				<div class="card-body">
					<?php if (empty($pembaca_terbaik)) { ?>
						<div class="alert alert-info text-center" role="alert">
							<b class="mt-2">Tidak Ada Data Peminjaman Hari Ini.</b>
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
									foreach ($pembaca_terbaik as $row) {
										foreach ($siswa as $data) {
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
																	$kelasSiswa = $j->nama_jurusan;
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

<!-- Filter Data Modal-->
<div class="modal fade" id="FilterDataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header bg-light text-primary">
				<h5 class="modal-title font-weight-bold" id="exampleModalLabel">Form Filter Kehadiran Siswa</h5>
				<button class="close" type="button" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">×</span>
				</button>
			</div>
			<?php if ($this->session->userdata('level') == 'Administrator') { ?>
				<?= form_open_multipart('administrator/dashboard/aksi_filter') ?>
			<?php } elseif ($this->session->userdata('level') == 'Wali Kelas') { ?>
				<?= form_open_multipart('wali_kelas/dashboard/aksi_filter') ?>
			<?php } ?>
			<div class="modal-body">
				<div class="mb-3">
					<label for="id_jurusan" class="form-label">Jurusan</label>
					<select class="custom-select" name="id_jurusan" id="id_jurusan">
						<option disabled selected>-- Pilih Jurusan --</option>
						<?php foreach ($jurusan as $data) { ?>
							<option value="<?= $data->id_jurusan ?>"><?= $data->nama_jurusan ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="mb-3" id="id_kelas">
					<label for="kelas" class="form-label">Kelas</label>
					<select class="custom-select" name="id_kelas" id="kelas">
						<option disabled selected>-- Pilih Kelas --</option>
					</select>
				</div>
				<label class="form-label mb-3">Filter Tanggal</label>
				<div class="input-group mb-3 flex-nowrap">
					<div class="input-group-prepend">
						<span class="input-group-text" id="addon-wrapping">Dari</span>
					</div>
					<input type="date" class="form-control" id="dari_tgl" name="dari_tgl" aria-describedby="addon-wrapping" value="<?= date('Y-m-d') ?>">
				</div>
				<div class="input-group flex-nowrap">
					<div class="input-group-prepend">
						<span class="input-group-text" id="addon-wrapping">Sampai</span>
					</div>
					<input type="date" class="form-control" id="sampai_tgl" name="sampai_tgl" aria-describedby="addon-wrapping" value="<?= date('Y-m-d') ?>">
				</div>
			</div>
			<div class="modal-footer bg-light text-primary">
				<button class="btn btn-secondary" type="button" data-dismiss="modal">
					Cancel
				</button>
				<input type="submit" class="btn btn-primary" value="Filter Data">
			</div>
			<?= form_close() ?>
		</div>
	</div>
</div>
<!-- akhir Filter data modal -->