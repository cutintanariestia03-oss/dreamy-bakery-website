<?php session_start(); include 'koneksi.php'; if (!isset($_SESSION['login'])) { header("Location: index.html"); exit; } ?>
<!DOCTYPE html>
<html><head><title>Kasir</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head>
<body>
    <div class="container">
        <center><h2>🏪 KASIR TRANSAKSI</h2></center>
        <div class="no-print" style="margin-bottom: 20px; text-align: center;">
            <a href="data_barang.php" class="btn btn-add"><i class="fa-solid fa-box"></i> Stok</a>
            <a href="kasir.php" class="btn btn-edit"><i class="fa-solid fa-cash-register"></i> Kasir</a>
            <a href="riwayat.php" class="btn btn-print"><i class="fa-solid fa-clock-rotate-left"></i> Riwayat</a>
            <a href="proses_logout.php" class="btn btn-del"><i class="fa-solid fa-right-from-bracket"></i> Logout</a>
        </div>
        <div class="form-box">
            <form action="proses_bayar.php" method="POST">
                <label>Pilih Kue</label>
                <select name="id_kue" required>
                    <option value="">-- Pilih Menu --</option>
                    <?php $kue = mysqli_query($conn, "SELECT * FROM barang ORDER BY nama_barang ASC");
                    while($k = mysqli_fetch_assoc($kue)){ echo "<option value='".$k['id_barang']."'>".$k['nama_barang']." (Stok: ".$k['stok'].")</option>"; } ?>
                </select>
                <label>Jumlah Beli</label><input type="number" name="qty" min="1" required placeholder="Berapa pcs?">
                <button type="submit" style="background: #a29bfe;"><i class="fa-solid fa-cart-shopping"></i> PROSES BAYAR</button>
            </form>
        </div>
    </div>
</body></html>