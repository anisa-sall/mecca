<?php
// HARUS diletakkan di BARIS PERTAMA
session_start();

// Hapus semua data session
$_SESSION = array();

// Jika session menggunakan cookie, hapus juga cookienya
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// Hancurkan session
session_destroy();

// Redirect ke halaman indexcopy.php
header("Location: ../html/index copy.php");
exit();
?>
