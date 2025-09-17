</div>
<!-- End of Main Content -->
<!-- Footer -->
<footer class="sticky-footer bg-white">
    <div class="container px-5 text-dark">
        <hr>
        <table>
            <tr>
                <td class="align-middle">
                    <img src=" <?= base_url('assets/images/logo_aquos.png') ?>" class="my-2" width="100px">
                    <p class="mr-5">Aquos IT Solution <br> Komp. BBA Block C4 No.5 <br> Kec. Baleendah Kab. Bandung <br> Jawa Barat 40375</p>
                </td>
                <td class="align-middle">
                    <p class="ml-2"><b>Solution to solve <br>IT problem</b></p>
                    <p class="mb-2 ml-2"><a href="#" class="text-dark" data-toggle="modal" data-target="#TentangDataModal">Tentang Kami</a></p>
                    <p class="ml-2"><a href="https://api.whatsapp.com/send?phone=6285846283135" target="_blank" class="text-dark">Hubungi Kami</a></p>
                </td>
            </tr>
        </table>
        <hr>
        <p>&#169; 2023 AQUOS IT Solution</p>
    </div>
</footer>
<!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->

</div>
<!-- End of Page Wrapper -->

<!-- Scroll to Top Button-->
<a class="scroll-to-top rounded" href="#page-top">
    <i class="fas fa-angle-up"></i>
</a>

<!-- show preview image -->
<script type="text/javascript">
    var loadFile = function(event) {
        var output = document.getElementById('output');
        output.src = URL.createObjectURL(event.target.files[0]);
    };
</script>

<!-- Tentang Modal-->
<div class="modal fade" id="TentangDataModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Tentang AQUOS IT Solution</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-center mb-3">
                    <img src=" <?= base_url('assets/images/logo_aquos.png') ?>" width="150px">
                </div>
                <p class="text-center">Aquos IT Solution memberdayakan konvergensi media dengan produk dan solusi perangkat lunak untuk dunia pendidikan, industri, E-commerce, dan layanan terkait, TIK lainnya, untuk meningkatkan efesiensi dan profitabilitas perusahaan dan instansi pemerintah.</p>
            </div>
            <div class="modal-footer bg-light text-primary">
                <button class="btn btn-primary" type="button" data-dismiss="modal">
                    OK
                </button>
            </div>
        </div>
    </div>
</div>
<!-- akhir Tentang modal -->

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header bg-light text-primary">
                <h5 class="modal-title font-weight-bold" id="exampleModalLabel">Ready to Leave?</h5>
                <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body">
                Tekan tombol <strong>Logout</strong> jika anda ingin meninggalkan keluar/menutup aplikasi.
            </div>
            <div class="modal-footer bg-light text-primary">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">
                    Cancel
                </button>
                <a class="btn btn-danger" href="<?= base_url('logout/admin') ?>">Logout</a>
            </div>
        </div>
    </div>
</div>
<!-- akhir logout modal -->


<!-- Chain dropdown jurusan -> kelas -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.3.1/jquery.min.js" integrity="sha512-+NqPlbbtM1QqiK8ZAo4Yrj2c4lNQoGv8P79DPtKzj++l5jnN39rHA/xsqn8zE9l0uSoxaCdrOgFs6yjyfbBxSg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    $(document).ready(function() {

        $("#id_jurusan").change(function() {
            $("#id_kelas").val();
            $.ajax({
                type: "POST",
                url: "<?php echo base_url("index.php/listKelas"); ?>",
                data: {
                    id_jurusan: $("#id_jurusan").val()
                },
                dataType: "json",
                beforeSend: function(e) {
                    if (e && e.overrideMimeType) {
                        e.overrideMimeType("application/json;charset=UTF-8");
                    }
                },
                success: function(response) {
                    $("#id_kelas").html(response.list_kelas).show();
                },
                error: function(xhr, ajaxOptions, thrownError) {
                    alert(xhr.status + "\n" + xhr.responseText + "\n" + thrownError);
                }
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        $("table#dataTable").DataTable();
    });
</script>

<!-- Bootstrap core JavaScript-->
<script src="<?= base_url('assets/sbadmin/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/sbadmin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>

<!-- Core plugin JavaScript-->
<script src="<?= base_url('assets/sbadmin/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>

<!-- Custom scripts for all pages-->
<script src="<?= base_url('assets/sbadmin/js/sb-admin-2.min.js') ?>"></script>
<script src="<?= base_url('assets/tinymce/js/tinymce/tinymce.min.js') ?>"></script>
<script>
    // for (let i = 0; i < 100; i++) {
    tinymce.init({
        selector: 'textarea#wysiwyg',
        height: 500,
        plugins: 'preview importcss searchreplace autolink directionality code fullscreen table anchor advlist lists wordcount help',
        menubar: 'edit view format tools table help',
        toolbar: 'undo redo | bold italic underline strikethrough | fontfamily fontsize blocks | alignleft aligncenter alignright alignjustify | outdent indent |  numlist bullist | forecolor backcolor removeformat | fullscreen  preview',
        content_style: 'body { font-family:Helvetica,Arial,sans-serif; font-size:16px }'
    });
    // }
</script>
<!-- Page level plugins -->
<script src="<?= base_url('assets/sbadmin/vendor/chart.js/Chart.min.js') ?>"></script>

<!-- Page level custom scripts -->
<script src="<?= base_url('assets/sbadmin/js/demo/chart-area-demo.js') ?>"></script>
<script src="<?= base_url('assets/sbadmin/js/demo/chart-pie-demo.js') ?>"></script>

<!-- Data Table -->

<script src="<?= base_url('assets/sbadmin/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/sbadmin/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/sbadmin/js/demo/datatables-demo.js') ?>"></script>

<script src="<?= base_url('assets/bootstrap-select/dist/js/bootstrap-select.min.js') ?>"></script>
<script>
    $('.tambah-buku').selectpicker();
    $('.tambah-peminjam').selectpicker();
    $('.ubah-buku').selectpicker();
    $('.ubah-peminjam').selectpicker();
</script>

</body>

</html>