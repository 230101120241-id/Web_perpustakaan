<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Buku</title>
<link rel="stylesheet" href="../style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container-fluid">
<div class="row">

<?php include '../menu.php'; ?>

<div class="col-md-10 p-4">

<h3>📚 Data Buku</h3>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah</a>

<div class="row">

<?php
$data = mysqli_query($koneksi,"
SELECT buku.*, pengarang.nama_pengarang 
FROM buku 
LEFT JOIN pengarang ON buku.id_pengarang = pengarang.id_pengarang
");

while($d = mysqli_fetch_array($data)){
?>

<div class="col-md-6 mb-4">
<div class="card p-3">

<h5><?= $d['judul']; ?></h5>
<p><?= $d['nama_pengarang']; ?></p>

<a href="edit.php?kode=<?= $d['kode_buku']; ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="hapus.php?kode=<?= $d['kode_buku']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>

</div>
</div>

<?php } ?>

</div>

</div>
</div>
</div>
</body>
</html>