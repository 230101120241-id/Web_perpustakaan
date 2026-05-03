<?php
$koneksi = mysqli_connect("localhost", "root", "", "web_perpustakaan");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>