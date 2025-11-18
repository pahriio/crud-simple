<?php
include 'koneksi.php';

// Proses form ketika tombol submit ditekan
if (isset($_POST['submit'])) {
    $kode_buku = mysqli_real_escape_string($koneksi, $_POST['kode_buku']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
    $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);

    // Query insert data
    $query = "INSERT INTO buku (kode_buku, judul, pengarang, penerbit, tahun_terbit, stok) 
                VALUES ('$kode_buku', '$judul', '$pengarang', '$penerbit', '$tahun_terbit', '$stok')";
    
    if (mysqli_query($koneksi, $query)) {
        header("Location: index.php?pesan=sukses");
    } else {
        header("Location: index.php?pesan=gagal");
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku - Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
</head>
<body>
    <nav class="navbar navbar-dark bg-primary">
        <div class="container">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-book"></i> Perpustakaan Digital
            </span>
        </div>
    </nav>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h4 class="mb-0"><i class="bi bi-plus-circle"></i> Tambah Buku Baru</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="kode_buku" class="form-label">Kode Buku <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode_buku" name="kode_buku" 
                                        placeholder="Contoh: BK001" required>
                            </div>

                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="judul" name="judul" 
                                        placeholder="Masukkan judul buku" required>
                            </div>

                            <div class="mb-3">
                                <label for="pengarang" class="form-label">Pengarang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pengarang" name="pengarang" 
                                        placeholder="Masukkan nama pengarang" required>
                            </div>

                            <div class="mb-3">
                                <label for="penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="penerbit" name="penerbit" 
                                        placeholder="Masukkan nama penerbit" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" 
                                            placeholder="2024" min="1900" max="2100" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="stok" name="stok" 
                                            placeholder="0" min="0" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" name="submit" class="btn btn-primary">
                                    <i class="bi bi-save"></i> Simpan Data
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>