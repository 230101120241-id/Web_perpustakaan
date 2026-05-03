<?php
include '../koneksi.php';

// hapus data berdasarkan kode buku
mysqli_query($koneksi, "DELETE FROM buku WHERE kode_buku='$_GET[kode]'");

// kembali ke halaman buku
header("location:index.php");
?>