<?php include '../koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Data Peminjaman</title>
<link rel="stylesheet" href="../style.css">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container-fluid">
<div class="row">

<?php include '../menu.php'; ?>

<div class="col-md-10 p-4">

<h3 class="mb-3">🔄Data Peminjaman</h3>
<a href="tambah.php" class="btn btn-primary mb-3">+ Tambah</a>

<table class="table table-bordered bg-white">
<tr>
    <th>ID</th>
    <th>NIM</th>
    <th>Kode Buku</th>
    <th>Tanggal</th>
    <th>Aksi</th>
</tr>

<?php
$data = mysqli_query($koneksi,"SELECT * FROM peminjaman");
while($d = mysqli_fetch_array($data)){
?>
<tr>
    <td><?= $d['id_pinjam']; ?></td>
    <td><?= $d['nim']; ?></td>
    <td><?= $d['kode_buku']; ?></td>
    <td><?= $d['tanggal_pinjam']; ?></td>
    <td>
        <a href="hapus.php?id=<?= $d['id_pinjam']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
    </td>
</tr>
<?php } ?>

</table>

</div>
</div>
</div>
</body>
</html>