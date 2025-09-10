<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Profile - Admin</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="<?= base_url('assets/admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/admin/vendor/datatables/dataTables.bootstrap4.min.css') ?>" rel="stylesheet">
</head>

<body id="page-top">
<div id="wrapper">
  <!-- Sidebar -->
  <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">
        <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('admin/dashboard') ?>">
            <div class="sidebar-brand-icon rotate-n-15">
                <i class="fas fa-music"></i>
            </div>
            <div class="sidebar-brand-text mx-3">StudioMusik</div>
        </a>

        <hr class="sidebar-divider my-0">

        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin/permintaan_booking') ?>">
                <i class="fas fa-clock"></i>
                <span>Permintaan Booking</span></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin/jadwal_studio') ?>">
                <i class="fas fa-fw fa-table"></i>
                <span>Jadwal Studio</span></a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin/list_penyewa') ?>">
                <i class="fas fa-fw fa-table"></i>
                <span>List Penyewa</span></a>
        </li>

        <li class="nav-item">
            <a class="nav-link" href="<?= base_url('admin/manajemen_studio') ?>">
                <i class="fas fa-sliders-h"></i>
                <span>Manajemen Studio</span></a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
      <!-- Topbar -->
            <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                    <i class="fa fa-bars"></i>
                </button>

                <ul class="navbar-nav ml-auto">
                    <div class="topbar-divider d-none d-sm-block"></div>
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                           data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <span class="mr-2 text-gray-600 small"><?= session()->get('username') ?></span>
                            <img class="img-profile rounded-circle" src="<?= base_url('assets/admin/img/undraw_profile.svg') ?>">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in"
                             aria-labelledby="userDropdown">
                            <a class="dropdown-item active" href="<?= base_url('admin/profile') ?>">
                                <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                Profile
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="<?= base_url('admin/logout') ?>">
                                <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                Logout
                            </a>
                        </div>
                    </li>
                </ul>
            </nav>
<div class="container-fluid">
  <h1 class="h3 mb-4 text-gray-800">Profil Admin</h1>

  <div class="row">
    <div class="col-lg-6">
      <?php if (session()->getFlashdata('success')): ?>
        <script>
          $(document).ready(function() {
            $('#successModal').modal('show');
          });
        </script>
      <?php endif; ?>

      <form action="<?= base_url('admin/profile/update') ?>" method="post">
        <?= csrf_field() ?>
        <div class="form-group">
          <label for="username">Username Baru</label>
          <input type="text" name="username" class="form-control" value="<?= esc($admin['username']) ?>" required>
        </div>

        <div class="form-group">
          <label for="password">Password Baru (kosongkan jika tidak ingin diubah)</label>
          <input type="password" name="password" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Update Profil</button>
      </form>
    </div>
  </div>
</div>

<!-- Modal Sukses -->
<?php if (session()->getFlashdata('success')): ?>
<div class="modal fade" id="successModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-success text-white">
        <h5 class="modal-title">Berhasil</h5>
      </div>
      <div class="modal-body"><?= session()->getFlashdata('success') ?></div>
      <div class="modal-footer">
        <button class="btn btn-success" data-dismiss="modal">OK</button>
      </div>
    </div>
  </div>
</div>
<?php endif; ?>


      <!-- Footer -->
      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="text-center my-auto">
            <span>Copyright &copy; StudioMusik <?= date('Y') ?></span>
          </div>
        </div>
      </footer>
    </div>
  </div>
</div>

<!-- Modal Logout -->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Konfirmasi Logout</h5></div>
      <div class="modal-body">Klik "Logout" untuk keluar dari sesi Anda.</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <a class="btn btn-primary" href="<?= base_url('admin/logout') ?>">Logout</a>
      </div>
    </div>
  </div>
</div>

<!-- JS -->
<script src="<?= base_url('assets/admin/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/vendor/datatables/jquery.dataTables.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/vendor/datatables/dataTables.bootstrap4.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/js/sb-admin-2.min.js') ?>"></script>
<script>
  $(document).ready(function () {
    $('#dataTable').DataTable();
  });

  function setHapusUrl(url) {
    document.getElementById('btnKonfirmasiHapus').href = url;
  }
</script>

<!-- Modal JS Handler -->
<script>
  $(document).ready(function () {
    <?php if (session()->getFlashdata('success')): ?>
      $('#successModal').modal('show');
    <?php endif; ?>
  });
</script>

</body>
</html>
