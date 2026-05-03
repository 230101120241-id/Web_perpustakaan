<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard Perpustakaan</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="style.css">

<style>

/* ============================= */
/* FIX SIDEBAR (PAKSA PINK) */
/* ============================= */
.sidebar {
    background: linear-gradient(180deg, #F6BFD3, #f38bb5, #d63384);
}

/* ============================= */
/* CARD DASHBOARD WARNA */
/* ============================= */
.card-custom {
    border-radius: 15px;
    background: linear-gradient(135deg, #F6BFD3, #f38bb5);
    color: white;
    transition: 0.3s;
}

.card-custom:hover {
    transform: translateY(-5px);
}

/* ============================= */
/* ANIMASI BUTTON */
/* ============================= */
.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px) scale(1.03);
    box-shadow: 0 4px 10px rgba(0,0,0,0.2);
}

.btn:active {
    transform: scale(0.95);
}

</style>

</head>

<body>

<div class="container-fluid">
<div class="row">

    <!-- SIDEBAR -->
    <div class="col-md-2 sidebar">
        <h4>📚 Perpustakaan</h4>
        <hr>

        <!-- 🔥 PENTING: GANTI KE menu-btn -->
        <a href="index.php" class="menu-btn fw-bold">Dashboard</a>
        <a href="anggota/index.php" class="menu-btn">Anggota</a>
        <a href="pengarang/index.php" class="menu-btn">Pengarang</a>
        <a href="buku/index.php" class="menu-btn">Buku</a>
        <a href="peminjaman/index.php" class="menu-btn">Peminjaman</a>
    </div>

    <!-- CONTENT -->
    <div class="col-md-10 content-bg">
    <div class="p-4 content-inner">
        

        <h3 class="mb-4">📊 Dashboard</h3>

        <?php
        $anggota = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM anggota"));
        $buku = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM buku"));
        $pengarang = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM pengarang"));
        $peminjaman = mysqli_num_rows(mysqli_query($koneksi, "SELECT * FROM peminjaman"));
        ?>

        <!-- STAT CARD -->
        <div class="row text-center">

            <div class="col-md-3">
                <div class="card card-custom p-3">
                    <h6>🧑‍🎓 Anggota</h6>
                    <h2><?= $anggota; ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom p-3">
                    <h6>📚 Buku</h6>
                    <h2><?= $buku; ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom p-3">
                    <h6>✍️ Pengarang</h6>
                    <h2><?= $pengarang; ?></h2>
                </div>
            </div>

            <div class="col-md-3">
                <div class="card card-custom p-3">
                    <h6>📖 Peminjaman</h6>
                    <h2><?= $peminjaman; ?></h2>
                </div>
            </div>

        </div>

        <!-- DATA BUKU -->
        <h4 class="mt-5 mb-3">📚 Buku Terbaru</h4>

        <div class="row">

        <?php
        $data = mysqli_query($koneksi, "
            SELECT buku.*, pengarang.nama_pengarang 
            FROM buku 
            LEFT JOIN pengarang ON buku.id_pengarang = pengarang.id_pengarang
            ORDER BY kode_buku DESC LIMIT 4
        ");

        while($d = mysqli_fetch_array($data)){
        ?>

        <div class="col-md-6 mb-4">
            <div class="card card-custom p-3">

                <div class="row">
                    <div class="col-md-4">
                    <?php if(!empty($d['gambar']) && file_exists("upload/".$d['gambar'])){ ?>
                        <img src="upload/<?= $d['gambar']; ?>" 
                            class="img-fluid rounded"
                            style="height:150px; width:100%; object-fit:cover;">
                    <?php } else { ?>
                        <img src="https://via.placeholder.com/120x160" 
                            class="img-fluid rounded">
                    <?php } ?>
                    </div>

                    <div class="col-md-8">
                        <h5><?= $d['judul']; ?></h5>
                        <p class="text-light"><?= $d['nama_pengarang']; ?></p>

                        <a href="buku/edit.php?kode=<?= $d['kode_buku']; ?>" class="btn btn-warning btn-sm">Edit</a>
                        <a href="buku/hapus.php?kode=<?= $d['kode_buku']; ?>" 
                           onclick="return confirm('Hapus?')" 
                           class="btn btn-danger btn-sm">Hapus</a>
                    </div>
                </div>

            </div>
        </div>

        <?php } ?>

        </div>
    </div> <!-- content-inner -->
    </div> <!-- content-bg -->
    </div>

</div>
</div>

</body>
</html>