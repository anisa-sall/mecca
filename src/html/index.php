<?php
// HARUS diletakkan di BARIS PERTAMA sebelum tag HTML apapun
session_start();
date_default_timezone_set('Asia/Jakarta');

// Set default values jika session belum ada
$_SESSION['username'] = $_SESSION['username'] ?? 'Administrator';
$_SESSION['role'] = $_SESSION['role'] ?? 'Admin';

include '../koneksi.php';
        
// Query untuk data statistik
$total_pendapatan = 0;
$total_transaksi_hari_ini = 0;
$transaksi_belum_lunas = 0;
$rata_rata_transaksi = 0;

// Hitung total pendapatan
$query_pendapatan = mysqli_query($conn, "SELECT SUM(total) as total_pendapatan FROM transaksi");
if($row = mysqli_fetch_assoc($query_pendapatan)) {
  $total_pendapatan = $row['total_pendapatan'];
}

// Hitung transaksi hari ini
$hari_ini = date('Y-m-d');
$query_transaksi_hari_ini = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE DATE(tanggaltransaksi) = '$hari_ini'");
if($row = mysqli_fetch_assoc($query_transaksi_hari_ini)) {
  $total_transaksi_hari_ini = $row['total'];
}

// Hitung transaksi belum lunas (DP < Total)
$query_belum_lunas = mysqli_query($conn, "SELECT COUNT(*) as total FROM transaksi WHERE dp < total");
if($row = mysqli_fetch_assoc($query_belum_lunas)) {
  $transaksi_belum_lunas = $row['total'];
}

// Hitung rata-rata transaksi
$query_rata_rata = mysqli_query($conn, "SELECT AVG(total) as rata_rata FROM transaksi");
if($row = mysqli_fetch_assoc($query_rata_rata)) {
  $rata_rata_transaksi = $row['rata_rata'];
}

