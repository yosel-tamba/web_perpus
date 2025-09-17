<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" crossorigin="anonymous">
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">

    <?php $about = $this->m_crud->get_data('id', 'about')->result(); ?>
    <?php foreach ($about as $key) { ?>
        <link rel="icon" href="<?= base_url('assets/images/') . $key->logo ?>">
    <?php } ?>

    <title>Baca Buku <?= $book->judul ?> | <?= $key->nama ?></title>
</head>

<body class="bg-light">
    <div class="container mt-2 mb-2">
        <div class="card shadow-sm">
            <div class="card-body text-center">
                <canvas id="pdf-render" class="w-100 my-3"></canvas>
                <div class="page-info-d mt-3">
                    <div class="input-group justify-content-center">
                        <span class="input-group-text">Halaman</span>
                        <input type="number" id="page-input" class="form-control w-auto" style="max-width: 80px;" min="1" value="1">
                        <span class="input-group-text">dari</span>
                        <span id="page-count" class="input-group-text fw-semibold"></span>
                    </div>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-4">
                    <button class="btn btn-primary" id="prev-page">
                        <i class="fas fa-arrow-circle-left"></i> Back
                    </button>
                    <button class="btn btn-primary" id="next-page">
                        Next <i class="fas fa-arrow-circle-right"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
    <script>
        const file = atob("<?= base64_encode($book->file) ?>");
        const baseUrl = atob("aHR0cDovL2xvY2FsaG9zdC93ZWJfcGVycHVzL2Fzc2V0cy9idWt1Lw==");
        const url = baseUrl + file;
    </script>
    <script src="<?= base_url('assets/script.js'); ?>"></script>
</body>

</html>