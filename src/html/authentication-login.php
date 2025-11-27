<?php
session_start();

// Data login: username, password, dan role masing-masing
$valid_credentials = [
    'Anisa Salimatun' => ['password' => 'mecca123', 'role' => 'admin'],
    'kasir' => ['password' => 'kasir123', 'role' => 'kasir'],
    'teknisi' => ['password' => 'teknisi123', 'role' => 'teknisi']
];

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Periksa apakah username terdaftar dan password sesuai
    if (isset($valid_credentials[$username]) && $valid_credentials[$username]['password'] === $password) {
        $_SESSION['logged_in'] = true;
        $_SESSION['username'] = $username;
        $_SESSION['display_name'] = ucfirst($username); // bisa kamu ganti jika perlu nama asli
        $_SESSION['role'] = $valid_credentials[$username]['role']; // set role dari array, bukan username

        header('Location: index.php');
        exit();
    } else {
        $error = "Username atau password salah!";
    }
}

if (isset($_SESSION['logged_in'])) {
    header('Location: index.php');
    exit();
}
?>


<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Mecca</title>
  <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
  <link rel="stylesheet" href="../assets/css/styles.min.css" />
  <style>
    .error-message {
      color: #dc3545;
      font-size: 0.875rem;
      margin-top: 0.25rem;
    }
    .card {
      box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15);
    }
    .credential-hint {
      background-color: #f8f9fa;
      border-radius: 5px;
      padding: 15px;
      margin-top: 20px;
      font-size: 0.9rem;
    }
  </style>
</head>

<body>
  <!--  Body Wrapper -->
  <div class="page-wrapper" id="main-wrapper" data-layout="vertical" data-navbarbg="skin6" data-sidebartype="full"
    data-sidebar-position="fixed" data-header-position="fixed">
    <div
      class="position-relative overflow-hidden radial-gradient min-vh-100 d-flex align-items-center justify-content-center">
      <div class="d-flex align-items-center justify-content-center w-100">
        <div class="row justify-content-center w-100">
          <div class="col-md-8 col-lg-6 col-xxl-3">
            <div class="card mb-0">
              <div class="card-body">
                <a href="./index.php" class="text-nowrap logo-img text-center d-block py-3 w-100">
                  <img src="../assets/images/logos/MECCA.png" width="180" alt="">
                </a>
                <p class="text-center">Solutions for your service</p>
                
                <?php if (!empty($error)): ?>
                <div class="alert alert-danger" role="alert">
                  <?php echo $error; ?>
                </div>
                <?php endif; ?>
                
                <form method="POST" action="">
                  <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" required
                      value="<?php echo isset($_POST['username']) ? htmlspecialchars($_POST['username']) : ''; ?>">
                  </div>
                  <div class="mb-4">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                  </div>
                  <div class="d-flex align-items-center justify-content-between mb-4">
                    <div class="form-check">
                      <input class="form-check-input primary" type="checkbox" id="remember" name="remember">
                      <label class="form-check-label text-dark" for="remember">
                        Remember this Device
                      </label>
                    </div>
                    <a class="text-primary fw-bold" href="javascript:void(0)">Forgot Password ?</a>
                  </div>
                  <button type="submit" class="btn btn-primary w-100 py-8 fs-4 mb-4 rounded-2">Sign In</button>
                </form>
                
  <script src="../assets/libs/jquery/dist/jquery.min.js"></script>
  <script src="../assets/libs/bootstrap/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    // Validasi form sebelum submit
    $(document).ready(function() {
      $('form').submit(function() {
        var username = $('#username').val();
        var password = $('#password').val();
        
        if (username.trim() === '') {
          alert('Username tidak boleh kosong');
          return false;
        }
        
        if (password.trim() === '') {
          alert('Password tidak boleh kosong');
          return false;
        }
        
        return true;
      });
    });
  </script>
</body>
</html>