// Ambil 5 transaksi terbaru
$query_transaksi_terbaru = mysqli_query($conn, 
  "SELECT t.idtransaksi, k.namakasir, c.namacustomer, t.nopolisi, t.tanggaltransaksi, t.dp, t.total, 
          CASE 
            WHEN t.dp = t.total THEN 'lunas'
            WHEN t.dp = 0 THEN 'belum bayar'
            WHEN t.dp < t.total THEN 'dp'
            ELSE 'lunas'
          END as status_pembayaran
   FROM transaksi t
   JOIN kasir k ON t.idkasir = k.idkasir
   JOIN customer c ON t.idcustomer = c.idcustomer
   ORDER BY t.tanggaltransaksi DESC 
   LIMIT 5");
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mecca - Dashboard</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Salaku.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <style>
    .card-hover:hover {
      transform: translateY(-5px);
      transition: all 0.3s ease;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }
    .summary-card {
      border-left: 4px solid;
      border-radius: 8px;
    }
    .summary-card.primary {
      border-left-color: #5D87FF;
    }
    .summary-card.success {
      border-left-color: #13DEB9;
    }
    .summary-card.warning {
      border-left-color: #FFAE1F;
    }
    .summary-card.danger {
      border-left-color: #FA896B;
    }
    .chart-container {
      position: relative;
      height: 300px;
    }
    .recent-transactions {
      max-height: 400px;
      overflow-y: auto;
    }
    .transaction-badge {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      border-radius: 8px;
    }
    .progress-thin {
      height: 6px;
    }
    .welcome-card {
      background: linear-gradient(135deg, #5D87FF 0%, #1E4DB7 100%);
      color: white;
      border-radius: 10px;
      overflow: hidden;
    }
    .welcome-text {
      position: relative;
      z-index: 2;
    }
    .welcome-pattern {
      position: absolute;
      top: 0;
      right: 0;
      height: 100%;
      opacity: 0.1;
      z-index: 1;
    }
    .status-badge {
      min-width: 80px;
      text-align: center;
    }
    .user-profile {
      display: flex;
      align-items: center;
      gap: 10px;
    }
    .user-info {
      display: flex;
      flex-direction: column;
    }
    .user-name {
      font-weight: 600;
      font-size: 14px;
    }
    .user-role {
      font-size: 12px;
      color: #6c757d;
    }
  </style>
</head>

<body>
  <!-- Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <!-- Sidebar scroll-->
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.php" class="text-nowrap logo-img">
            <img src="../assets/images/logos/MECCA.png" width="180" alt="" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <!-- Sidebar navigation-->
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link active" href="./index.php" aria-expanded="false">
                <span>
                  <i class="ti ti-layout-dashboard"></i>
                </span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Menu Utama</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-buttons.php" aria-expanded="false">
                <span>
                  <i class="ti ti-users"></i>
                </span>
                <span class="hide-menu">Customer</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-alerts.php" aria-expanded="false">
                <span>
                  <i class="ti ti-bike"></i>
                </span>
                <span class="hide-menu">Kendaraan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-card.php" aria-expanded="false">
                <span>
                  <i class="ti ti-settings"></i>
                </span>
                <span class="hide-menu">Part</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-kasir.php" aria-expanded="false">
                <span>
                  <i class="ti ti-printer"></i>
                </span>
                <span class="hide-menu">Kasir</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-transaksi.php" aria-expanded="false">
                <span>
                  <i class="ti ti-coin"></i>
                </span>
                <span class="hide-menu">Transaksi</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./logout.php" aria-expanded="false">
                <span>
                  <i class="ti ti-logout"></i>
                </span>
                <span class="hide-menu">Logout</span>
              </a>
            </li>
          </ul>
        </nav>
        <!-- End Sidebar navigation -->
      </div>
      <!-- End Sidebar scroll-->
    </aside>
    <!--  Sidebar End -->
    
    <!--  Main wrapper -->
    <div class="body-wrapper">
      <!--  Header Start -->
      <header class="app-header">
        <nav class="navbar navbar-expand-lg navbar-light">
          <ul class="navbar-nav">
            <li class="nav-item d-block d-xl-none">
              <a class="nav-link sidebartoggler nav-icon-hover" id="headerCollapse" href="javascript:void(0)">
                <i class="ti ti-menu-2"></i>
              </a>
            </li>
            <li class="nav-item">
              <a class="nav-link nav-icon-hover" href="javascript:void(0)">
                <i class="ti ti-bell-ringing"></i>
                <div class="notification bg-primary rounded-circle"></div>
              </a>
            </li>
          </ul>
          <div class="navbar-collapse justify-content-end px-0" id="navbarNav">
            <ul class="navbar-nav flex-row ms-auto align-items-center justify-content-end">
              <li class="nav-item dropdown">
                <a class="nav-link nav-icon-hover" href="javascript:void(0)" id="drop2" data-bs-toggle="dropdown"
                  aria-expanded="false">
                  <div class="user-profile">
                    <img src="../assets/images/profile/anisa.png" alt="" width="35" height="35" class="rounded-circle">
                    <div class="user-info d-none d-md-block">
                      <span class="user-name"><?= htmlspecialchars($_SESSION['username']) ?></span>
                    </div>
                  </div>
                </a>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-animate-up" aria-labelledby="drop2">
                  <div class="message-body">
                    <div class="d-flex align-items-center gap-3 dropdown-item">
                      <img src="../assets/images/profile/anisa.png" alt="" width="48" height="48" class="rounded-circle">
                      <div>
                        <h6 class="mb-0"><?= htmlspecialchars($_SESSION['username']) ?></h6>
                        <p class="mb-0 text-muted"><?= htmlspecialchars($_SESSION['role']) ?></p>
                      </div>
                    </div>
                    <hr class="dropdown-divider">
                    <a href="profile.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-user fs-6"></i>
                      <p class="mb-0 fs-3">Profil Saya</p>
                    </a>
                    <a href="settings.php" class="d-flex align-items-center gap-2 dropdown-item">
                      <i class="ti ti-settings fs-6"></i>
                      <p class="mb-0 fs-3">Pengaturan</p>
                    </a>
                    <a href="../html/logout.php" class="btn btn-outline-primary mx-3 mt-2 d-block">Logout</a>
                  </div>
                </div>
              </li>
            </ul>
          </div>
        </nav>
      </header>
      <!--  Header End -->
      
      <div class="container-fluid">
        <!-- Welcome Card -->
        <div class="row mb-4">
          <div class="col-12">
            <div class="card welcome-card mb-0">
              <div class="card-body p-4 position-relative">
                <img src="../assets/images/backgrounds/pattern.png" class="welcome-pattern">
                <div class="welcome-text">
                  <h3 class="text-white mb-3">Selamat Datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h3>
                  <p class="text-white mb-0">
                    Anda login sebagai <?php echo htmlspecialchars($_SESSION['role']); ?>.
                    Terakhir login: <?php echo date('d M Y H:i'); ?> WIB
                  </p>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Ringkasan Dashboard -->
        <div class="row">
          <div class="col-lg-3 col-md-6">
            <div class="card summary-card primary card-hover">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h6 class="fw-normal mb-2">Total Pendapatan</h6>
                    <h3 class="mb-0">Rp<?php echo number_format($total_pendapatan, 0, ',', '.'); ?></h3>
                    <span class="text-success fw-bold">+12%</span> dari bulan lalu
                  </div>
                  <div class="bg-primary-lighten rounded-2 p-3">
                    <i class="ti ti-coin fs-6 text-primary"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="card summary-card success card-hover">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h6 class="fw-normal mb-2">Transaksi Hari Ini</h6>
                    <h3 class="mb-0"><?php echo $total_transaksi_hari_ini; ?></h3>
                    <span class="text-success fw-bold">+5%</span> dari kemarin
                  </div>
                  <div class="bg-success-lighten rounded-2 p-3">
                    <i class="ti ti-receipt fs-6 text-success"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="card summary-card warning card-hover">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h6 class="fw-normal mb-2">Rata-rata Transaksi</h6>
                    <h3 class="mb-0">Rp<?php echo number_format($rata_rata_transaksi, 0, ',', '.'); ?></h3>
                    <span class="text-warning fw-bold">+8%</span> dari bulan lalu
                  </div>
                  <div class="bg-warning-lighten rounded-2 p-3">
                    <i class="ti ti-chart-bar fs-6 text-warning"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-md-6">
            <div class="card summary-card danger card-hover">
              <div class="card-body">
                <div class="d-flex align-items-center justify-content-between">
                  <div>
                    <h6 class="fw-normal mb-2">Belum Lunas</h6>
                    <h3 class="mb-0"><?php echo $transaksi_belum_lunas; ?></h3>
                    <span class="text-danger fw-bold">-2</span> dari kemarin
                  </div>
                  <div class="bg-danger-lighten rounded-2 p-3">
                    <i class="ti ti-alert-circle fs-6 text-danger"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Grafik dan Status Pembayaran -->
        <div class="row">
          <div class="col-lg-8 d-flex align-items-stretch">
            <div class="card w-100">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-4">
                  <h5 class="card-title fw-semibold">Statistik Pendapatan 7 Hari Terakhir</h5>
                  <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                      7 Hari Terakhir
                    </button>
                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                      <li><a class="dropdown-item" href="#">Hari Ini</a></li>
                      <li><a class="dropdown-item" href="#">7 Hari Terakhir</a></li>
                      <li><a class="dropdown-item" href="#">Bulan Ini</a></li>
                    </ul>
                  </div>
                </div>
                <div class="chart-container">
                  <div id="revenue-chart"></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-lg-4">
            <div class="card">
              <div class="card-body">
                <h5 class="card-title fw-semibold mb-4">Status Pembayaran</h5>
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <span>Lunas</span>
                    <span>70%</span>
                  </div>
                  <div class="progress progress-thin">
                    <div class="progress-bar bg-success" role="progressbar" style="width: 65%"></div>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <span>DP</span>
                    <span>25%</span>
                  </div>
                  <div class="progress progress-thin">
                    <div class="progress-bar bg-warning" role="progressbar" style="width: 25%"></div>
                  </div>
                </div>
                <div class="mb-3">
                  <div class="d-flex justify-content-between mb-1">
                    <span>Belum Bayar</span>
                    <span>5%</span>
                  </div>
                  <div class="progress progress-thin">
                    <div class="progress-bar bg-danger" role="progressbar" style="width: 10%"></div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        
        
        <!-- Footer -->
        <div class="py-6 px-6 text-center">
          <p class="mb-0 fs-4">Bengkel Mecca &copy; <?php echo date('Y'); ?> - Sistem Manajemen Bengkel</p>
        </div>
      </div>
    </div>
  </div>

  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/sidebarmenu.js"></script>
  <script src="../assets/js/app.min.js"></script>
  <script src="../assets/libs/apexcharts/dist/apexcharts.min.js"></script>
  <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
  
  <script>
    // Grafik Pendapatan 7 Hari Terakhir
    $(document).ready(function() {
      // Data untuk grafik (contoh data 7 hari terakhir)
      var revenueData = [1200000, 1850000, 1500000, 2100000, 1750000, 2300000, 1950000];
      var dateLabels = [];
      
      // Generate tanggal 7 hari terakhir
      for (var i = 6; i >= 0; i--) {
        var date = new Date();
        date.setDate(date.getDate() - i);
        dateLabels.push(date.toLocaleDateString('id-ID', {day: 'numeric', month: 'short'}));
      }
      
      var revenueChartOptions = {
        series: [{
          name: 'Pendapatan',
          data: revenueData
        }],
        chart: {
          type: 'area',
          height: 300,
          toolbar: {
            show: false
          },
          zoom: {
            enabled: false
          }
        },
        colors: ['#5D87FF'],
        dataLabels: {
          enabled: false
        },
        stroke: {
          curve: 'smooth',
          width: 2
        },
        fill: {
          type: 'gradient',
          gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.7,
            opacityTo: 0.3,
            stops: [0, 90, 100]
          }
        },
        xaxis: {
          categories: dateLabels,
        },
        yaxis: {
          labels: {
            formatter: function(value) {
              return 'Rp' + (value / 1000000).toFixed(1) + 'jt';
            }
          }
        },
        tooltip: {
          y: {
            formatter: function(val) {
              return 'Rp' + val.toLocaleString('id-ID');
            }
          }
        }
      };

      var revenueChart = new ApexCharts(document.querySelector("#revenue-chart"), revenueChartOptions);
      revenueChart.render();
    });
  </script>
</body>
</html>