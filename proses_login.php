<?php
session_start(); include 'koneksi.php';
$u = $_POST['username']; $p = $_POST['password'];
$q = mysqli_query($conn, "SELECT * FROM users WHERE username='$u' AND password='$p'");
if (mysqli_num_rows($q) > 0) { $_SESSION['login'] = true; $_SESSION['user'] = $u; header("Location: data_barang.php"); }
else { echo "<script>alert('Login Gagal!'); window.location='index.html';</script>"; }
?>