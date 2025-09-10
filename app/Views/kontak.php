<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

  <title>Studio Musik - Kontak</title>

  <!-- CSS Files -->
  <link rel="stylesheet" href="<?= base_url('assets/css/bootstrap.min.css') ?>">
  <link rel="stylesheet" href="<?= base_url('assets/css/font-awesome.css') ?>">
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
      <a class="navbar-brand font-weight-bold" href="<?= base_url('/') ?>">
        <span style="color: #ed563b;">Studio</span><span class="text-dark">Musik</span>
      </a>
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="mainNavbar">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('/') ?>">HOME</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('/studio') ?>">STUDIO & HARGA</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('/jadwal') ?>">JADWAL & KETERSEDIAAN</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('/pemesanan') ?>">PEMESANAN</a></li>
          <li class="nav-item active"><a class="nav-link nav-large" href="<?= base_url('/kontak') ?>">KONTAK</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <section class="section" id="contact-us" style="background-color: #000; color: #fff;">
  <div class="container-fluid">
    <div class="row">
      <!-- Google Maps -->
      <div class="col-lg-6 col-md-6 col-xs-12">
        <div id="map">
          <iframe 
              src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3966.7858794345357!2d106.85554617480263!3d-6.159425393827752!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f5a3f42a5fe1%3A0xeb1d0788dea6bda2!2sJl.%20Melati%2C%20RW.2%2C%20Serdang%2C%20Kec.%20Kemayoran%2C%20Kota%20Jakarta%20Pusat%2C%20Daerah%20Khusus%20Ibukota%20Jakarta%2010650!5e0!3m2!1sid!2sid!4v1749815075772!5m2!1sid!2sid" 
              width="100%" 
              height="600px" 
              style="border:0;" 
              allowfullscreen="" 
              loading="lazy" 
              referrerpolicy="no-referrer-when-downgrade">
            </iframe>

        </div>
      </div>

      <!-- Contact Info (Read-Only) -->
      <div class="col-lg-6 col-md-6 col-xs-12">
        <div class="contact-form" style="padding: 40px;">
          <div class="row">
            <div class="col-md-6 col-sm-12">
              <div class="form-display">
                <label style="color: #ccc;">Nomor Telepon:</label>
                <p class="text-white">085694737918</p>
              </div>
            </div>
            <div class="col-md-12 col-sm-12">
              <div class="form-display">
                <label style="color: #ccc;">Email:</label>
                <p class="text-white">daffaalmaas74@gmail.com</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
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

  <!-- JS Scripts -->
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
