<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){
    $id_pengarang = $_POST['id'];
    $nama = $_POST['nama'];

    mysqli_query($koneksi, "INSERT INTO pengarang (id_pengarang, nama_pengarang) VALUES ('$id_pengarang', '$nama')");
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Pengarang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>Tambah Pengarang</h3>

<form method="POST">
    <div class="mb-3">
        <label>ID Pengarang</label>
        <input type="text" name="id" class="form-control" required>
        <label>Nama Pengarang</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <button name="simpan" class="btn btn-success">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>
</div>

</body>
</html>