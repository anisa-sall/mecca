<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Mecca Print</title>
    <link rel="shortcut icon" type="image/png" href="../assets/images/logos/Mecca2.png" />
    <style>
        @media print {
            @page {
                size: A4;
                margin: 20mm;
            }
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f1f1f1;
        }

        .container {
            max-width: 21cm;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border: 1px solid #ccc;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .kop img {
            width: 100%;
            height: auto;
            display: block;
            margin: 0 auto 10px;
        }

        h1, h2 {
            text-align: center;
        }

        .medicine-list table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }

        .medicine-list th, .medicine-list td {
            padding: 4px;
            border: 1px solid #ccc;
            text-align: center;
        }

        p {
            margin: 2px 0;
        }

        strong {
            font-weight: bold;
        }

        .signature-area {
            display: flex;
            justify-content: flex-end;
            margin-top: 40px;
        }

        .signature-box {
            position: relative;
            text-align: center;
            width: 150px;
        }

        .signature-box img.stempel {
    position: absolute;
    top: 10px;
    left: 50%;
    transform: translateX(-50%) rotate(-15deg);
    opacity: 0.3;
    width: 100px;
    z-index: 2; /* dinaikkan agar stempel tampil di depan */
}

.signature-box img.ttd {
    width: 90px;
    height: auto;
    position: relative;
    z-index: 1; /* tanda tangan di bawah stempel */
}
    </style>
</head>
<body>
<div class="container">

<?php
include '../koneksi.php';
$idtransaksi = $_GET['idtransaksi'];

// Ambil data transaksi beserta relasi
$query = mysqli_query($conn, "SELECT t.*, k.*, c.*, ks.namakasir 
    FROM transaksi t
    JOIN kendaraan k ON t.nopolisi = k.nopolisi
    JOIN customer c ON t.idcustomer = c.idcustomer
    JOIN kasir ks ON ks.idkasir = t.idkasir
    WHERE t.idtransaksi = '$idtransaksi'");
$data = mysqli_fetch_array($query);
$tanggal = date('d/m/Y', strtotime($data['tanggaltransaksi']));
?>

<!-- Kop -->
<div class="kop">
    <img src="../assets/kopsalas.png" alt="Kop Salas" />
</div>

<!-- Info Transaksi -->
<div style="margin-bottom: 3px;">
    <strong style="font-size: medium;">ID Transaksi: <?php echo htmlspecialchars($data['idtransaksi']); ?></strong>
</div>

<!-- Info Customer dan Kendaraan -->
<div style="margin-top: 20px; font-size: 0.9rem;">
    <div style="display: flex;">
        <div style="width: 70%;">
            <p>Nama: <?php echo htmlspecialchars($data['namacustomer']); ?></p>
            <p>HP: <?php echo htmlspecialchars($data['nohp']); ?></p>
            <p>Alamat: <?php echo htmlspecialchars($data['alamat']); ?></p>
        </div>
        <div style="width: 30%;">
            <p>Type: <?php echo htmlspecialchars($data['type']); ?></p>
            <p>No. Polisi: <?php echo htmlspecialchars($data['nopolisi']); ?></p>
            <p>DP: Rp <?php echo number_format($data['dp'], 0, ',', '.'); ?></p>
        </div>
    </div>
    
    <p style="text-align: left; margin-top: 10px;"><strong>Jakarta, <?php echo $tanggal; ?></strong></p>
    <hr style="margin-top: 10px; border: 1px solid #000;" />
</div>

<!-- Daftar Parts -->
<div class="medicine-list">
    <table>
        <thead>
            <tr>
                <th>Nama Parts</th>
                <th>Parts Number</th>
                <th>Qty</th>
                <th>Harga</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $query_parts = mysqli_query($conn, "SELECT p.namaparts, p.hargasatuan, Dt.qty, Dt.partsnumber 
                FROM detailtransaksi Dt
                JOIN part p ON Dt.partsnumber = p.partsnumber
                WHERE Dt.idtransaksi = '$idtransaksi'");
            $total = 0;
            $rowCount = 0;

            while ($data_parts = mysqli_fetch_array($query_parts)) {
                $harga = $data_parts['hargasatuan'] * $data_parts['qty'];
                $total += $harga;
                $rowCount++;
                echo "<tr>
                    <td style='text-align: start;'>" . htmlspecialchars($data_parts['namaparts']) . "</td>
                    <td style='text-align: start;'>" . htmlspecialchars($data_parts['partsnumber']) . "</td>
                    <td>" . intval($data_parts['qty']) . "</td>
                    <td>" . number_format($data_parts['hargasatuan'], 0, ',', '.') . "</td>
                </tr>";
            }
            for ($i = $rowCount; $i < 11; $i++) {
                echo "<tr><td>&nbsp;</td><td></td><td></td><td></td></tr>";
            }
            ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Total</strong></td>
                <td><?php echo number_format($total, 0, ',', '.'); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<!-- TTD -->
<?php
$fileKasir = strtolower(str_replace(' ', '-', $data['namakasir']));
$ttdPath = "../assets/ttd-$fileKasir.png";
?>
<div class="signature-area">
    <div class="signature-box">
        <strong>Hormat Kami,</strong><br>
        <img src="../assets/stemple2.png" class="stempel" alt="Stempel" />
        <img src="<?php echo htmlspecialchars($ttdPath); ?>" class="ttd" alt="TTD" /><br>
        <strong><?php echo htmlspecialchars($data['namakasir']); ?></strong>
    </div>
</div>

</div>

<script>
    window.onload = function () {
        window.print();
    };
</script>

</body>
</html>
