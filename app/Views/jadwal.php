<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

  <title>StudioMusik - Jadwal&Ketersediaan</title>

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
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('studio') ?>">STUDIO & HARGA</a></li>
          <li class="nav-item active"><a class="nav-link nav-large" href="<?= base_url('jadwal') ?>">JADWAL & KETERSEDIAAN</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('pemesanan') ?>">PEMESANAN</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('kontak') ?>">KONTAK</a></li>
        </ul>
      </div>
    </div>
  </nav>

 <section class="container-fluid mt-4" style="padding-top: 120px;">
  <form method="get" action="<?= base_url('jadwal') ?>" class="mb-4">
    <div class="form-row justify-content-center">
      <div class="col-md-3 mb-2">
        <select class="form-control" name="studio">
          <?php foreach ($studios as $studio): ?>
            <option value="<?= $studio['id'] ?>" <?= $studio['id'] == $selectedStudioId ? 'selected' : '' ?>>
              <?= esc($studio['nama_studio']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="col-md-3 mb-2">
        <input type="date" class="form-control" name="tanggal" value="<?= esc($selectedDate) ?>">
      </div>
      <div class="col-md-2 mb-2">
        <button type="submit" class="btn btn-primary btn-block">Lihat Jadwal</button>
      </div>
    </div>
  </form>

  <?php if ($selectedDate): ?>
    <h4 class="text-center mb-2">
      Jadwal Studio: <strong><?= esc($selectedStudioName) ?></strong><br>
      Tanggal: <strong><?= date('d-m-Y', strtotime($selectedDate)) ?></strong> (08:00 - 22:00)
    </h4>
  <?php endif; ?>

  <div class="table-responsive mt-4">
    <?php if (empty($jadwal)): ?>
      <p class="text-center text-muted mt-3">Tidak ada jadwal untuk tanggal ini.</p>
    <?php else: ?>
      <table class="calendar-table table table-bordered">
        <thead class="table-dark text-center align-middle">
          <tr>
            <th class="time-col">Jam</th>
            <th class="text-center"><?= date('l, d-m-Y', strtotime($selectedDate)) ?></th>
          </tr>
        </thead>
        <tbody>
          <?php for ($hour = 8; $hour <= 21; $hour++): ?>
            <?php
              $jam = str_pad($hour, 2, "0", STR_PAD_LEFT) . ":00";
              $event = '';

              foreach ($jadwal as $item) {
                  $jamMulaiInt = intval(substr($item['jam_mulai'], 0, 2));
                  $jamAkhirInt = intval(substr($item['jam_selesai'], 0, 2));
                  $jamInt = intval($hour);

                  if ($jamInt >= $jamMulaiInt && $jamInt < $jamAkhirInt) {
                      if ($item['status'] === 'request') {
                          $event = "<span class='text-warning font-italic'>Sedang diproses</span>";
                      } else {
                          $event = esc($item['nama']);
                      }
                      break;
                  }
              }
            ?>
            <tr>
              <td><?= $jam ?></td>
              <td><div class="event-cell"><?= $event ?></div></td>
            </tr>
          <?php endfor; ?>
        </tbody>
      </table>
    <?php endif; ?>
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
