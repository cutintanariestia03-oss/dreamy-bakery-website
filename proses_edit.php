<?php include 'koneksi.php';
mysqli_query($conn, "UPDATE barang SET nama_barang='$_POST[nama]', kategori='$_POST[kategori]', harga='$_POST[harga]', stok='$_POST[stok]' WHERE id_barang='$_POST[id]'");
header("Location: data_barang.php"); ?>