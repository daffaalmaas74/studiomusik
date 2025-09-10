<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Edit Studio - admin</title>
  <link href="<?= base_url('assets/admin/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/admin/css/sb-admin-2.min.css') ?>" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css?family=Nunito:200,400,700" rel="stylesheet">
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

        <li class="nav-item active">
            <a class="nav-link" href="<?= base_url('admin/manajemen_studio') ?>">
                <i class="fas fa-sliders-h"></i>
                <span>Manajemen Studio</span></a>
        </li>

        <hr class="sidebar-divider d-none d-md-block">

        <div class="text-center d-none d-md-inline">
            <button class="rounded-circle border-0" id="sidebarToggle"></button>
        </div>
    </ul>

  <!-- Content Wrapper -->
  <div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
      <!-- Topbar -->
      <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">
        <ul class="navbar-nav ml-auto">
          <li class="nav-item dropdown no-arrow">
            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
              <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= session()->get('username') ?></span>
              <img class="img-profile rounded-circle" src="<?= base_url('assets/admin/img/undraw_profile.svg') ?>">
            </a>
            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in">
              <a class="dropdown-item" href="<?= base_url('admin/profile') ?>"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile</a>
              <div class="dropdown-divider"></div>
              <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout</a>
            </div>
          </li>
        </ul>
      </nav>

      <!-- Page Content -->
      <div class="container-fluid">
        <div class="card shadow mb-4">
          <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Edit Studio</h6></div>
          <div class="card-body">
            <form action="<?= base_url('admin/edit_studio/' . $studio['id']) ?>" method="post" enctype="multipart/form-data">
              <?= csrf_field() ?>
              <div class="form-group">
                <label for="nama_studio">Nama Studio</label>
                <input type="text" class="form-control" id="nama_studio" name="nama_studio" value="<?= esc($studio['nama_studio']) ?>" required>
              </div>

              <div class="form-group">
                <label for="harga">Harga Studio</label>
                <input type="text" class="form-control" id="harga" name="harga" value="<?= number_format($studio['harga'], 0, ',', '.') ?>" required>
              </div>

              <?php for ($i = 1; $i <= 3; $i++): ?>
                <div class="form-group">
                  <label for="gambar<?= $i ?>">Gambar <?= $i ?></label>
                  <input type="file" class="form-control-file" id="gambar<?= $i ?>" name="gambar<?= $i ?>" accept="image/*">
                  <?php if (!empty($studio['gambar' . $i])): ?>
                    <small>Gambar saat ini: <?= $studio['gambar' . $i] ?></small>
                  <?php endif; ?>
                </div>
              <?php endfor; ?>

              <div class="form-group">
                <label for="spesifikasi">Spesifikasi</label>
                <textarea class="form-control" id="spesifikasi" name="spesifikasi" rows="4" required><?= esc($studio['spesifikasi']) ?></textarea>
              </div>

              <div class="form-group">
                <label for="status">Status</label>
                <select class="form-control" name="status" id="status" required>
                  <option value="aktif" <?= $studio['status'] === 'aktif' ? 'selected' : '' ?>>Aktif</option>
                  <option value="tidak_aktif" <?= $studio['status'] === 'tidak_aktif' ? 'selected' : '' ?>>Tidak Aktif</option>
                </select>
              </div>

              <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Footer -->
    <footer class="sticky-footer bg-white">
      <div class="container my-auto">
        <div class="text-center my-auto">
          <span>Copyright &copy; StudioMusik 2025</span>
        </div>
      </div>
    </footer>
  </div>
</div>

<!-- Logout Modal -->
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

<script src="<?= base_url('assets/admin/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/js/sb-admin-2.min.js') ?>"></script>
<script>
  document.getElementById('harga').addEventListener('input', function (e) {
    let value = this.value.replace(/\D/g, '');
    this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
  });
</script>

</body>
</html>
