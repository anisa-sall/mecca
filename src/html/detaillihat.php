<?php
include '../koneksi.php';

$idtransaksi = $_GET['idtransaksi'];

$queryTransaksi = mysqli_query($conn, "
    SELECT t.*, k.namakasir, c.namacustomer 
    FROM transaksi t 
    JOIN kasir k ON t.idkasir = k.idkasir 
    JOIN customer c ON t.idcustomer = c.idcustomer 
    WHERE t.idtransaksi = '$idtransaksi'
");

$transaksi = mysqli_fetch_assoc($queryTransaksi);

$queryDetail = mysqli_query($conn, "
    SELECT d.*, p.namaparts 
    FROM detailtransaksi d 
    JOIN part p ON d.partsnumber = p.partsnumber 
    WHERE d.idtransaksi = '$idtransaksi'
");
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mecca - Detail Transaksi</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <style>
    .form-control[readonly] {
        background-color: #f8f9fa;
    }

    .main-content {
        margin-left: 250px;
        padding: 30px;
    }

    @media (max-width: 992px) {
        .main-content {
            margin-left: 0;
            padding: 15px;
        }
    }
  </style>
</head>
<body>
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">

    <!-- Sidebar Start -->
    <aside class="left-sidebar">
      <div>
        <div class="brand-logo d-flex align-items-center justify-content-between">
          <a href="./index.php" class="text-nowrap logo-img">
            <img src="../assets/images/logos/MECCA.png" width="180" alt="Mecca Logo" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Home</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./index.php" aria-expanded="false">
                <span><i class="ti ti-layout-dashboard"></i></span>
                <span class="hide-menu">Dashboard</span>
              </a>
            </li>
            <li class="nav-small-cap">
              <i class="ti ti-dots nav-small-cap-icon fs-4"></i>
              <span class="hide-menu">Menu Utama</span>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-buttons.php" aria-expanded="false">
                <span><i class="ti ti-users"></i></span>
                <span class="hide-menu">Customer</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-alerts.php" aria-expanded="false">
                <span><i class="ti ti-bike"></i></span>
                <span class="hide-menu">Kendaraan</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-card.php" aria-expanded="false">
                <span><i class="ti ti-settings"></i></span>
                <span class="hide-menu">Part</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./ui-kasir.php" aria-expanded="false">
                <span><i class="ti ti-printer"></i></span>
                <span class="hide-menu">Kasir</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link active" href="./ui-transaksi.php" aria-expanded="false">
                <span><i class="ti ti-coin"></i></span>
                <span class="hide-menu">Transaksi</span>
              </a>
            </li>
            <li class="sidebar-item">
              <a class="sidebar-link" href="./logout.php" aria-expanded="false">
                <span><i class="ti ti-logout"></i></span>
                <span class="hide-menu">Logout</span>
              </a>
            </li>
          </ul>
        </nav>
      </div>
    </aside>
    <!-- Sidebar End -->

    <!-- Main Content Start -->
    <div class="main-content">
      <div class="container mt-4">
        <a href="ui-transaksi.php" class="btn btn-danger mb-3">Kembali</a>
        <h4 class="mb-4">DETAIL TRANSAKSI: <?= htmlspecialchars($transaksi['idtransaksi']) ?></h4>

        <form>
          <div class="row g-2 mb-2">
            <div class="col-md-4">
              <label>ID TRANSAKSI</label>
              <input type="text" class="form-control" readonly value="<?= htmlspecialchars($transaksi['idtransaksi']) ?>">
            </div>
            <div class="col-md-4">
              <label>NAMA KASIR</label>
              <input type="text" class="form-control" readonly value="<?= htmlspecialchars($transaksi['namakasir']) ?>">
            </div>
            <div class="col-md-4">
              <label>NAMA CUSTOMER</label>
              <input type="text" class="form-control" readonly value="<?= htmlspecialchars($transaksi['namacustomer']) ?>">
            </div>
          </div>

          <div class="row g-2 mb-2">
            <div class="col-md-4">
              <label>NO POLISI</label>
              <input type="text" class="form-control" readonly value="<?= htmlspecialchars($transaksi['nopolisi']) ?>">
            </div>
            <div class="col-md-4">
              <label>TANGGAL</label>
              <input type="text" class="form-control" readonly value="<?= date('d/m/Y', strtotime($transaksi['tanggaltransaksi'])) ?>">
            </div>
            <div class="col-md-2">
              <label>DP</label>
              <input type="text" class="form-control" readonly value="<?= number_format($transaksi['dp'], 0, ',', '.') ?>">
            </div>
            <div class="col-md-2">
              <label>TOTAL</label>
              <input type="text" class="form-control" readonly value="<?= number_format($transaksi['total'], 0, ',', '.') ?>">
            </div>
          </div>
        </form>

        <h5 class="mt-4 mb-3">TABEL DETAIL TRANSAKSI</h5>
        <a href="detailtambah.php?idtransaksi=<?= htmlspecialchars($transaksi['idtransaksi']) ?>" class="btn btn-success">Tambah</a>
        <a href="transaksicetak.php?idtransaksi=<?= htmlspecialchars($transaksi['idtransaksi']) ?>" class="btn btn-warning">Cetak</a>

        <table class="table table-bordered mt-3 text-center">
          <thead style="background: #cfe2ff;">
            <tr>
              <th>No</th>
              <th>Part Number</th>
              <th>Nama Part</th>
              <th>Qty</th>
              <th>Harga</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php 
            $totalHarga = 0;
            $no = 1;
            while ($row = mysqli_fetch_assoc($queryDetail)) :
              $subtotal = $row['harga']; // asumsikan harga sudah termasuk qty * harga_satuan
              $totalHarga += $subtotal;
            ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= htmlspecialchars($row['partsnumber']) ?></td>
              <td><?= htmlspecialchars($row['namaparts']) ?></td>
              <td><?= htmlspecialchars($row['qty']) ?></td>
              <td><?= number_format($subtotal, 0, ',', '.') ?></td>
              <td>
                <a href="detailubah.php?idtransaksi=<?= urlencode($idtransaksi) ?>&partsnumber=<?= urlencode($row['partsnumber']) ?>" class="btn btn-warning btn-sm">Ubah</a>
                <a href="detailhapus.php?idtransaksi=<?= urlencode($idtransaksi) ?>&partsnumber=<?= urlencode($row['partsnumber']) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus item ini?')">Hapus</a>
              </td>
            </tr>
            <?php endwhile; ?>
            <tr>
              <th colspan="4">TOTAL HARGA</th>
              <th colspan="2"><?= number_format($totalHarga, 0, ',', '.') ?></th>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
    <!-- Main Content End -->
  </div>
</body>
</html>
