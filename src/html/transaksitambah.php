<?php
include '../koneksi.php';

// Set header JSON
header('Content-Type: application/json');

try {
    // Validasi method request
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception('Method not allowed', 405);
    }

    // Ambil data dari POST
    $idtransaksi = mysqli_real_escape_string($conn, $_POST['idtransaksi'] ?? '');
    $idkasir = mysqli_real_escape_string($conn, $_POST['idkasir'] ?? '');
    $idcustomer = mysqli_real_escape_string($conn, $_POST['idcustomer'] ?? '');
    $nopolisi = mysqli_real_escape_string($conn, $_POST['nopolisi'] ?? '');
    $tanggaltransaksi = mysqli_real_escape_string($conn, $_POST['tanggaltransaksi'] ?? '');
    $dp = (float) ($_POST['dp'] ?? 0);
    $total = (float) ($_POST['total'] ?? 0);

    // Validasi data
    if (empty($idtransaksi) || empty($idkasir) || empty($idcustomer) || empty($nopolisi) || empty($tanggaltransaksi)) {
        throw new Exception('Semua field harus diisi');
    }

    // Query untuk menambah data
    $query = "INSERT INTO transaksi (idtransaksi, idkasir, idcustomer, nopolisi, tanggaltransaksi, dp, total) 
              VALUES ('$idtransaksi', '$idkasir', '$idcustomer', '$nopolisi', '$tanggaltransaksi', $dp, $total)";

    if (mysqli_query($conn, $query)) {
        echo json_encode([
            'success' => true,
            'message' => 'Data transaksi berhasil disimpan'
        ]);
    } else {
        throw new Exception('Gagal menyimpan data: ' . mysqli_error($conn));
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
} finally {
    mysqli_close($conn);
}
?>