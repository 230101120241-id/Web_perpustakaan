<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Anggota</title>
<link rel="stylesheet" href="../style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container-fluid">
<div class="row">

<?php include '../menu.php'; ?>

<div class="col-md-10 p-4">

<h3 class="mb-3">Data Anggota</h3>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered bg-white">
<tr>
    <th>NIM</th>
    <th>Nama</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($koneksi,"SELECT * FROM anggota");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['nim']; ?></td>
    <td><?= $d['nama']; ?></td>
    <td>
        <a href="edit.php?nim=<?= $d['nim']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?nim=<?= $d['nim']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>
</body>
</html>