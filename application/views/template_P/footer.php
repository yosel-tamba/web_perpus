<!-- End of Main Content -->
</div>
<!-- Footer -->
<style>
    @media screen and (max-width: 768px) {
        #vertical1 {
            display: none;
        }
    }

    @media screen and (max-width: 991px) {
        #vertical2 {
            display: none;
        }

        .v2 {
            padding: 0;
            width: 0;
        }
    }
</style>
<?php
$about = $this->m_crud->get_data('id', 'about')->row();
$alamat = $this->m_crud->get_data('id', 'alamat')->row();
$kontak = $this->m_crud->get_data('id', 'kontak')->result();
$jam = $this->m_crud->get_data('id', 'jam_pelayanan')->row();
?>
<footer class="sticky-footer bg-dark">
    <div class="container py-5 text-light">
        <a class="navbar-brand fw-bold fs-3" href="<?= base_url('home') ?>">
            <img src="<?= base_url('assets/images/' . $about->logo) ?>" alt="" width="60">
        </a>

        <div class="row d-flex mt-4 justify-content-between">
            <div class="col-md-3 mb-4">
                <ul class="nav flex-column">
                    <li class="nav-item mb-3">
                        <span class="nav-link p-0 text-light fs-5 fw-semibold"><?= $about->nama; ?></span>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="<?= $alamat->link; ?>" class="nav-link p-0 text-light" target="_blank"><?= $alamat->alamat; ?></a>
                    </li>
                </ul>
            </div>
            <div class="col-1 d-flex justify-content-center">
                <div class="vr align-middle" id="vertical1" style="height: 70%;"></div>
            </div>
            <div class="col-md-4 mb-4">
                <ul class="nav flex-column" id="kontak">
                    <li class="nav-item mb-2">
                        <span class="nav-link p-0 text-light fs-5 fw-semibold">Kontak</span>
                    </li>
                    <li class="nav-item mb-2">
                        <span>No. Telepon</span> : <?= $kontak[4]->link; ?></a>
                    </li>
                    <li class="nav-item mb-2 d-flex">
                        <a href="mailto:<?= $kontak[3]->link ?>" class="text-white text-dexoration-none" target="_blank">
                            <i class="fas fa-envelope fs-3 me-4"></i>
                        </a>
                        <a href="<?= $kontak[2]->link ?>" class="text-white text-dexoration-none" target="_blank">
                            <i class="fab fa-whatsapp fs-3 me-4"></i>
                        </a>
                        <a href="<?= $kontak[1]->link ?>" class="text-white text-dexoration-none" target="_blank">
                            <i class="fab fa-instagram fs-3 me-4"></i>
                        </a>
                        <a href="<?= $kontak[0]->link ?>" class="text-white text-dexoration-none" target="_blank">
                            <i class="fab fa-youtube fs-3"></i>
                        </a>
                    </li>
                    <li>
                        <span>Jam Pelayanan : <?= date("H:i", strtotime($jam->buka)) ?> - <?= date("H:i", strtotime($jam->tutup)) ?></span>
                    </li>
                </ul>
            </div>
            <div class="col-1 d-flex justify-content-center v2">
                <div class="vr" id="vertical2" style="height: 70%;"></div>
            </div>
            <div class="col-lg-3 mb-4" id="tentang">
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a class="text-white text-dexoration-none fs-5 fw-semibold" data-bs-toggle="modal" data-bs-target="#exampleModal" style="cursor: pointer;">Tentang</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</footer>
<!-- Button trigger modal -->
<!-- <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
    Launch demo modal
</button> -->

<!-- Modal -->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel">Tentang <?= $about->nama; ?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>
                    <?= $about->deskripsi; ?>
                <p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
<!-- End of Footer -->
</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- show preview image -->
<script type="text/javascript">
    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
    };
</script>

<script src="<?= base_url('assets/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap/datatables/jQuery-3.7.0/jquery-3.7.0.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap/datatables/DataTables-1.13.5/js/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/bootstrap/datatables/DataTables-1.13.5/js/dataTables.bootstrap5.min.js') ?>"></script>
<script>
    new DataTable('#tableBuku', {
        order: [
            [0, 'desc']
        ]
    });
</script>

</body>

</html>