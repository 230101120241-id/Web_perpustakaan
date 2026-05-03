<?php
include '../koneksi.php';
$data=mysqli_fetch_array(mysqli_query($koneksi,"SELECT * FROM pengarang WHERE id_pengarang='$_GET[id]'"));
?>

<?php
if(isset($_POST['update'])){
mysqli_query($koneksi,"UPDATE pengarang SET nama_pengarang='$_POST[nama]' WHERE id_pengarang='$_GET[id]'");
header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Pengarang</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

<h3>Edit Pengarang</h3>

<form method="POST">
    <div class="mb-3">
        <label>ID Pengarang</label>
        <input type="text" value="<?= $data['id_pengarang']; ?>" class="form-control" disabled>
    </div>

    <div class="mb-3">
        <label>Nama Pengarang</label>
        <input type="text" name="nama" value="<?= $data['nama_pengarang']; ?>" class="form-control">
    </div>

    <button name="update" class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>