<?php
include '../koneksi.php';

$nim = $_GET['nim'];
$data = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM anggota WHERE nim='$nim'"));

if(isset($_POST['update'])){
    $nama = $_POST['nama'];

    mysqli_query($koneksi, "UPDATE anggota SET nama='$nama' WHERE nim='$nim'");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Anggota</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

<h3>Edit Anggota</h3>

<form method="POST">
    <div class="mb-3">
        <label>NIM</label>
        <input type="text" value="<?= $data['nim']; ?>" class="form-control" disabled>
    </div>

    <div class="mb-3">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $data['nama']; ?>" class="form-control">
    </div>

    <button name="update" class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>