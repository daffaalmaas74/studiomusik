<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

  <title>StudioMusik - Home</title>

  <!-- Additional CSS Files -->
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" type="text/css" href="<?= base_url('assets/css/font-awesome.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/templatemo-training-studio.css') ?>">

</head>

<body>

<!-- ***** Preloader Start ***** -->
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
<!-- ***** Preloader End ***** -->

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
        <li class="nav-item active">
          <a class="nav-link nav-large" href="<?= base_url('/') ?>">HOME</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-large" href="<?= base_url('studio') ?>">STUDIO & HARGA</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-large" href="<?= base_url('jadwal') ?>">JADWAL & KETERSEDIAAN</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-large" href="<?= base_url('pemesanan') ?>">PEMESANAN</a>
        </li>
        <li class="nav-item">
          <a class="nav-link nav-large" href="<?= base_url('kontak') ?>">KONTAK</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- ***** Main Banner Area Start ***** -->
<div class="main-banner" id="top">
  <div id="carouselBanner" class="carousel slide" data-ride="carousel" data-interval="5000">

    <ol class="carousel-indicators">
      <li data-target="#carouselBanner" data-slide-to="0" class="active"></li>
      <li data-target="#carouselBanner" data-slide-to="1"></li>
      <li data-target="#carouselBanner" data-slide-to="2"></li>
    </ol>

    <div class="carousel-inner">
      <div class="carousel-item active">
        <img src="<?= base_url('assets/carousel.jpg') ?>" class="d-block w-100" alt="Studio 3">
        <div class="carousel-caption d-none d-md-block">
          <h6>latihan jadi maksimal</h6>
          <h2>mudah bersama <em>studio kami</em></h2>
          <div class="main-button scroll-to-section">
            <a href="<?= base_url('pemesanan') ?>">Booking Sekarang</a>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <img src="<?= base_url('assets/carousel.jpg') ?>" class="d-block w-100" alt="Studio 3">
        <div class="carousel-caption d-none d-md-block">
          <h6>suara jernih, akustik mantap</h6>
          <h2>studio <em>siap pakai</em></h2>
          <div class="main-button scroll-to-section">
            <a href="#features">Lihat Studio</a>
          </div>
        </div>
      </div>
      <div class="carousel-item">
        <img src="<?= base_url('assets/carousel.jpg') ?>" class="d-block w-100" alt="Studio 3">
        <div class="carousel-caption d-none d-md-block">
          <h6>bawa band-mu</h6>
          <h2>jadwalkan <em>latihan</em> sekarang</h2>
          <div class="main-button scroll-to-section">
            <a href="<?= base_url('pemesanan') ?>">Booking Sekarang</a>
          </div>
        </div>
      </div>
    </div>

    <a class="carousel-control-prev" href="#carouselBanner" role="button" data-slide="prev">
      <span class="carousel-control-prev-icon" aria-hidden="true"></span>
      <span class="sr-only">Sebelumnya</span>
    </a>
    <a class="carousel-control-next" href="#carouselBanner" role="button" data-slide="next">
      <span class="carousel-control-next-icon" aria-hidden="true"></span>
      <span class="sr-only">Berikutnya</span>
    </a>
  </div>
</div>
<!-- ***** Main Banner Area End ***** -->

<!-- ***** Our Classes Start ***** -->
<section class="section" id="our-classes">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 offset-lg-3">
        <div class="section-heading">
          <h2>STUDIO <em>TERSEDIA</em></h2>
          <p>Kami menyediakan berbagai pilihan studio yang dirancang untuk memenuhi berbagai kebutuhan latihan</p>
        </div>
      </div>
    </div>

    <div class="row" id="tabs">
      <div class="col-lg-4">
        <ul>
          <?php foreach ($studio as $index => $item): ?>
            <li><a href="#tabs-<?= $index + 1 ?>"><?= strtoupper($item['nama_studio']) ?></a></li>
          <?php endforeach; ?>
          <div class="main-rounded-button">
            <a href="<?= base_url('studio') ?>">LIHAT SELENGKAPNYA</a>
          </div>
        </ul>
      </div>

      <div class="col-lg-8">
        <section class="tabs-content">
          <?php foreach ($studio as $index => $item): ?>
            <article id="tabs-<?= $index + 1 ?>">
              <img src="<?= base_url($item['gambar1']) ?>"alt="<?= esc($item['nama_studio']) ?>">
            </article>
          <?php endforeach; ?>
        </section>
      </div>
    </div>
  </div>
</section>
<!-- ***** Our Classes End ***** -->


<!-- ***** Footer Start ***** -->
<footer>
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <p>Copyright &copy; 2020 StudioMusik</p>
      </div>
    </div>
  </div>
</footer>

<!-- Scripts -->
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
