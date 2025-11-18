<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Ambil data buku berdasarkan ID
$query = "SELECT * FROM buku WHERE id = '$id'";
$result = mysqli_query($koneksi, $query);
$data = mysqli_fetch_assoc($result);

// Proses form ketika tombol submit ditekan
if (isset($_POST['submit'])) {
    $kode_buku = mysqli_real_escape_string($koneksi, $_POST['kode_buku']);
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $pengarang = mysqli_real_escape_string($koneksi, $_POST['pengarang']);
    $penerbit = mysqli_real_escape_string($koneksi, $_POST['penerbit']);
    $tahun_terbit = mysqli_real_escape_string($koneksi, $_POST['tahun_terbit']);
    $stok = mysqli_real_escape_string($koneksi, $_POST['stok']);

    // Query update data
    $query_update = "UPDATE buku SET 
                    kode_buku = '$kode_buku',
                    judul = '$judul',
                    pengarang = '$pengarang',
                    penerbit = '$penerbit',
                    tahun_terbit = '$tahun_terbit',
                    stok = '$stok'
                    WHERE id = '$id'";
    
    if (mysqli_query($koneksi, $query_update)) {
        header("Location: index.php?pesan=update");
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
    <title>Edit Buku - Perpustakaan</title>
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
                    <div class="card-header bg-warning text-white">
                        <h4 class="mb-0"><i class="bi bi-pencil-square"></i> Edit Data Buku</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="">
                            <div class="mb-3">
                                <label for="kode_buku" class="form-label">Kode Buku <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="kode_buku" name="kode_buku" 
                                        value="<?php echo $data['kode_buku']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="judul" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="judul" name="judul" 
                                        value="<?php echo $data['judul']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="pengarang" class="form-label">Pengarang <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="pengarang" name="pengarang" 
                                        value="<?php echo $data['pengarang']; ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="penerbit" class="form-label">Penerbit <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="penerbit" name="penerbit" 
                                        value="<?php echo $data['penerbit']; ?>" required>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="tahun_terbit" class="form-label">Tahun Terbit <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit" 
                                            value="<?php echo $data['tahun_terbit']; ?>" min="1900" max="2100" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="stok" class="form-label">Stok <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="stok" name="stok" 
                                            value="<?php echo $data['stok']; ?>" min="0" required>
                                </div>
                            </div>

                            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                                <a href="index.php" class="btn btn-secondary">
                                    <i class="bi bi-arrow-left"></i> Kembali
                                </a>
                                <button type="submit" name="submit" class="btn btn-warning text-white">
                                    <i class="bi bi-save"></i> Update Data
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