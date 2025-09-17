<!-- Begin Page Content -->
<!-- Katalog -->
<style>
  @media (max-width: 767px) {
    .carousel-inner .carousel-item>div {
      display: none;
    }

    .carousel-inner .carousel-item>div:first-child {
      display: block;
    }
  }

  .carousel-inner .carousel-item.active,
  .carousel-inner .carousel-item-next,
  .carousel-inner .carousel-item-prev {
    display: flex;
  }

  /* medium and up screens */
  @media (min-width: 768px) {

    .carousel-inner .carousel-item-end.active,
    .carousel-inner .carousel-item-next {
      transform: translateX(16.5%);
    }

    .carousel-inner .carousel-item-start.active,
    .carousel-inner .carousel-item-prev {
      transform: translateX(-16.4%);
    }
  }

  .carousel-inner .carousel-item-end,
  .carousel-inner .carousel-item-start {
    transform: translateX(0);
  }
</style>

<div class="card shadow-sm mt-4">
  <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
    <span>Catalog Terbaru</span>
  </div>
  <div class="card-body p-0">
    <div class="text-center my-3">
      <div class="row m-0 justify-content-center">
        <div id="recipeCarousel" class="carousel slide" data-bs-ride="carousel">
          <div class="carousel-inner rounded" role="listbox">
            <?php
            $no = 1;
            $firstDataFound = false;
            foreach ($catalog as $row) :
            ?>
              <div class="carousel-item <?= $firstDataFound == true ? '' : 'active' ?>">
                <div class="col-md-2 p-2">
                  <div class="card h-100">
                    <img src="<?= base_url('assets/images/sampul_buku/' . $row->gambar) ?>" class="img-fluid rounded-top shadow shadow-sm">
                    <div class="card-body bg-light p-0">
                    </div>
                    <div class="card-footer">
                      <a href="<?= base_url('katalog/buku/' . $row->id_buku); ?>" class="text-decoration-none text-dark">
                        <small class="fw-semibold" id="judul_buku_carousel<?= $no++ ?>">
                          <?= $row->judul; ?>
                        </small>
                        <script>
                          for (let i = 0; i < 10; i++) {
                            function limitCharactersBasedOnScreenSize() {
                              const contentDiv = document.getElementById('judul_buku_carousel' + (i + 1));
                              const screenWidth = window.innerWidth;
                              const maxCharacters = screenWidth < 768 ? 50 : 15;

                              let content = contentDiv.textContent.trim();
                              if (content.length > maxCharacters) {
                                content = content.substring(0, maxCharacters) + '...';
                                contentDiv.textContent = content;
                              }
                            }

                            // Call the function when the page loads
                            limitCharactersBasedOnScreenSize();

                            // Call the function whenever the window is resized
                            window.addEventListener('resize', limitCharactersBasedOnScreenSize);
                          }
                        </script>
                      </a>
                    </div>
                  </div>
                </div>
              </div>
              <?php $firstDataFound = true; ?>
            <?php endforeach ?>
          </div>
          <a class="carousel-control-prev w-auto" href="#recipeCarousel" role="button" data-bs-slide="prev">
            <span class="p-3 bg-black rounded-circle" aria-hidden="true"><i class="fa fa-arrow-left fs-2"></i></span>
          </a>
          <a class="carousel-control-next w-auto" href="#recipeCarousel" role="button" data-bs-slide="next">
            <span class="p-3 bg-black rounded-circle" aria-hidden="true"><i class="fa fa-arrow-right fs-2"></i></span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>


<script>
  let items = document.querySelectorAll('.carousel .carousel-item')

  items.forEach((el) => {
    const minPerSlide = 10
    let next = el.nextElementSibling
    for (var i = 1; i < minPerSlide; i++) {
      if (!next) {
        // wrap carousel by using first child
        next = items[0]
      }
      let cloneChild = next.cloneNode(true)
      el.appendChild(cloneChild.children[0])
      next = next.nextElementSibling
    }
  })
</script>
<!-- End Katalog -->

<!-- News -->
<div class="card shadow-sm mt-4">
  <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
    <span>Berita</span>
  </div>
  <div class="card-body" style="background-color:#dff9fb;">
    <div class="row row-cols-1 row-cols-md-3">
      <?php
      $no = 1;
      foreach ($news as $row) {
      ?>
        <div class="col-lg-4 mb-3">
          <div class="card shadow shadow-sm h-100">
            <img src="<?= base_url('assets/images/foto_berita/') . $row->gambar ?>" class="card-img-top w-100" alt="news" width="">
            <div class="card-body">
              <h5 class="card-title"><?= $row->judul; ?></h5>
              <p class="card-text">
                <?php
                $text = $row->isi;

                $words = explode(" ", $text);
                $limit = 10;
                $limitedWords = array_slice($words, 0, $limit);
                $limitedText = implode(" ", $limitedWords);

                echo $limitedText . '...';
                ?>
              </p>
              <a href="<?= base_url('berita/detail/' . $row->id); ?>" class="btn btn-primary">Lihat Selengkapnya</a>
            </div>
            <div class="card-footer">
              <small class="text-body-secondary"><?= date("d M Y H:i:s", strtotime($row->tanggal)); ?></small>
            </div>
          </div>
        </div>
      <?php } ?>
    </div>
    <!-- End News -->

    <!-- Youtube -->
    <div class="container-fluid mt-5">
      <div class="row">
        <?php
        $no = 1;
        foreach ($youtube as $row) {
        ?>
          <div class="col-lg-4 col-md-12 mb-3 d-flex justify-content-center">
            <iframe class="rounded" width="350" height="188" src="https://www.youtube.com/embed/<?= $row->link ?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" allowfullscreen></iframe>
          </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
<!-- End Youtube -->

<!-- Info -->
<div class="card shadow-sm mt-4 mb-5">
  <div class="card-header fw-bold d-sm-flex align-items-center justify-content-between">
    <span>Informasi Penting</span>
  </div>
  <div class="card-body">
    <div class="row">
      <?php
      $no = 1;
      foreach ($informasi as $row) {
      ?>
        <div class="col-md-4">
          <div class="nav-item mb-2">
            <a href="#" data-bs-toggle="modal" data-bs-target="#DetailDataModal<?= $row->id ?>" class="p-0 text-dark"><?= $row->judul ?></a>
          </div>
        </div>
      <?php } ?>
    </div>
  </div>
  <!-- modal info -->
  <?php
  $no = 1;
  foreach ($informasi as $row) {
  ?>
    <!-- Modal -->
    <div class="modal fade" id="DetailDataModal<?= $row->id ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <div class="modal-header">
            <h1 class="modal-title fs-5" id="exampleModalLabel"><?= $row->judul ?></h1>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body">
            <?= $row->isi ?>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
          </div>
        </div>
      </div>
    </div>
</div>
<?php } ?>
<!-- akhir modal info -->
<!-- End Info -->