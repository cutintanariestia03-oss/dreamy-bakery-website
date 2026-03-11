<?php session_start(); include 'koneksi.php'; if (!isset($_SESSION['login'])) { header("Location: index.html"); exit; } ?>
<!DOCTYPE html>
<html><head><title>Laporan</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head>
<body>
    <div class="container">
        <div class="area-cetak"><h2>DREAMY BAKERY</h2><p>Laporan Pendapatan</p><hr></div>
        <center><h2>📜 RIWAYAT PENJUALAN</h2></center>
        
        <div class="no-print" style="margin-bottom: 20px; text-align: center;">
            <a href="data_barang.php" class="btn btn-add"><i class="fa-solid fa-box"></i> Stok</a>
            <a href="kasir.php" class="btn btn-edit"><i class="fa-solid fa-cash-register"></i> Kasir</a>
            <a href="riwayat.php" class="btn btn-print"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
            <a href="proses_logout.php" class="btn btn-del"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>

        <button onclick="window.print()" class="btn btn-print no-print" style="width: auto; margin-bottom:10px;"><i class="fa-solid fa-print"></i> Cetak Laporan</button>

        <table>
            <thead><tr><th>No</th><th>Tanggal</th><th>Menu Terjual</th><th>Jml</th><th>Total Uang</th></tr></thead>
            <tbody>
                <?php $no=1; $data = mysqli_query($conn, "SELECT * FROM penjualan ORDER BY id_jual DESC");
                while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++; ?></td><td><?= $row['tanggal']; ?></td>
                    <td><b><?= $row['nama_kue']; ?></b></td><td><?= $row['jumlah']; ?></td>
                    <td style="color:green; font-weight:bold;">Rp <?= number_format($row['total_bayar']); ?></td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>
</body></html>