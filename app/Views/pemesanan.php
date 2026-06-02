<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="">
  <meta name="author" content="">
  <link href="https://fonts.googleapis.com/css?family=Poppins:100,100i,200,200i,300,300i,400,400i,500,500i,600,600i,700,700i,800,800i,900,900i&display=swap" rel="stylesheet">

  <title>StudioMusik - Pemesanan</title>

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
          <li class="nav-item active"><a class="nav-link nav-large" href="<?= base_url('/pemesanan') ?>">PEMESANAN</a></li>
          <li class="nav-item"><a class="nav-link nav-large" href="<?= base_url('/kontak') ?>">KONTAK</a></li>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Form Pemesanan -->
  <section id="form-pemesanan" class="py-5 mt-5">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-lg-8">
          <h2 class="text-center mb-4">Form Pemesanan Studio</h2>

          <?php if (session()->getFlashdata('success')) : ?>
            <div class="alert alert-success">
              <?= session()->getFlashdata('success') ?>
            </div>
          <?php endif; ?>

          <form action="<?= base_url('pemesanan/proses') ?>" method="post">
            <div class="form-group">
              <label for="nama">Nama Band/Solo</label>
              <input type="text" class="form-control" id="nama" name="nama" required>
            </div>

            <div class="form-group">
              <label for="telepon">Nomor Telepon</label>
              <input type="tel" class="form-control" id="telepon" name="telepon" required>
            </div>

            <!-- bagian studio -->
            <div class="form-group">
              <label for="studio">Pilih Studio</label>
              <select class="form-control" id="studio" name="studio_id" required>
                <option value="" disabled selected>-- Pilih Studio --</option>
                <?php foreach ($studios as $studio): ?>
                  <option value="<?= $studio['id'] ?>"><?= $studio['nama_studio'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="tanggal">Tanggal Pemesanan</label>
              <?php $today = date('Y-m-d'); ?>
<input type="date" class="form-control" id="tanggal" name="tanggal" min="<?= $today ?>" required>

            </div>


            <div class="form-group">
              <label for="jamMulai">Jam Mulai</label>
              <select class="form-control" id="jamMulai" name="jamMulai" required>
                <option value="">-- Pilih Jam Mulai --</option>
                <?php for ($i = 8; $i <= 21; $i++) : ?>
                  <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>:00">
                    <?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>:00
                  </option>
                <?php endfor; ?>
              </select>
            </div>

            <div class="form-group">
              <label for="jamAkhir">Jam Akhir</label>
              <select class="form-control" id="jamAkhir" name="jamAkhir" required>
                <option value="">-- Pilih Jam Akhir --</option>
                <?php for ($i = 9; $i <= 22; $i++) : ?>
                  <option value="<?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>:00"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?>:00</option>
                <?php endfor; ?>
              </select>
            </div>

            <button type="submit" class="btn btn-primary btn-block mt-4">Sewa Sekarang</button>
          </form>
          <?php if (session()->getFlashdata('success')): ?>
  <div class="modal fade" id="successModal" tabindex="-1" role="dialog" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header bg-dark text-white">
          <h5 class="modal-title">Sukses</h5>
        </div>
        <div class="modal-body">
          <?= session()->getFlashdata('success') ?>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-dark" data-dismiss="modal">OK</button>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>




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
  <script>
    $(document).ready(function() {
      <?php if (session()->getFlashdata('success')): ?>
        $('#successModal').modal('show');
      <?php endif; ?>
    });
  </script>
<script>
$(document).ready(function () {
  let bookedRanges = [];

  function loadAvailableTimes() {
    const studio_id = $('#studio').val();
    const tanggal = $('#tanggal').val();

    if (!studio_id || !tanggal) return;

    const now = new Date();
    const todayStr = now.toISOString().split('T')[0]; // Format YYYY-MM-DD
    const isToday = tanggal === todayStr;
    const currentMinutes = now.getHours() * 60 + now.getMinutes();

    $.post("<?= base_url('pemesanan/get-available-times') ?>", {
      studio_id: studio_id,
      tanggal: tanggal
    }, function (data) {
      bookedRanges = data;

      $('#jamMulai option').each(function () {
        const val = $(this).val();
        if (!val) return;

        const jam = parseInt(val.split(':')[0]);
        const jamInMinutes = jam * 60;

        let isBlocked = false;

        // Cek apakah sudah dibooking
        bookedRanges.forEach(function (range) {
          if (jam >= range[0] && jam < range[1]) {
            isBlocked = true;
          }
        });

        // Cek apakah waktu sudah lewat (jika hari ini)
        if (isToday && jamInMinutes <= currentMinutes) {
          isBlocked = true;
        }

        $(this).toggle(!isBlocked);
      });

      $('#jamMulai').val("");
      $('#jamAkhir').empty().append('<option value="">-- Pilih Jam Akhir --</option>');
    }, 'json');
  }

  $('#studio, #tanggal').on('change', loadAvailableTimes);

  $('#jamMulai').on('change', function () {
    const startJam = parseInt($(this).val().split(':')[0]);
    const availableEndHours = [];

    for (let h = startJam + 1; h <= 22; h++) {
      let conflict = false;
      for (let [bookStart, bookEnd] of bookedRanges) {
        if (startJam < bookEnd && h > bookStart) {
          conflict = true;
          break;
        }
      }
      if (conflict) break;
      availableEndHours.push(h);
    }

    $('#jamAkhir').empty().append('<option value="">-- Pilih Jam Akhir --</option>');
    availableEndHours.forEach(function (h) {
      const val = `${String(h).padStart(2, '0')}:00`;
      $('#jamAkhir').append(`<option value="${val}">${val}</option>`);
    });
  });
});
</script>







</body>
</html>
