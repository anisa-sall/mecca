<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.php");
    exit();
}

include '../koneksi.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil - Mecca</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
</head>
<body>
  <div class="page-wrapper" id="main-wrapper">
    <!-- Sertakan sidebar yang sama seperti dashboard -->
    
    <div class="body-wrapper">
      <div class="container-fluid">
        <div class="row">
          <div class="col-lg-8">
            <div class="card">
              <div class="card-body">
                <h4 class="card-title">Profil Pengguna</h4>
                <div class="d-flex align-items-center gap-4 mb-4">
                  <img src="../assets/images/profile/anisa.png" width="100" height="100" class="rounded-circle">
                  <div>
                    <h5><?= htmlspecialchars($_SESSION['username']) ?></h5>
                    <p class="text-muted mb-1"><?= htmlspecialchars($_SESSION['role']) ?></p>
                    <p class="text-muted mb-0">Username: <?= htmlspecialchars($_SESSION['username']) ?></p>
                  </div>
                </div>
                
                <div class="row">
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">Nama Lengkap</label>
                      <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['username']) ?>" readonly>
                    </div>
                  </div>
                  <div class="col-md-6">
                    <div class="mb-3">
                      <label class="form-label">Role</label>
                      <input type="text" class="form-control" value="<?= htmlspecialchars($_SESSION['role']) ?>" readonly>
                    </div>
                  </div>
                </div>
                
                <a href="logout.php" class="btn btn-danger">Logout</a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</body>
</html>