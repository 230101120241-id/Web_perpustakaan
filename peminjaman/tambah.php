<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $nim   = $_POST['nim'];
    $buku  = $_POST['buku'];
    $tgl   = $_POST['tanggal'];

    mysqli_query($koneksi, "INSERT INTO peminjaman (nim, kode_buku, tanggal_pinjam) 
                            VALUES ('$nim','$buku','$tgl')");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Peminjaman</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>Tambah Peminjaman</h3>

<form method="POST">

    <div class="mb-3">
        <label>Anggota</label>
        <select name="nim" class="form-control">
            <?php
            $a = mysqli_query($koneksi,"SELECT * FROM anggota");
            while($d = mysqli_fetch_array($a)){
            ?>
            <option value="<?= $d['nim']; ?>">
                <?= $d['nama']; ?>
            </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Buku</label>
        <select name="buku" class="form-control">
            <?php
            $b = mysqli_query($koneksi,"SELECT * FROM buku");
            while($d = mysqli_fetch_array($b)){
            ?>
            <option value="<?= $d['kode_buku']; ?>">
                <?= $d['judul']; ?>
            </option>
            <?php } ?>
        </select>
    </div>

    <div class="mb-3">
        <label>Tanggal Pinjam</label>
        <input type="date" name="tanggal" class="form-control">
    </div>

    <button name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>