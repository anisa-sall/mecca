<?php
include '../koneksi.php';

$idtransaksi = $_GET['idtransaksi'];
$partsnumber = $_GET['partsnumber'];

// Ambil data transaksi utama
$queryTransaksi = mysqli_query($conn, "
    SELECT t.*, k.namakasir, c.namacustomer 
    FROM transaksi t 
    JOIN kasir k ON t.idkasir = k.idkasir 
    JOIN customer c ON t.idcustomer = c.idcustomer 
    WHERE t.idtransaksi = '$idtransaksi'
");
$transaksi = mysqli_fetch_assoc($queryTransaksi);

// Ambil data detail transaksi yang akan diubah
$queryDetail = mysqli_query($conn, "
    SELECT d.*, p.namaparts, p.hargasatuan 
    FROM detailtransaksi d 
    JOIN part p ON d.partsnumber = p.partsnumber 
    WHERE d.idtransaksi = '$idtransaksi' AND d.partsnumber = '$partsnumber'
");
$data = mysqli_fetch_assoc($queryDetail);

// Proses saat form disubmit
if (isset($_POST['submit'])) {
    $qty = intval($_POST['qty']);
    $hargasatuan = intval($_POST['hargasatuan']);
    $subtotal = $qty * $hargasatuan;

    // Update detail transaksi
    $update = mysqli_query($conn, "
        UPDATE detailtransaksi 
        SET qty = '$qty', harga = '$subtotal' 
        WHERE idtransaksi = '$idtransaksi' AND partsnumber = '$partsnumber'
    ");

    if ($update) {
        // Hitung ulang total transaksi utama
        $totalQuery = mysqli_query($conn, "
            SELECT SUM(harga) as totalharga FROM detailtransaksi WHERE idtransaksi = '$idtransaksi'
        ");
        $totalData = mysqli_fetch_assoc($totalQuery);
        $totalHarga = $totalData['totalharga'] ?? 0;

        // Update total di tabel transaksi
        mysqli_query($conn, "
            UPDATE transaksi SET total = '$totalHarga' WHERE idtransaksi = '$idtransaksi'
        ");

        echo "<script>alert('Data berhasil diperbarui!'); window.location='detaillihat.php?idtransaksi=$idtransaksi';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal mengubah data.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Mecca-Ubah Detail Transaksi</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <style>
    .container {
      margin: 40px auto;
      max-width: 700px;
    }
    .form-control[readonly] {
      background-color: #f0f0f0;
    }
    /* tambahan agar konten tidak tertutup sidebar */
    .body-wrapper {
      margin-left: 260px;
      padding: 30px;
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

    <!-- Konten utama -->
    <div class="body-wrapper">
      <div class="container">
        <h3>Form Detail Transaksi : <?= htmlspecialchars($idtransaksi) ?></h3>

        <!-- Form Transaksi Utama -->
        <form>
          <div class="row g-2 mb-3">
            <div class="col-md-4">
              <label>ID Transaksi</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($transaksi['idtransaksi']) ?>" readonly>
            </div>
            <div class="col-md-4">
              <label>Nama Kasir</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($transaksi['namakasir']) ?>" readonly>
            </div>
            <div class="col-md-4">
              <label>Nama Customer</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($transaksi['namacustomer']) ?>" readonly>
            </div>
          </div>

          <div class="row g-2 mb-4">
            <div class="col-md-4">
              <label>No Polisi</label>
              <input type="text" class="form-control" value="<?= htmlspecialchars($transaksi['nopolisi']) ?>" readonly>
            </div>
            <div class="col-md-4">
              <label>Tanggal</label>
              <input type="text" class="form-control" value="<?= date('d/m/Y', strtotime($transaksi['tanggaltransaksi'])) ?>" readonly>
            </div>
            <div class="col-md-2">
              <label>DP</label>
              <input type="text" class="form-control" value="<?= number_format($transaksi['dp'], 0, ',', '.') ?>" readonly>
            </div>
            <div class="col-md-2">
              <label>Total</label>
              <input type="text" class="form-control" value="<?= number_format($transaksi['total'], 0, ',', '.') ?>" readonly>
            </div>
          </div>
        </form>

        <!-- Form Ubah Detail -->
        <h3>Ubah Detail Transaksi</h3>
        <form method="POST">
          <div class="mb-3">
            <label>Part Number</label>
            <input type="text" name="partsnumber" class="form-control" value="<?= htmlspecialchars($data['partsnumber']) ?>" readonly>
          </div>
          <div class="mb-3">
            <label>Nama Part</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['namaparts']) ?>" readonly>
          </div>
          <div class="mb-3">
            <label>Qty</label>
            <input type="number" name="qty" class="form-control" value="<?= htmlspecialchars($data['qty']) ?>" min="1" required>
          </div>
          <div class="mb-3">
            <label>Harga Satuan</label>
            <input type="text" name="hargasatuan" class="form-control" value="<?= htmlspecialchars($data['hargasatuan']) ?>" readonly>
          </div>

          <button type="submit" name="submit" class="btn btn-primary">Simpan</button>
          <a href="detaillihat.php?idtransaksi=<?= htmlspecialchars($idtransaksi) ?>" class="btn btn-secondary">Kembali</a>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
