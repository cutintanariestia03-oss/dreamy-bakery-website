<?php session_start(); include 'koneksi.php'; if (!isset($_SESSION['login'])) { header("Location: index.html"); exit; } ?>
<!DOCTYPE html>
<html>
<head><title>Stok Kue</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head>
<body>
    <div class="container">
        <div class="area-cetak"><h2>DREAMY BAKERY</h2><p>Laporan Stok Harian</p><hr></div>
        <center><h2>🍰 STOK KUE DREAMY</h2></center>

        <div class="no-print" style="margin-bottom: 20px; text-align: center;">
            <a href="data_barang.php" class="btn btn-add"><i class="fa-solid fa-box"></i> Stok</a>
            <a href="kasir.php" class="btn btn-edit"><i class="fa-solid fa-cash-register"></i> Kasir</a>
            <a href="riwayat.php" class="btn btn-print"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
            <a href="proses_logout.php" class="btn btn-del"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>

        <div style="display:flex; justify-content:space-between; margin-bottom:10px;" class="no-print">
            <div>
                <a href="tambah.html" class="btn btn-add"><i class="fa-solid fa-circle-plus"></i> Tambah Menu</a>
                <button onclick="window.print()" class="btn btn-print"><i class="fa-solid fa-print"></i> Cetak</button>
            </div>
            <input type="text" id="searchInput" onkeyup="cariBarang()" placeholder="Cari kue..." style="width:250px;">
        </div>

        <table id="tabelBarang">
            <thead><tr><th>No</th><th>Nama Kue</th><th>Jenis</th><th>Harga/Pcs</th><th>Sisa Stok</th><th class="no-print">Aksi</th></tr></thead>
            <tbody>
                <?php $no=1; $data = mysqli_query($conn, "SELECT * FROM barang ORDER BY id_barang DESC");
                while ($row = mysqli_fetch_assoc($data)) { ?>
                <tr>
                    <td><?= $no++; ?></td>
                    <td><b><?= $row['nama_barang']; ?></b></td>
                    <td><?= $row['kategori']; ?></td>
                    <td>Rp <?= number_format($row['harga']); ?></td>
                    <td><?= $row['stok']; ?> Pcs</td>
                    <td class="no-print">
                        <a href="edit.php?id=<?= $row['id_barang']; ?>" class="btn btn-edit"><i class="fa-solid fa-pen"></i></a>
                        <a href="proses_hapus.php?id=<?= $row['id_barang']; ?>" class="btn btn-del" onclick="konfirmasiHapus(event)"><i class="fa-solid fa-trash"></i></a>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
        <div class="area-cetak" style="float:right; margin-top:50px; text-align:center;"><p>Admin Dapur</p><br><br><p>( <?= $_SESSION['user']; ?> )</p></div>
    </div>
    <script src="script.js"></script>
</body>
</html>