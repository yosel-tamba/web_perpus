<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.2/css/all.css" crossorigin="anonymous" />
    <link href="<?= base_url('assets/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet" type="text/css">

    <?php
    $about = $this->m_crud->get_data('id', 'about')->result();
    foreach ($about as $key) { ?>
        <link rel="icon" href="<?= base_url('assets/images/') . $key->logo ?>">
    <?php } ?>

    <title>Baca Buku <?= $book->judul ?> | <?= $key->nama ?></title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .pdf-container {
            max-width: 720px;
            margin: 20px auto;
            padding: 20px;
            background: #fff;
            border-radius: 10px;
            box-shadow: 0px 0px 20px rgba(0, 0, 0, 0.1);
        }

        canvas {
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .page-info-d {
            font-size: 1.1rem;
        }

        button {
            font-size: 1rem;
            padding: 10px 20px;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        @media (max-width: 768px) {
            .pdf-container {
                padding: 15px;
            }

            button {
                font-size: 0.9rem;
                padding: 8px 15px;
            }

            .page-info-d {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            button {
                width: 100%;
                margin-bottom: 10px;
            }

            .page-info-d {
                font-size: 0.9rem;
                margin-bottom: 15px;
            }
        }
    </style>
</head>

<body>
    <div class="pdf-container">
        <div class="container text-center">
            <canvas id="pdf-render" class="w-100 mt-1"></canvas>

            <div class="page-info-d mt-3">
                Halaman <input type="number" id="page-input" class="form-control d-inline-block w-auto" min="1" value="1"> dari <span id="page-count" class="fw-semibold"></span>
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

    <!-- Tambahkan skrip Anda di sini untuk PDF.js -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>

    <script>
        const url = 'http://localhost/web_perpus/assets/buku/<?= $book->file ?>';
        let pdfDoc = null,
            pageNum = 1,
            pageIsRendering = false,
            pageNumIsPending = null;
        const scale = 1.5,
            canvas = document.getElementById('pdf-render'),
            ctx = canvas.getContext('2d');

        // Render the page
        const renderPage = (num) => {
            pageIsRendering = true;

            // Get page
            pdfDoc.getPage(num).then(page => {
                const viewport = page.getViewport({
                    scale
                });
                canvas.height = viewport.height;
                canvas.width = viewport.width;

                const renderContext = {
                    canvasContext: ctx,
                    viewport
                };

                page.render(renderContext).promise.then(() => {
                    pageIsRendering = false;

                    if (pageNumIsPending !== null) {
                        renderPage(pageNumIsPending);
                        pageNumIsPending = null;
                    }
                });

                // Update page number and input field
                document.getElementById('page-num').textContent = num;
                document.getElementById('page-input').value = num;
            });
        };

        // Check for pages rendering
        const queueRenderPage = (num) => {
            if (pageIsRendering) {
                pageNumIsPending = num;
            } else {
                renderPage(num);
            }
        };

        // Show previous page
        const showPrevPage = () => {
            if (pageNum <= 1) return;
            pageNum--;
            queueRenderPage(pageNum);
            document.getElementById('page-input').value = pageNum; // Update input value
        };

        // Show next page
        const showNextPage = () => {
            if (pageNum >= pdfDoc.numPages) return;
            pageNum++;
            queueRenderPage(pageNum);
            document.getElementById('page-input').value = pageNum; // Update input value
        };

        // Automatically change page as user types the page number
        const onPageInputTyping = () => {
            const inputPageNum = parseInt(document.getElementById('page-input').value, 10);
            if (!isNaN(inputPageNum) && inputPageNum >= 1 && inputPageNum <= pdfDoc.numPages) {
                pageNum = inputPageNum;
                queueRenderPage(pageNum);
            }
        };

        // Get document
        pdfjsLib.getDocument(url).promise.then(pdfDoc_ => {
            pdfDoc = pdfDoc_;
            document.getElementById('page-count').textContent = pdfDoc.numPages;
            renderPage(pageNum);
        }).catch(err => {
            console.error(err);
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error';
            errorDiv.appendChild(document.createTextNode(err.message));
            document.body.insertBefore(errorDiv, canvas);
            document.querySelector('.pdf-container').style.display = 'none';
        });

        // Button event listeners
        document.getElementById('prev-page').addEventListener('click', showPrevPage);
        document.getElementById('next-page').addEventListener('click', showNextPage);
        document.getElementById('page-input').addEventListener('input', onPageInputTyping);

        // Disable certain key presses
        document.onkeydown = function(e) {
            if (e.key === 'F12' || e.key === 'U' && e.ctrlKey) {
                alert("Function Disabled!");
                return false;
            }
        };

        // Disable right-click
        document.oncontextmenu = function() {
            alert("Function Disabled!");
            return false;
        };
    </script>
</body>

</html>