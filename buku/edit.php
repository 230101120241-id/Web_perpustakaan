<?php
include '../koneksi.php';

// ambil data berdasarkan kode buku
$data = mysqli_fetch_array(
    mysqli_query($koneksi, "SELECT * FROM buku WHERE kode_buku='$_GET[kode]'")
);
?>

<?php
if(isset($_POST['update'])){
    mysqli_query($koneksi, "
        UPDATE buku SET 
        judul='$_POST[judul]',
        id_pengarang='$_POST[pengarang]'
        WHERE kode_buku='$_GET[kode]'
    ");

    header("location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<div class="container mt-5">

<h3>Edit Buku</h3>

<form method="POST">
    <div class="mb-3">
        <label>Kode Buku</label>
        <input type="text" value="<?= $data['kode_buku']; ?>" class="form-control" disabled>
    </div>

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" value="<?= $data['judul']; ?>" class="form-control">
    </div>

    <div class="mb-3">
        <label>ID Pengarang</label>
        <input type="text" name="pengarang" value="<?= $data['id_pengarang']; ?>" class="form-control">
    </div>

    <button name="update" class="btn btn-warning">Update</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>