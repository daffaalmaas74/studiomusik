<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

  <title>StudioMusik - Studio & Harga</title>

  <!-- CSS Files -->
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/font-awesome.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-training-studio.css') ?>">
</head>

<body>

  <!-- Preloader -->
  <div id="js-preloader" class="js-preloader">
    <div class="preloader-inner">
      <span class="dot"></span>
      <div class="dots">
        <span></span>
        <span></span>
        <span></span>
      </div>
    </div>
  </div>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light bg-white fixed-top shadow-sm">
    <div class="container-fluid px-0">
      <a class="navbar-brand font-weight-bold" href="#">
        <span style="color: #ed563b;">Studio</span><span class="text-dark">Musik</span>
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar"
        aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('/') ?>">HOME</a></li>
          <li class="nav-item active"><a class="nav-link nav-large" href="<?= base_url('studio') ?>">STUDIO & HARGA</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('jadwal') ?>">JADWAL & KETERSEDIAAN</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('pemesanan') ?>">PEMESANAN</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('kontak') ?>">KONTAK</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Studio Kami -->
  <!-- Studio Kami -->
    <section class="section" id="studio-kami">
      <div class="container">
        <div class="row">
          <div class="col-lg-6 offset-lg-3">
            <div class="section-heading">
              <h2>STUDIO <em>KAMI</em></h2>
              <p>Kami menyediakan berbagai pilihan studio yang dirancang untuk memenuhi berbagai kebutuhan latihan musik anda</p>
            </div>
          </div>
        </div>

        <?php foreach ($studio as $index => $item): ?>
          <div class="row align-items-center studio-block mb-5 <?= $index % 2 != 0 ? 'flex-row-reverse' : '' ?>">
            <div class="col-lg-6">
              <h4><?= esc(strtoupper($item['nama_studio'])) ?></h4>
              <h4>Rp.<?= number_format($item['harga'], 0, ',', '.') ?>/Jam</h4>
              <p><?= nl2br(esc($item['spesifikasi'])) ?></p>
            </div>
            <div class="col-lg-6">
              <div id="carouselStudio<?= $index ?>" class="carousel slide" data-ride="carousel">
                <div class="carousel-inner">
                  <?php
                    $gambarList = ['gambar1', 'gambar2', 'gambar3'];
                    $first = true;
                    foreach ($gambarList as $gambarKey):
                      if (!empty($item[$gambarKey])):
                  ?>
                    <div class="carousel-item <?= $first ? 'active' : '' ?>">
                      <img src="<?= base_url($item[$gambarKey]) ?>" class="d-block w-100 img-fluid rounded" alt="<?= esc($item['nama_studio']) ?>">
                    </div>
                  <?php
                      $first = false;
                      endif;
                    endforeach;
                  ?>
                </div>
                <a class="carousel-control-prev" href="#carouselStudio<?= $index ?>" role="button" data-slide="prev">
                  <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                  <span class="sr-only">Previous</span>
                </a>
                <a class="carousel-control-next" href="#carouselStudio<?= $index ?>" role="button" data-slide="next">
                  <span class="carousel-control-next-icon" aria-hidden="true"></span>
                  <span class="sr-only">Next</span>
                </a>
              </div>
            </div>

          </div>
        <?php endforeach; ?>
      </div>
    </section>


  <!-- Footer -->
  <footer>
    <div class="container">
      <div class="row">
        <div class="col-lg-12">
          <p>Copyright &copy; 2020 StudioMusik</p>
        </div>
      </div>
    </div>
  </footer>

  <!-- JS Files -->
  <script src="<?= base_url('assets/js/jquery-2.1.0.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/popper.js') ?>"></script>
  <script src="<?= base_url('assets/js/bootstrap.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/scrollreveal.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/waypoints.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/jquery.counterup.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/imgfix.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/mixitup.js') ?>"></script>
  <script src="<?= base_url('assets/js/accordions.js') ?>"></script>
  <script src="<?= base_url('assets/js/custom.js') ?>"></script>
</body>
</html>
