<?php
// public/index.php
require_once __DIR__.'/../app/Database.php';
require_once __DIR__.'/../includes/auth.php';
require_once __DIR__.'/../includes/csrf.php';
$title = "Dashboard";
require_login();

// base path relatif ke /public
$base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');

ob_start();
?>

<!-- Enhanced Navigation Header -->
<style>
.enhanced-navbar {
  background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
  box-shadow: 0 4px 15px rgba(0,0,0,0.1);
  border: none;
  padding: 15px 0;
  margin-bottom: 30px;
}
.navbar-brand { font-size: 1.8rem; font-weight: 700; color: white !important; text-shadow: 0 2px 4px rgba(0,0,0,0.2); }
.navbar-nav .nav-item { margin: 0 5px; }
.navbar-nav .nav-link {
  color: rgba(255,255,255,0.9) !important; font-weight: 500; padding: 10px 20px !important;
  border-radius: 25px; transition: all 0.3s ease; position: relative; overflow: hidden;
}
.navbar-nav .nav-link:hover { color: white !important; background: rgba(255,255,255,0.2); transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
.navbar-nav .nav-link.active { background: rgba(255,255,255,0.3); color: white !important; }
.navbar-nav .nav-link i { margin-right: 8px; }
.user-info { background: rgba(255,255,255,0.15); border-radius: 25px; padding: 8px 20px; margin-left: 15px; }
.user-info .badge { background: rgba(255,255,255,0.2); color: white; margin-right: 10px; }
.logout-btn {
  background: rgba(220, 53, 69, 0.2); color: white !important; border: 1px solid rgba(220, 53, 69, 0.3);
  padding: 8px 20px; border-radius: 20px; font-weight: 500; transition: all 0.3s ease;
}
.logout-btn:hover { background: #dc3545; border-color: #dc3545; color: white !important; transform: translateY(-2px); box-shadow: 0 4px 15px rgba(220, 53, 69, 0.3); }
@media (max-width: 991px) {
  .navbar-nav { text-align: center; margin-top: 15px; }
  .navbar-nav .nav-item { margin: 5px 0; }
  .user-info { margin: 15px 0; text-align: center; }
}
</style>

<nav class="navbar navbar-expand-lg enhanced-navbar fixed-top">
  <div class="container-fluid">
    <a class="navbar-brand" href="<?= $base ?>/index.php">
      <i class="fas fa-building me-2"></i>
      Koperasi
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" style="color: white;">
      <i class="fas fa-bars"></i>
    </button>

    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item">
          <a class="nav-link" href="<?= $base ?>/customers.php">
            <i class="fas fa-users"></i>Customer
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $base ?>/items.php">
            <i class="fas fa-box"></i>Item
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $base ?>/sales_new.php">
            <i class="fas fa-exchange-alt"></i>Transaksi
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="<?= $base ?>/users.php">
            <i class="fas fa-user-tie"></i>Petugas
          </a>
        </li>
      </ul>

      <div class="d-flex align-items-center">
        <div class="user-info d-flex align-items-center">
          <span class="badge">
            <i class="fas fa-user-shield me-1"></i>Administrator
          </span>
          <span class="text-white">(admin)</span>
        </div>
        <a href="<?= $base ?>/logout.php" class="logout-btn ms-3 text-decoration-none">
          <i class="fas fa-sign-out-alt me-1"></i>Logout
        </a>
      </div>
    </div>
  </div>
</nav>

<!-- Add padding top to compensate for fixed navbar -->
<div style="padding-top: 100px;"></div>

<!-- Hero Section -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card border-0 shadow-lg" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
      <div class="card-body text-white py-5">
        <div class="row align-items-center">
          <div class="col-md-8">
            <h1 class="display-4 fw-bold mb-3">
              <i class="fas fa-tachometer-alt me-3"></i>Dashboard
            </h1>
            <p class="lead mb-4">Selamat datang di Aplikasi Pengadaan Barang & Perlengkapan Rumah Tangga</p>
            <p class="mb-0 opacity-75">Kelola pengadaan barang dan perlengkapan rumah tangga dengan mudah dan efisien</p>
          </div>
          <div class="col-md-4 text-center">
            <i class="fas fa-boxes fa-5x opacity-50"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Stats Cards -->
<div class="row mb-4">
  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #28a745 !important;">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Total Pengadaan</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
          </div>
          <div class="col-auto">
            <i class="fas fa-shopping-cart fa-2x text-success"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #007bff !important;">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Dalam Proses</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
          </div>
          <div class="col-auto">
            <i class="fas fa-clock fa-2x text-primary"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #ffc107 !important;">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Menunggu Persetujuan</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
          </div>
          <div class="col-auto">
            <i class="fas fa-hourglass-half fa-2x text-warning"></i>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-xl-3 col-md-6 mb-4">
    <div class="card border-0 shadow-sm h-100" style="border-left: 4px solid #dc3545 !important;">
      <div class="card-body">
        <div class="row no-gutters align-items-center">
          <div class="col mr-2">
            <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Selesai</div>
            <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
          </div>
          <div class="col-auto">
            <i class="fas fa-check-circle fa-2x text-danger"></i>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Quick Actions -->
<div class="row mb-4">
  <div class="col-12">
    <div class="card border-0 shadow-sm">
      <div class="card-header bg-white border-bottom-0">
        <h5 class="card-title mb-0">
          <i class="fas fa-bolt text-warning me-2"></i>Aksi Cepat
        </h5>
      </div>
      <div class="card-body">
        <div class="row">
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="d-grid">
              <button class="btn btn-outline-primary btn-lg" style="border-radius: 10px;">
                <i class="fas fa-plus-circle mb-2 d-block fa-2x"></i>
                Pengadaan Baru
              </button>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="d-grid">
              <button class="btn btn-outline-success btn-lg" style="border-radius: 10px;">
                <i class="fas fa-list mb-2 d-block fa-2x"></i>
                Lihat Pengadaan
              </button>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="d-grid">
              <button class="btn btn-outline-info btn-lg" style="border-radius: 10px;">
                <i class="fas fa-chart-bar mb-2 d-block fa-2x"></i>
                Laporan
              </button>
            </div>
          </div>
          <div class="col-lg-3 col-md-6 mb-3">
            <div class="d-grid">
              <button class="btn btn-outline-warning btn-lg" style="border-radius: 10px;">
                <i class="fas fa-cog mb-2 d-block fa-2x"></i>
                Pengaturan
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Recent Activity & Information -->
<div class="row">
  <div class="col-lg-8 mb-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-white border-bottom-0">
        <h5 class="card-title mb-0">
          <i class="fas fa-history text-info me-2"></i>Aktivitas Terbaru
        </h5>
      </div>
      <div class="card-body">
        <div class="timeline">
          <div class="timeline-item">
            <div class="timeline-marker bg-primary"></div>
            <div class="timeline-content">
              <div class="text-muted small">Hari ini</div>
              <p class="mb-0">Selamat datang di sistem pengadaan barang. Mulai dengan membuat pengadaan baru atau melihat data yang sudah ada.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4 mb-4">
    <div class="card border-0 shadow-sm h-100">
      <div class="card-header bg-white border-bottom-0">
        <h5 class="card-title mb-0">
          <i class="fas fa-info-circle text-success me-2"></i>Informasi Sistem
        </h5>
      </div>
      <div class="card-body">
        <div class="list-group list-group-flush">
          <div class="list-group-item border-0 px-0">
            <div class="d-flex justify-content-between">
              <span class="text-muted">Status Sistem</span>
              <span class="badge bg-success">Aktif</span>
            </div>
          </div>
          <div class="list-group-item border-0 px-0">
            <div class="d-flex justify-content-between">
              <span class="text-muted">Versi Aplikasi</span>
              <span class="fw-bold">1.0.0</span>
            </div>
          </div>
          <div class="list-group-item border-0 px-0">
            <div class="d-flex justify-content-between">
              <span class="text-muted">Terakhir Update</span>
              <span class="fw-bold"><?php echo date('d/m/Y'); ?></span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<style>
/* Custom Styles untuk Timeline */
.timeline { position: relative; padding-left: 30px; }
.timeline-item { position: relative; margin-bottom: 20px; }
.timeline-marker { position: absolute; left: -38px; top: 5px; width: 12px; height: 12px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 0 2px #007bff; }
.timeline::before { content: ''; position: absolute; left: -32px; top: 10px; bottom: 10px; width: 2px; background: #e9ecef; }
/* Custom hover effects */
.btn-outline-primary:hover, .btn-outline-success:hover, .btn-outline-info:hover, .btn-outline-warning:hover {
  transform: translateY(-2px); box-shadow: 0 4px 15px rgba(0,0,0,0.1); transition: all 0.3s ease;
}
/* Card hover effects */
.card:hover { transform: translateY(-2px); transition: all 0.3s ease; }
.card { transition: all 0.3s ease; }
/* Responsive */
@media (max-width: 768px) { .display-4 { font-size: 2rem; } .fa-5x { font-size: 3rem; } }
</style>

<?php
$content = ob_get_clean();
require __DIR__.'/../includes/layout.php';
