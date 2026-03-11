<?php
include 'koneksi.php';
$id = $_POST['id_kue']; $qty = $_POST['qty'];
$cek = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM barang WHERE id_barang='$id'"));

if ($cek['stok'] < $qty) { echo "<script>alert('Stok Kurang!'); window.location='kasir.php';</script>"; exit; }

$total = $cek['harga'] * $qty; $nama = $cek['nama_barang']; $harga = $cek['harga'];
mysqli_query($conn, "INSERT INTO penjualan (nama_kue, harga_satuan, jumlah, total_bayar) VALUES ('$nama', '$harga', '$qty', '$total')");
mysqli_query($conn, "UPDATE barang SET stok = stok - $qty WHERE id_barang='$id'");

echo "<script>alert('Berhasil! Total: Rp ".number_format($total)."'); window.location='riwayat.php';</script>";
?>