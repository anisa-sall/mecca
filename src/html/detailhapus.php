<?php
include '../koneksi.php';

// Ambil parameter dari GET
if (isset($_GET['idtransaksi']) && isset($_GET['partsnumber'])) {
    $idtransaksi = mysqli_real_escape_string($conn, $_GET['idtransaksi']);
    $partsnumber = mysqli_real_escape_string($conn, $_GET['partsnumber']);
    
    // Ambil detail data untuk ditampilkan sebelum hapus
    $queryDetail = mysqli_query($conn, "
        SELECT d.*, p.namaparts 
        FROM detailtransaksi d 
        JOIN part p ON d.partsnumber = p.partsnumber 
        WHERE d.idtransaksi = '$idtransaksi' AND d.partsnumber = '$partsnumber'
    ");
    $detail = mysqli_fetch_assoc($queryDetail);

    if (!$detail) {
        die("Data detail tidak ditemukan.");
    }
} else {
    die("Parameter idtransaksi atau partsnumber tidak valid.");
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Debug, cek POST jalan
    // echo "Memulai proses hapus...";

    $deleteQuery = "DELETE FROM detailtransaksi WHERE idtransaksi = '$idtransaksi' AND partsnumber = '$partsnumber' LIMIT 1";
    $deleteResult = mysqli_query($conn, $deleteQuery);

    if (!$deleteResult) {
        $error = "Gagal menghapus detail: " . mysqli_error($conn);
    } else {
        // Hitung ulang total setelah hapus
        $sumQuery = "SELECT SUM(qty * harga) AS total FROM detailtransaksi WHERE idtransaksi = '$idtransaksi'";
        $sumResult = mysqli_query($conn, $sumQuery);

        if (!$sumResult) {
            $error = "Error menghitung total baru: " . mysqli_error($conn);
        } else {
            $row = mysqli_fetch_assoc($sumResult);
            $totalBaru = $row['total'] ?? 0;

            // Update total di tabel transaksi
            $updateQuery = "UPDATE transaksi SET total = '$totalBaru' WHERE idtransaksi = '$idtransaksi'";
            $updateResult = mysqli_query($conn, $updateQuery);

            if (!$updateResult) {
                $error = "Error update total transaksi: " . mysqli_error($conn);
            } else {
                // Redirect ke halaman lihat detail transaksi
                header("Location: detaillihat.php?idtransaksi=" . urlencode($idtransaksi));
                exit;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Hapus Detail Transaksi</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <style>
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
            <img src="../assets/images/logos/MECCA.png" width="180" alt="Logo Mecca" />
          </a>
          <div class="close-btn d-xl-none d-block sidebartoggler cursor-pointer" id="sidebarCollapse">
            <i class="ti ti-x fs-8"></i>
          </div>
        </div>
        <nav class="sidebar-nav scroll-sidebar" data-simplebar="">
          <ul id="sidebarnav">
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Home</span></li>
            <li class="sidebar-item"><a class="sidebar-link" href="./index.php"><i class="ti ti-layout-dashboard"></i><span class="hide-menu">Dashboard</span></a></li>
            <li class="nav-small-cap"><i class="ti ti-dots nav-small-cap-icon fs-4"></i><span class="hide-menu">Menu Utama</span></li>
            <li class="sidebar-item"><a class="sidebar-link" href="./ui-buttons.php"><i class="ti ti-users"></i><span class="hide-menu">Customer</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="./ui-alerts.php"><i class="ti ti-bike"></i><span class="hide-menu">Kendaraan</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="./ui-card.php"><i class="ti ti-settings"></i><span class="hide-menu">Part</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="./ui-kasir.php"><i class="ti ti-printer"></i><span class="hide-menu">Kasir</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link active" href="./ui-transaksi.php"><i class="ti ti-coin"></i><span class="hide-menu">Transaksi</span></a></li>
            <li class="sidebar-item"><a class="sidebar-link" href="./logout.php"><i class="ti ti-logout"></i><span class="hide-menu">Logout</span></a></li>
          </ul>
        </nav>
      </div>
    </aside>
    <!-- Sidebar End -->

    <!-- Main Content Start -->
    <div class="main-content">
      <div class="container mt-4">
        <a href="detaillihat.php?idtransaksi=<?= urlencode($idtransaksi) ?>" class="btn btn-secondary mb-3">Kembali</a>
        <h4>Konfirmasi Hapus Detail Transaksi</h4>

        <?php if (!empty($error)) : ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" action="?idtransaksi=<?= urlencode($idtransaksi) ?>&partsnumber=<?= urlencode($partsnumber) ?>" onsubmit="return confirm('Yakin ingin menghapus detail part ini?');">
          <div class="mb-3">
            <label class="form-label">ID Transaksi</label>
            <input type="text" readonly class="form-control" value="<?= htmlspecialchars($detail['idtransaksi']) ?>" />
          </div>
          <div class="mb-3">
            <label class="form-label">Part Number</label>
            <input type="text" readonly class="form-control" value="<?= htmlspecialchars($detail['partsnumber']) ?>" />
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Part</label>
            <input type="text" readonly class="form-control" value="<?= htmlspecialchars($detail['namaparts']) ?>" />
          </div>
          <div class="mb-3">
            <label class="form-label">Quantity</label>
            <input type="text" readonly class="form-control" value="<?= htmlspecialchars($detail['qty']) ?>" />
          </div>
          <div class="mb-3">
            <label class="form-label">Harga</label>
            <input type="text" readonly class="form-control" value="<?= number_format($detail['harga'], 0, ',', '.') ?>" />
          </div>
          <button type="submit" class="btn btn-danger">Hapus</button>
        </form>
      </div>
    </div>
    <!-- Main Content End -->

  </div>
</body>
</html>
