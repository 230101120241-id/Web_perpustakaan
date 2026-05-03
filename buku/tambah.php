<?php
include '../koneksi.php';

if(isset($_POST['simpan'])){

    $kode  = $_POST['kode'];
    $judul = $_POST['judul'];
    $pengarang = $_POST['pengarang'];
    $gambar = $_POST['gambar'];

    // UPLOAD GAMBAR
    $nama_file = $_FILES['gambar']['name'];
    $tmp = $_FILES['gambar']['tmp_name'];

    move_uploaded_file($tmp, "../upload/".$nama_file);

    // kasih nama unik
    $nama_baru = time() . '_' . $nama_file;


    mysqli_query($koneksi, "INSERT INTO buku (kode_buku, judul, id_pengarang, gambar) 
                            VALUES ('$kode','$judul','$pengarang','$nama_baru')");

    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Tambah Buku</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">
<h3>Tambah Buku</h3>

<form method="POST" enctype="multipart/form-data">

    <div class="mb-3">
        <label>Kode Buku</label>
        <input type="text" name="kode" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Judul Buku</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Pengarang</label>
        <select name="pengarang" class="form-control">
            <?php
            $p = mysqli_query($koneksi,"SELECT * FROM pengarang");
            while($d = mysqli_fetch_array($p)){
            ?>
            <option value="<?= $d['id_pengarang']; ?>">
                <?= $d['nama_pengarang']; ?>
            </option>
            <?php } ?>
        </select>
    </div>

    <!-- 🔥 INPUT GAMBAR -->
    <div class="mb-3">
        <label>Upload Gambar</label>
        <input type="file" name="gambar" class="form-control" required>
    </div>

    <button name="simpan" class="btn btn-pink">Simpan</button>
    <a href="index.php" class="btn btn-secondary">Kembali</a>
</form>

</div>
</body>
</html>