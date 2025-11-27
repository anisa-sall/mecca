<?php
include '../koneksi.php';

// Proses form sebelum output HTML
if (isset($_POST['proses'])) {
    $idtransaksi = $_POST['idtransaksi'];
    $partsnumber = $_POST['partsnumber'];
    $qty = $_POST['qty'];
    $harga = $_POST['harga'];

    $total_harga = $qty * $harga;

    $query_total = "SELECT total FROM transaksi WHERE idtransaksi = '$idtransaksi'";
    $result_total = mysqli_query($conn, $query_total);
    $row_total = mysqli_fetch_assoc($result_total);
    $total_sebelumnya = $row_total['total'];

    $query_insert = "INSERT INTO detailtransaksi (idtransaksi, partsnumber, qty, harga) 
                    VALUES ('$idtransaksi', '$partsnumber', '$qty', '$harga')";
    $result_insert = mysqli_query($conn, $query_insert);

    if ($result_insert) {
        $total = $total_sebelumnya + $harga;
        $query_update_total = "UPDATE transaksi SET total='$total' WHERE idtransaksi = '$idtransaksi'";
        mysqli_query($conn, $query_update_total);

        header("Location: detaillihat.php?idtransaksi=$idtransaksi");
        exit;
    }
}

if (isset($_GET['idtransaksi'])) {
    $idtransaksi = $_GET['idtransaksi'];
    $query = mysqli_query($conn, "SELECT * 
                                  FROM transaksi 
                                  JOIN kasir ON transaksi.idkasir = kasir.idkasir
                                  JOIN customer ON transaksi.idcustomer = customer.idcustomer
                                  WHERE idtransaksi = '$idtransaksi'");
    $data = mysqli_fetch_array($query);
} else {
    die("ID Transaksi tidak disediakan.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mecca-Tambah Detail</title>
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
          <img src="../assets/images/logos/MECCA.png" width="180" alt="" />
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
    <div class="container mt-5">
      <a href="detaillihat.php?idtransaksi=<?= htmlspecialchars($data['idtransaksi']) ?>" class="btn btn-danger mb-3">Kembali</a>
      <h4 class="mb-4 text-start">DETAIL TRANSAKSI - <?= htmlspecialchars($data['idtransaksi']) ?></h4>

      <form method="POST">
        <input type="hidden" name="idtransaksi" value="<?= htmlspecialchars($data['idtransaksi']) ?>">

        <div class="row mb-3">
          <div class="col-md-4">
            <label>Nama Kasir</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['namakasir']) ?>" readonly>
          </div>
          <div class="col-md-4">
            <label>Nama Customer</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['namacustomer']) ?>" readonly>
          </div>
          <div class="col-md-4">
            <label>No Polisi</label>
            <input type="text" class="form-control" value="<?= htmlspecialchars($data['nopolisi']) ?>" readonly>
          </div>
        </div>

        <div class="row mb-4">
          <div class="col-md-4">
            <label>Tanggal Transaksi</label>
            <input type="date" class="form-control" value="<?= htmlspecialchars($data['tanggaltransaksi']) ?>" readonly>
          </div>
          <div class="col-md-4">
            <label>DP</label>
            <input type="number" class="form-control" value="<?= htmlspecialchars($data['dp']) ?>" readonly>
          </div>
          <div class="col-md-4">
            <label>Total</label>
            <input type="number" class="form-control" value="<?= htmlspecialchars($data['total']) ?>" readonly>
          </div>
        </div>

        <hr>
        <h5 class="mb-3 text-start">TAMBAH PART</h5>

        <div class="row mb-3">
          <div class="col-md-6">
            <label>Part</label>
            <select class="form-control" name="partsnumber" id="partsSelect" required>
              <option selected disabled>-- Pilih Part --</option>
              <?php
              $query = mysqli_query($conn, "SELECT * FROM part");
              while ($part = mysqli_fetch_array($query)) {
                  echo "<option value='".htmlspecialchars($part['partsnumber'])."' data-harga='".htmlspecialchars($part['hargasatuan'])."'>"
                       .htmlspecialchars($part['partsnumber'])." - ".htmlspecialchars($part['namaparts'])."</option>";
              }
              ?>
            </select>
          </div>
          <div class="col-md-3">
            <label>Qty</label>
            <input type="number" class="form-control" name="qty" id="qtyInput" required>
          </div>
          <div class="col-md-3">
            <label>Harga Satuan</label>
            <input type="number" class="form-control" name="harga" id="hargaInput" readonly required>
          </div>
        </div>

        <div class="text-end">
          <button type="submit" name="proses" class="btn btn-success">Simpan</button>
          <a href="detaillihat.php?idtransaksi=<?= htmlspecialchars($data['idtransaksi']) ?>" class="btn btn-secondary">Batal</a>
        </div>
      </form>
    </div>
  </div>
  <!-- Main Content End -->
</div>

<script>
  document.getElementById('partsSelect').addEventListener('change', function () {
    const selected = this.options[this.selectedIndex];
    const harga = selected.getAttribute('data-harga');
    document.getElementById('hargaInput').value = harga || '';
  });

  document.getElementById('qtyInput').addEventListener('input', function () {
    const qty = parseInt(this.value);
    const harga = parseInt(document.getElementById('hargaInput').value);
    if (!isNaN(qty) && !isNaN(harga)) {
      const total = qty * harga;
      console.log("Total:", total);
    }
  });
</script>
</body>
</html>
