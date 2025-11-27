<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mecca</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
</head>

<body>
  <!--  Body Wrapper -->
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
              <a class="sidebar-link" href="./index.php" aria-expanded="false">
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

      <div class="container-fluid">
        <div class="card">
          <div class="card-body">
            <!-- Tombol Tambah Transaksi -->
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="card-title fw-semibold mb-0">Data Transaksi</h5>
              <button id="showFormBtn" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>Tambah Transaksi
              </button>
            </div>

            <!-- Form Tambah Transaksi (Hidden by Default) -->
            <div id="transaksiFormContainer" class="card mb-4 d-none">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="fw-semibold">Form Tambah Transaksi</h6>
                  <button id="closeFormBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-x"></i>
                  </button>
                </div>
                <form id="transaksiForm" class="row g-3">
                  <div class="col-md-6">
                    <label for="idtransaksi" class="form-label">ID Transaksi</label>
                    <input type="text" class="form-control" id="idtransaksi" name="idtransaksi" required>
                  </div>
                  <div class="mb-3">
                        <label for="idkasir" class="form-label">Nama Kasir</label>
                        <select id="idkasir" name="idkasir" class="form-select" required>
                          <option value = "">--Pilih Kasir--</option>
                          <?php
                          include '../koneksi.php'; // Gunakan include_once untuk menghindari duplikasi

                          $query = mysqli_query($conn, "SELECT * FROM kasir");

                          while ($data = mysqli_fetch_assoc($query)) {
                              echo "<option value='{$data['idkasir']}'>{$data['namakasir']}</option>";
                          }
                          ?>
                        </select>
                  </div>
                  <div class="mb-3">
                        <label for="idcustomer" class="form-label">Nama Customer</label>
                        <select id="idcustomer" name="idcustomer" class="form-select" required>
                          <option value = "">--Pilih Customer--</option>
                          <?php
                          include '../koneksi.php'; // Gunakan include_once untuk menghindari duplikasi

                          $query = mysqli_query($conn, "SELECT * FROM customer");

                          while ($data = mysqli_fetch_assoc($query)) {
                              echo "<option value='{$data['idcustomer']}'>{$data['namacustomer']}</option>";
                          }
                          ?>
                        </select>
                  </div>
                  <div class="mb-3">
                        <label for="nopolisi" class="form-label">No.Polisi</label>
                        <select id="nopolisi" name="nopolisi" class="form-select" required>
                          <option value = "">--Pilih No.Polisi--</option>
                          <?php
                          include '../koneksi.php'; // Gunakan include_once untuk menghindari duplikasi

                          $query = mysqli_query($conn, "SELECT * FROM kendaraan");

                          while ($data = mysqli_fetch_assoc($query)) {
                              echo "<option value='{$data['nopolisi']}'>{$data['nopolisi']}</option>";
                          }
                          ?>
                        </select>
                  </div>
                  <div class="col-md-6">
                    <label for="tanggaltransaksi" class="form-label">Tanggal Transaksi</label>
                    <input type="date" class="form-control" id="tanggaltransaksi" name="tanggaltransaksi" required>
                  </div>
                  <div class="col-md-6">
                    <label for="dp" class="form-label">DP</label>
                    <input type="number" class="form-control" id="dp" name="dp" required>
                  </div>
                  <div class="col-md-6">
                    <label for="total" class="form-label">Total</label>
                    <input type="number" class="form-control" id="total" name="total" required>
                  </div>
                  <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" id="cancelFormBtn" class="btn btn-outline-secondary ms-2">Batal</button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Form Edit Transaksi (Hidden by Default) -->
            <div id="editFormContainer" class="card mb-4 d-none">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="fw-semibold">Form Edit Transaksi</h6>
                  <button id="closeEditFormBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-x"></i>
                  </button>
                </div>
                <form id="editTransaksiForm" class="row g-3">
                  <input type="hidden" id="edit_idtransaksi" name="idtransaksi">
                  <div class="col-md-6">
                    <label class="form-label">ID Transaksi</label>
                    <input type="text" class="form-control" id="edit_id" readonly>
                  </div>
                  <div class="mb-3">
                        <label class="form-label">Nama Kasir</label>
                        <select id="edit_idkasir" name="idkasir" class="form-select" required>
                          <option value = "">--Pilih Kasir--</option>
                          <?php
                          include '../koneksi.php'; // Gunakan include_once untuk menghindari duplikasi

                          $query_kasir = mysqli_query($conn, "SELECT * FROM kasir");

                          while ($kasir = mysqli_fetch_assoc($query_kasir)) {
                              $selected = ($kasir['idkasir'] == $data['idkasir']) ? "selected" : "";
                              ?>
                              <option value = "<?php echo $kasir['idkasir']; ?>" <?php echo $selected; ?>>
                              <?php echo $kasir['namakasir'];?>
                          </option>
                          <?php
                          }
                          ?>
                        </select>
                  </div>
                  <div class="mb-3">
                        <label class="form-label">Nama Customer</label>
                        <select id="edit_idcustomer" name="idcustomer" class="form-select" required>
                          <option value = "">--Pilih Customer--</option>
                          <?php
                            include '../koneksi.php'; // Gunakan include_once untuk menghindari duplikasi

                            $query_customer = mysqli_query($conn, "SELECT * FROM customer");

                            while ($customer = mysqli_fetch_assoc($query_customer)) {
                                $selected = ($customer['idcustomer'] == $data['idcustomer']) ? "selected" : "";
                                ?>
                                <option value = "<?php echo $customer['idcustomer']; ?>" <?php echo $selected; ?>>
                                <?php echo $customer['namacustomer'];?>
                            </option>
                            <?php
                            }
                            ?>
                        </select>
                  </div>
                  <div class="mb-3">
                        <label class="form-label">No.Polisi</label>
                        <select id="edit_nopolisi" name="nopolisi" class="form-select" required>
                          <option value = "">--Pilih No.Polisi--</option>
                          <?php
                              include '../koneksi.php'; // Gunakan include_once untuk menghindari duplikasi

                              $query_kendaraan = mysqli_query($conn, "SELECT * FROM kendaraan");

                              while ($kendaraan = mysqli_fetch_assoc($query_kendaraan)) {
                                  $selected = ($kendaraan['nopolisi'] == $data['nopolisi']) ? "selected" : "";
                                  ?>
                                  <option value = "<?php echo $kendaraan['nopolisi']; ?>" <?php echo $selected; ?>>
                                  <?php echo $kendaraan['nopolisi'];?>
                              </option>
                              <?php
                              }
                              ?>
                        </select>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Tanggal Transaksi</label>
                    <input type="date" class="form-control" id="edit_tanggaltransaksi" name="tanggaltransaksi" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">DP</label>
                    <input type="number" class="form-control" id="edit_dp" name="dp" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Total</label>
                    <input type="number" class="form-control" id="edit_total" name="total" required>
                  </div>
                  <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" id="cancelEditBtn" class="btn btn-outline-secondary ms-2">Batal</button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Tabel Data Transaksi -->
            <div id="transaksiTableContainer">
              <!-- Tabel akan ditampilkan di sini -->
            </div>
          </div>
        </div>
      </div>
    </div>

    <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
    <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/sidebarmenu.js"></script>
    <script src="../assets/js/app.min.js"></script>
    <script src="../assets/libs/simplebar/dist/simplebar.js"></script>
    
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Elements for Add Form
        const showFormBtn = document.getElementById('showFormBtn');
        const transaksiFormContainer = document.getElementById('transaksiFormContainer');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelFormBtn = document.getElementById('cancelFormBtn');
        const transaksiForm = document.getElementById('transaksiForm');
        
        // Elements for Edit Form
        const editFormContainer = document.getElementById('editFormContainer');
        const closeEditFormBtn = document.getElementById('closeEditFormBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const editTransaksiForm = document.getElementById('editTransaksiForm');
        
        // Table Container
        const transaksiTableContainer = document.getElementById('transaksiTableContainer');

          // Load Transaksi Table
            function loadTransaksiTable(page = 1) {
                fetch(`transaksilihat.php?page=${page}`)
                    .then(response => response.text())
                    .then(html => {
                        transaksiTableContainer.innerHTML = html;
            
            // Add event listeners to edit buttons after table loads
            document.querySelectorAll('.btn-edit').forEach(btn => {
                btn.addEventListener('click', function() {
                    const transaksiData = {
                        idtransaksi: this.dataset.id,
                        idkasir: this.dataset.namakasir,
                        idcustomer: this.dataset.namacustomer,
                        nopolisi: this.dataset.nopolisi,
                        tanggaltransaksi: this.dataset.tanggaltransaksi,
                        dp: this.dataset.dp,
                        total: this.dataset.total
                    };
                    showEditForm(transaksiData);
                });
            });
            
            // Add event listeners to delete buttons
              document.querySelectorAll('.btn-hapus').forEach(btn => {
                  btn.addEventListener('click', function() {
                      const idtransaksi = this.dataset.id;
                      if(confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
                          fetch(`transaksihapus.php?idtransaksi=${idtransaksi}`)  // Perbaikan parameter disini
                              .then(response => {
                                  if (!response.ok) {
                                      throw new Error('Network response was not ok');
                                  }
                                  return response.text();
                              })
                              .then(data => {
                                  alert(data);
                                  loadTransaksiTable(page);
                              })
                              .catch(error => {
                                  console.error('Error:', error);
                                  alert('Terjadi kesalahan saat menghapus data: ' + error.message);
                              });
                      }
                  });
              });
          })
          .catch(error => {
              console.error('Error loading transaksi table:', error);
              transaksiTableContainer.innerHTML = '<div class="alert alert-danger">Gagal memuat data transaksi</div>';
          });
  }

          // Show Add Form
          showFormBtn.addEventListener('click', function() {
              transaksiFormContainer.classList.remove('d-none');
              editFormContainer.classList.add('d-none');
              transaksiTableContainer.classList.add('d-none');
              showFormBtn.classList.add('d-none');
          });

          // Hide Add Form
          function hideAddForm() {
              transaksiFormContainer.classList.add('d-none');
              transaksiTableContainer.classList.remove('d-none');
              showFormBtn.classList.remove('d-none');
              transaksiForm.reset();
          }

          // Show Edit Form
          function showEditForm(transaksiData) {
              document.getElementById('edit_idtransaksi').value = transaksiData.idtransaksi;
              document.getElementById('edit_id').value = transaksiData.idtransaksi;
              document.getElementById('edit_idkasir').value = transaksiData.idkasir;
              document.getElementById('edit_idcustomer').value = transaksiData.idcustomer;
              document.getElementById('edit_nopolisi').value = transaksiData.nopolisi;
              document.getElementById('edit_tanggaltransaksi').value = transaksiData.tanggaltransaksi;
              document.getElementById('edit_dp').value = transaksiData.dp;
              document.getElementById('edit_total').value = transaksiData.total;
              
              editFormContainer.classList.remove('d-none');
              transaksiFormContainer.classList.add('d-none');
              transaksiTableContainer.classList.add('d-none');
              showFormBtn.classList.add('d-none');
          }

          // Hide Edit Form
          function hideEditForm() {
              editFormContainer.classList.add('d-none');
              transaksiTableContainer.classList.remove('d-none');
              showFormBtn.classList.remove('d-none');
          }

          // Close Buttons
          closeFormBtn.addEventListener('click', hideAddForm);
          cancelFormBtn.addEventListener('click', hideAddForm);
          closeEditFormBtn.addEventListener('click', hideEditForm);
          cancelEditBtn.addEventListener('click', hideEditForm);

          // Handle Add Form Submission
          transaksiForm.addEventListener('submit', function(e) {
              e.preventDefault();
              
              const formData = new FormData(this);
              
              fetch('transaksitambah.php', {
                  method: 'POST',
                  body: formData
              })
              .then(response => {
                  if (!response.ok) {
                      throw new Error('Network response was not ok');
                  }
                  return response.json();
              })
              .then(data => {
                  if (data.success) {
                      alert(data.message);
                      hideAddForm();
                      loadTransaksiTable();
                  } else {
                      throw new Error(data.message);
                  }
              })
              .catch(error => {
                  console.error('Error:', error);
                  alert('Terjadi kesalahan: ' + error.message);
              });
          });

          // Handle Edit Form Submission
          editTransaksiForm.addEventListener('submit', function(e) {
              e.preventDefault();
              
              const formData = new FormData(this);
              
              fetch('transaksiubah.php', {
                  method: 'POST',
                  body: formData
              })
              .then(response => response.text())
              .then(data => {
                  alert(data);
                  hideEditForm();
                  loadTransaksiTable();
              })
              .catch(error => {
                  console.error('Error:', error);
                  alert('Terjadi kesalahan: ' + error.message);
              });
          });

          // Initial load
          loadTransaksiTable();
                });
    </script>
  </div>
</body>
</html>