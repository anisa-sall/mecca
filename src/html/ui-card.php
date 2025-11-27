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
            <!-- Tombol Tambah Part -->
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="card-title fw-semibold mb-0">Data Part</h5>
              <button id="showFormBtn" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>Tambah Part
              </button>
            </div>

            <!-- Form Tambah Part (Hidden by Default) -->
            <div id="partFormContainer" class="card mb-4 d-none">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="fw-semibold">Form Tambah Part</h6>
                  <button id="closeFormBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-x"></i>
                  </button>
                </div>
                <form id="partForm" class="row g-3">
                  <div class="col-md-6">
                    <label for="partsnumber" class="form-label">Nomor Part</label>
                    <input type="text" class="form-control" id="partsnumber" name="partsnumber" required>
                  </div>
                  <div class="col-md-6">
                    <label for="namaparts" class="form-label">Nama Part</label>
                    <input type="text" class="form-control" id="namaparts" name="namaparts" required>
                  </div>
                  <div class="col-md-6">
                    <label for="hargasatuan" class="form-label">Harga Satuan</label>
                    <input type="number" class="form-control" id="hargasatuan" name="hargasatuan" required>
                  </div>
                  <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" id="cancelFormBtn" class="btn btn-outline-secondary ms-2">Batal</button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Form Edit Part (Hidden by Default) -->
            <div id="editFormContainer" class="card mb-4 d-none">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="fw-semibold">Form Edit Part</h6>
                  <button id="closeEditFormBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-x"></i>
                  </button>
                </div>
                <form id="editPartForm" class="row g-3">
                  <input type="hidden" id="edit_partsnumber_hidden" name="partsnumber">
                  <div class="col-md-6">
                    <label class="form-label">Nomor Part</label>
                    <input type="text" class="form-control" id="edit_partsnumber" readonly>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Nama Part</label>
                    <input type="text" class="form-control" id="edit_namaparts" name="namaparts" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Harga Satuan</label>
                    <input type="number" class="form-control" id="edit_hargasatuan" name="hargasatuan" required>
                  </div>
                  <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" id="cancelEditBtn" class="btn btn-outline-secondary ms-2">Batal</button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Tabel Data Part -->
            <div id="partTableContainer">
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
        const partFormContainer = document.getElementById('partFormContainer');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelFormBtn = document.getElementById('cancelFormBtn');
        const partForm = document.getElementById('partForm');
        
        // Elements for Edit Form
        const editFormContainer = document.getElementById('editFormContainer');
        const closeEditFormBtn = document.getElementById('closeEditFormBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const editPartForm = document.getElementById('editPartForm');
        
        // Table Container
        const partTableContainer = document.getElementById('partTableContainer');

        // Load Part Table
        function loadPartTable(page = 1) {
            fetch(`partlihat.php?page=${page}`)
                .then(response => response.text())
                .then(html => {
                    partTableContainer.innerHTML = html;
                    
                    // Add event listeners to edit buttons
                    document.querySelectorAll('.btn-edit').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const partData = {
                                partsnumber: this.dataset.partsnumber,
                                namaparts: this.dataset.nama,
                                hargasatuan: this.dataset.hargasatuan
                            };
                            showEditForm(partData);
                        });
                    });
                    
                    // Add event listeners to delete buttons
                    document.querySelectorAll('.btn-hapus').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const partsnumber = this.dataset.partsnumber;
                            if(confirm('Apakah Anda yakin ingin menghapus part ini?')) {
                                fetch(`parthapus.php?partsnumber=${partsnumber}`)
                                    .then(response => {
                                        if (!response.ok) {
                                            throw new Error('Network response was not ok');
                                        }
                                        return response.text();
                                    })
                                    .then(data => {
                                        alert(data);
                                        loadPartTable(page);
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
                    console.error('Error loading part table:', error);
                    partTableContainer.innerHTML = '<div class="alert alert-danger">Gagal memuat data part</div>';
                });
        }

        // Show Add Form
        showFormBtn.addEventListener('click', function() {
            partFormContainer.classList.remove('d-none');
            editFormContainer.classList.add('d-none');
            partTableContainer.classList.add('d-none');
            showFormBtn.classList.add('d-none');
        });

        // Hide Add Form
        function hideAddForm() {
            partFormContainer.classList.add('d-none');
            partTableContainer.classList.remove('d-none');
            showFormBtn.classList.remove('d-none');
            partForm.reset();
        }

        // Show Edit Form
        function showEditForm(partData) {
            document.getElementById('edit_partsnumber_hidden').value = partData.partsnumber;
            document.getElementById('edit_partsnumber').value = partData.partsnumber;
            document.getElementById('edit_namaparts').value = partData.namaparts;
            document.getElementById('edit_hargasatuan').value = partData.hargasatuan;
            
            editFormContainer.classList.remove('d-none');
            partFormContainer.classList.add('d-none');
            partTableContainer.classList.add('d-none');
            showFormBtn.classList.add('d-none');
        }

        // Hide Edit Form
        function hideEditForm() {
            editFormContainer.classList.add('d-none');
            partTableContainer.classList.remove('d-none');
            showFormBtn.classList.remove('d-none');
        }

        // Close Buttons
        closeFormBtn.addEventListener('click', hideAddForm);
        cancelFormBtn.addEventListener('click', hideAddForm);
        closeEditFormBtn.addEventListener('click', hideEditForm);
        cancelEditBtn.addEventListener('click', hideEditForm);

        // Handle Add Form Submission
        partForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('parttambah.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                hideAddForm();
                loadPartTable();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            });
        });

        // Handle Edit Form Submission
        editPartForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('partubah.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                hideEditForm();
                loadPartTable();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            });
        });

        // Initial load
        loadPartTable();
      });
    </script>
  </div>
</body>
</html>