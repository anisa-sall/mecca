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
            <!-- Tombol Tambah Kendaraan -->
            <div class="d-flex justify-content-between align-items-center mb-4">
              <h5 class="card-title fw-semibold mb-0">Data Kendaraan</h5>
              <button id="showFormBtn" class="btn btn-primary">
                <i class="ti ti-plus me-2"></i>Tambah Kendaraan
              </button>
            </div>

            <!-- Form Tambah Kendaraan (Hidden by Default) -->
            <div id="kendaraanFormContainer" class="card mb-4 d-none">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="fw-semibold">Form Tambah Kendaraan</h6>
                  <button id="closeFormBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-x"></i>
                  </button>
                </div>
                <form id="kendaraanForm" class="row g-3">
                  <div class="col-md-6">
                    <label for="nopolisi" class="form-label">No.Polisi</label>
                    <input type="text" class="form-control" id="nopolisi" name="nopolisi" required>
                  </div>
                  <div class="col-md-6">
                    <label for="namapemilik" class="form-label">Nama Pemilik</label>
                    <input type="text" class="form-control" id="namapemilik" name="namapemilik" required>
                  </div>
                  <div class="col-md-6">
                    <label for="type" class="form-label">Type</label>
                    <input type="text" class="form-control" id="type" name="type" required>
                  </div>
                  <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" id="cancelFormBtn" class="btn btn-outline-secondary ms-2">Batal</button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Form Edit Kendaraan (Hidden by Default) -->
            <div id="editFormContainer" class="card mb-4 d-none">
              <div class="card-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                  <h6 class="fw-semibold">Form Edit Kendaraan</h6>
                  <button id="closeEditFormBtn" class="btn btn-sm btn-outline-secondary">
                    <i class="ti ti-x"></i>
                  </button>
                </div>
                <form id="editKendaraanForm" class="row g-3">
                  <input type="hidden" id="edit_nopolisi_hidden" name="nopolisi">
                  <div class="col-md-6">
                    <label class="form-label">No.Polisi</label>
                    <input type="text" class="form-control" id="edit_nopolisi" readonly>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Nama Pemilik</label>
                    <input type="text" class="form-control" id="edit_namapemilik" name="namapemilik" required>
                  </div>
                  <div class="col-md-6">
                    <label class="form-label">Type</label>
                    <input type="text" class="form-control" id="edit_type" name="type" required>
                  </div>
                  <div class="col-12 text-end">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <button type="button" id="cancelEditBtn" class="btn btn-outline-secondary ms-2">Batal</button>
                  </div>
                </form>
              </div>
            </div>

            <!-- Tabel Data Kendaraan -->
            <div id="kendaraanTableContainer">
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
        const kendaraanFormContainer = document.getElementById('kendaraanFormContainer');
        const closeFormBtn = document.getElementById('closeFormBtn');
        const cancelFormBtn = document.getElementById('cancelFormBtn');
        const kendaraanForm = document.getElementById('kendaraanForm');
        
        // Elements for Edit Form
        const editFormContainer = document.getElementById('editFormContainer');
        const closeEditFormBtn = document.getElementById('closeEditFormBtn');
        const cancelEditBtn = document.getElementById('cancelEditBtn');
        const editKendaraanForm = document.getElementById('editKendaraanForm');
        
        // Table Container
        const kendaraanTableContainer = document.getElementById('kendaraanTableContainer');

        // Load Kendaraan Table
        function loadKendaraanTable(page = 1) {
            fetch(`kendaraanlihat.php?page=${page}`)
                .then(response => response.text())
                .then(html => {
                    kendaraanTableContainer.innerHTML = html;
                    
                    // Add event listeners to edit buttons
                    document.querySelectorAll('.btn-edit').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const kendaraanData = {
                                nopolisi: this.dataset.nopolisi,
                                namapemilik: this.dataset.nama,
                                type: this.dataset.type
                            };
                            showEditForm(kendaraanData);
                        });
                    });
                    
                    // Add event listeners to delete buttons
                    document.querySelectorAll('.btn-hapus').forEach(btn => {
                        btn.addEventListener('click', function() {
                            const nopolisi = this.dataset.nopolisi;
                            const namapemilik = this.dataset.namapemilik;
                            
                            if(confirm(`Apakah Anda yakin ingin menghapus kendaraan ini?`)) {
                                fetch(`kendaraanhapus.php?nopolisi=${nopolisi}`)
                                    .then(response => {
                                        if (!response.ok) {
                                            throw new Error('Gagal menghubungi server');
                                        }
                                        return response.text();
                                    })
                                    .then(data => {
                                        alert(data);
                                        loadKendaraanTable(page);
                                    })
                                    .catch(error => {
                                        console.error('Error:', error);
                                        alert('Gagal menghapus data: ' + error.message);
                                    });
                            }
                        });
                    });
                })
                .catch(error => {
                    console.error('Error loading kendaraan table:', error);
                    kendaraanTableContainer.innerHTML = '<div class="alert alert-danger">Gagal memuat data kendaraan</div>';
                });
        }

        // Show Add Form
        showFormBtn.addEventListener('click', function() {
            kendaraanFormContainer.classList.remove('d-none');
            editFormContainer.classList.add('d-none');
            kendaraanTableContainer.classList.add('d-none');
            showFormBtn.classList.add('d-none');
        });

        // Hide Add Form
        function hideAddForm() {
            kendaraanFormContainer.classList.add('d-none');
            kendaraanTableContainer.classList.remove('d-none');
            showFormBtn.classList.remove('d-none');
            kendaraanForm.reset();
        }

        // Show Edit Form
        function showEditForm(kendaraanData) {
            document.getElementById('edit_nopolisi_hidden').value = kendaraanData.nopolisi;
            document.getElementById('edit_nopolisi').value = kendaraanData.nopolisi;
            document.getElementById('edit_namapemilik').value = kendaraanData.namapemilik;
            document.getElementById('edit_type').value = kendaraanData.type;
            
            editFormContainer.classList.remove('d-none');
            kendaraanFormContainer.classList.add('d-none');
            kendaraanTableContainer.classList.add('d-none');
            showFormBtn.classList.add('d-none');
        }

        // Hide Edit Form
        function hideEditForm() {
            editFormContainer.classList.add('d-none');
            kendaraanTableContainer.classList.remove('d-none');
            showFormBtn.classList.remove('d-none');
        }

        // Close Buttons
        closeFormBtn.addEventListener('click', hideAddForm);
        cancelFormBtn.addEventListener('click', hideAddForm);
        closeEditFormBtn.addEventListener('click', hideEditForm);
        cancelEditBtn.addEventListener('click', hideEditForm);

        // Handle Add Form Submission
        kendaraanForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('kendaraantambah.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                hideAddForm();
                loadKendaraanTable();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            });
        });

        // Handle Edit Form Submission
        editKendaraanForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            fetch('kendaraanubah.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())
            .then(data => {
                alert(data);
                hideEditForm();
                loadKendaraanTable();
            })
            .catch(error => {
                console.error('Error:', error);
                alert('Terjadi kesalahan: ' + error.message);
            });
        });

        // Initial load
        loadKendaraanTable();
      });
    </script>
  </div>
</body>
</html>