<?php include 'koneksi.php'; $id = $_GET['id']; $d = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'")); ?>
<!DOCTYPE html>
<html><head><title>Edit Menu</title><link rel="stylesheet" href="style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head>
<body>
    <div class="container form-box">
        <h2>✏️ EDIT RESEP</h2>
        <form action="proses_edit.php" method="POST">
            <input type="hidden" name="id" value="<?= $d['id_barang'] ?>">
            <label>Nama Kue</label><input type="text" name="nama" value="<?= $d['nama_barang'] ?>" required>
            <label>Jenis</label><select name="kategori"><option selected><?= $d['kategori'] ?></option><option>Tart</option><option>Roti</option><option>Pastry</option></select>
            <label>Harga</label><input type="number" name="harga" value="<?= $d['harga'] ?>" required>
            <label>Stok</label><input type="number" name="stok" value="<?= $d['stok'] ?>" required>
            <button type="submit" style="background:#fdcb6e;"><i class="fa-solid fa-check"></i> UPDATE MENU</button>
            <a href="data_barang.php" class="btn" style="background:#ccc; margin-top:10px; width:100%; text-align:center; color:#555;">Batal</a>
        </form>
    </div>
</body></html>