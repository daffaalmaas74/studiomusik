<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Permintaan Booking - Admin</title>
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

        <li class="nav-item active">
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
                            <a class="dropdown-item" href="<?= base_url('admin/profile') ?>">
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
        <h1 class="h3 mb-4 text-gray-800">Permintaan Booking</h1>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
        <?php endif; ?>

        <div class="card shadow mb-4">
          <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">Data Booking</h6></div>
          <div class="card-body">
            <div class="table-responsive">
              <table class="table table-bordered" id="dataTable">
                <thead>
                  <tr>
                    <th>Nama Band/Solo</th>
                    <th>Nomor Telepon</th>
                    <th>Studio</th>
                    <th>Tanggal</th>
                    <th>Jam Mulai</th>
                    <th>Jam Akhir</th>
                    <th>Aksi</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($list as $row): ?>
                    <tr>
                      <td><?= esc($row['nama']) ?></td>
                      <td>
                        <a href="https://wa.me/<?= preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $row['no_telp'])) ?>" target="_blank">
                          <?= esc($row['no_telp']) ?>
                        </a>
                      </td>

                      <td><?= esc($row['nama_studio']) ?></td>
                      <td><?= esc($row['tanggal']) ?></td>
                      <td><?= esc(substr($row['jam_mulai'], 0, 5)) ?></td>
                      <td><?= esc(substr($row['jam_selesai'], 0, 5)) ?></td>
                      <td>
                        <div class="dropdown">
                          <button class="btn btn-sm btn-primary dropdown-toggle" type="button" data-toggle="dropdown">Aksi</button>
                          <div class="dropdown-menu">
                            <a class="dropdown-item text-success" href="#" data-toggle="modal" data-target="#setujuiBookingModal" onclick="setujuiBooking('<?= base_url('admin/booking/setujui/' . $row['id']) ?>')">Setujui</a>
                            <a class="dropdown-item text-danger" href="#" data-toggle="modal" data-target="#hapusBookingModal" onclick="hapusBooking('<?= base_url('admin/booking/hapus/' . $row['id']) ?>')">Hapus</a>
                          </div>
                        </div>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        </div>
      </div>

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

<!-- Modal Setujui Booking -->
<div class="modal fade" id="setujuiBookingModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Setujui Booking</h5></div>
      <div class="modal-body">Yakin ingin menyetujui booking ini?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <a id="btnKonfirmasiSetujui" class="btn btn-success" href="#">Setujui</a>
      </div>
    </div>
  </div>
</div>

<!-- Modal Hapus Booking -->
<div class="modal fade" id="hapusBookingModal" tabindex="-1" role="dialog">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header"><h5 class="modal-title">Hapus Booking</h5></div>
      <div class="modal-body">Yakin ingin menghapus booking ini?</div>
      <div class="modal-footer">
        <button class="btn btn-secondary" data-dismiss="modal">Batal</button>
        <a id="btnKonfirmasiHapus" class="btn btn-danger" href="#">Hapus</a>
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
  function setujuiBooking(url) {
    document.getElementById('btnKonfirmasiSetujui').href = url;
  }

  function hapusBooking(url) {
    document.getElementById('btnKonfirmasiHapus').href = url;
  }

  $(document).ready(function () {
    $('#dataTable').DataTable();
  });
</script>
</body>
</html>
