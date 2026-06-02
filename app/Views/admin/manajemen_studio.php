<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Manajemen Studio - admin</title>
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
                <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3"><i class="fa fa-bars"></i></button>
                <ul class="navbar-nav ml-auto">
                    <div class="topbar-divider d-none d-sm-block"></div>
                    <li class="nav-item dropdown no-arrow">
                        <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                            <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?= session()->get('username') ?></span>
                            <img class="img-profile rounded-circle" src="<?= base_url('assets/admin/img/undraw_profile.svg') ?>">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                            <a class="dropdown-item" href="<?= base_url('admin/profile') ?>"><i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i> Profile</a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal"><i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i> Logout</a>
                        </div>
                    </li>
                </ul>
            </nav>

            <!-- Main Content -->
            <div class="container-fluid">
                <div class="card shadow mb-4">
                    <div class="card-header py-3 d-flex justify-content-between align-items-center">
                        <h6 class="m-0 font-weight-bold text-primary">Daftar Studio</h6>
                        <a href="<?= base_url('admin/tambah_studio') ?>" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus"></i> Tambah Studio
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
                        <?php endif; ?>

                        <!-- List -->
                        <div class="row">
  <?php foreach ($studioList as $studio): ?>
    <div class="col-md-6 mb-4">
      <div class="card shadow">
        <div class="card-body">
          <h5 class="card-title">
            <?= esc($studio['nama_studio']) ?>
            <span class="badge badge-<?= $studio['status'] === 'aktif' ? 'success' : 'danger' ?> ml-2">
              <?= ucfirst($studio['status']) ?>
            </span>
          </h5>

          <p class="mb-2">
            <strong>Harga:</strong> Rp <?= number_format($studio['harga'], 0, ',', '.') ?>
          </p>

          <div class="mb-2">
            <strong>Spesifikasi:</strong>
            <p><?= nl2br(esc($studio['spesifikasi'])) ?></p>
          </div>

          <div class="d-flex mb-3">
            <?php for ($i = 1; $i <= 3; $i++): ?>
              <?php if (!empty($studio["gambar$i"])): ?>
                <img src="<?= base_url($studio["gambar$i"]) ?>" class="img-thumbnail mr-2 preview-img" style="width: 80px; height: 80px; object-fit: cover; cursor: pointer;" data-toggle="modal" data-target="#previewModal" data-img="<?= base_url($studio["gambar$i"]) ?>">
              <?php endif; ?>
            <?php endfor; ?>
          </div>

          <div class="d-flex justify-content-end">
            <a href="<?= base_url('admin/edit_studio/' . $studio['id']) ?>" class="btn btn-warning btn-sm mr-2">
              <i class="fas fa-edit"></i> Edit
            </a>
            <button class="btn btn-danger btn-sm" data-toggle="modal" data-target="#hapusModal"
              onclick="setHapusUrl('<?= base_url('admin/manajemen_studio/hapus/' . $studio['id']) ?>')">
              <i class="fas fa-trash"></i> Hapus
            </button>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>


                    </div>
                </div>
            </div>

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; StudioMusik 2025</span>
                    </div>
                </div>
            </footer>

        </div>
    </div>
</div>

<!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="logoutLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Konfirmasi Logout</h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">Klik "Logout" di bawah ini untuk keluar dari sesi Anda saat ini.</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" type="button" data-dismiss="modal">Batal</button>
        <a class="btn btn-primary" href="<?= base_url('admin/logout') ?>">Logout</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hapus -->
<div class="modal fade" id="hapusModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Konfirmasi Hapus Studio</h5>
      </div>
      <div class="modal-body">
        Yakin ingin menghapus studio ini? Data tidak akan dihapus permanen, hanya ditandai sebagai terhapus.
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <a id="btnKonfirmasiHapus" href="#" class="btn btn-danger">Ya, Hapus</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Preview Gambar -->
<div class="modal fade" id="previewModal" tabindex="-1" role="dialog" aria-labelledby="previewModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content">
      <div class="modal-body text-center p-0">
        <img src="" id="modalPreviewImg" class="img-fluid" style="max-height: 80vh; width: auto;">
      </div>
    </div>
  </div>
</div>



<script src="<?= base_url('assets/admin/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/admin/js/sb-admin-2.min.js') ?>"></script>

<script>
  function setHapusUrl(url) {
    document.getElementById('btnKonfirmasiHapus').href = url;
  }
</script>

<script>
  // Preview gambar saat diklik
  $(document).on('click', '.preview-img', function () {
    var src = $(this).data('img');
    $('#modalPreviewImg').attr('src', src);
  });
</script>


</body>
</html>
