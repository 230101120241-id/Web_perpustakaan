<?php
include '../koneksi.php';
mysqli_query($koneksi,"DELETE FROM pengarang WHERE id_pengarang='$_GET[id]'");
header("location:index.php");
?>