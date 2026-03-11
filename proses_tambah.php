<?php include 'koneksi.php';
mysqli_query($conn, "INSERT INTO barang VALUES (NULL, '$_POST[nama]', '$_POST[kategori]', '$_POST[harga]', '$_POST[stok]')");
header("Location: data_barang.php"); ?>