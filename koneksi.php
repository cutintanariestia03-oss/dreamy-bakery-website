<?php
$conn = mysqli_connect("localhost", "root", "", "db_bakery");
if (!$conn) { die("Gagal Konek Database: " . mysqli_connect_error()); }
?>