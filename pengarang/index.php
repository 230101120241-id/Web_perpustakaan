<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Pengarang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="/web_perpustakaan/style.css">
</head>

<body>
<div class="container-fluid">
<div class="row">

<?php include '../menu.php'; ?>

<div class="col-md-10 p-4">

<h3 class="mb-3">✍️ Data Pengarang</h3>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered">
<tr>
    <th>ID</th>
    <th>Nama Pengarang</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($koneksi,"SELECT * FROM pengarang");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['id_pengarang']; ?></td>
    <td><?= $d['nama_pengarang']; ?></td>
    <td>
        <a href="edit.php?id=<?= $d['id_pengarang']; ?>" class="btn btn-warning btn-sm">Edit</a>
        <a href="hapus.php?id=<?= $d['id_pengarang']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>
</body>
</html>