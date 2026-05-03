<?php
include '../koneksi.php';
mysqli_query($koneksi,"DELETE FROM peminjaman WHERE id_pinjam='$_GET[id]'");
header("location:index.php");
?>