<?php
include '../koneksi.php';

// Ambil partsnumber dari parameter GET
$partsnumber = isset($_GET['partsnumber']) ? $_GET['partsnumber'] : '';

if (empty($partsnumber)) {
    header("Location: ui-card.php?error=Partsnumber part tidak valid");
    exit();
}

// Query untuk menghapus data
$query = "DELETE FROM part WHERE partsnumber = '$partsnumber'";

if (mysqli_query($conn, $query)) {
    if (mysqli_affected_rows($conn) > 0) {
        header("Location: ui-card.php?success=Data part berhasil dihapus");
    } else {
        header("Location: ui-card.php?error=Data part tidak ditemukan");
    }
} else {
    header("Location: ui-card.php?error=Gagal menghapus data: " . mysqli_error($conn));
}

mysqli_close($conn);
?>