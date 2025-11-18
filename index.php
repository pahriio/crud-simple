<?php
include 'koneksi.php';

// Ambil data buku dari database
$query = "SELECT * FROM buku ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Data Buku Perpustakaan</title>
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
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow">
                    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">Data Buku Perpustakaan</h4>
                        <a href="tambah.php" class="btn btn-light btn-sm">
                            <i class="bi bi-plus-circle"></i> Tambah Buku Baru
                        </a>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_GET['pesan'])): ?>
                            <?php if ($_GET['pesan'] == "sukses"): ?>
                                <div class="alert alert-success alert-dismissible fade show" role="alert">
                                    <strong>Berhasil!</strong> Data buku berhasil disimpan.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php elseif ($_GET['pesan'] == "update"): ?>
                                <div class="alert alert-info alert-dismissible fade show" role="alert">
                                    <strong>Berhasil!</strong> Data buku berhasil diperbarui.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php elseif ($_GET['pesan'] == "hapus"): ?>
                                <div class="alert alert-warning alert-dismissible fade show" role="alert">
                                    <strong>Berhasil!</strong> Data buku berhasil dihapus.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php elseif ($_GET['pesan'] == "gagal"): ?>
                                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                    <strong>Gagal!</strong> Terjadi kesalahan saat memproses data.
                                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                        <div class="table-responsive">
                            <table class="table table-striped table-hover">
                                <thead class="table-primary">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th width="12%">Kode Buku</th>
                                        <th width="25%">Judul</th>
                                        <th width="18%">Pengarang</th>
                                        <th width="15%">Penerbit</th>
                                        <th width="10%">Tahun</th>
                                        <th width="8%">Stok</th>
                                        <th width="15%">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    if (mysqli_num_rows($result) > 0):
                                        $no = 1;
                                        while($data = mysqli_fetch_assoc($result)): 
                                    ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><span class="badge bg-secondary"><?php echo $data['kode_buku']; ?></span></td>
                                            <td><?php echo $data['judul']; ?></td>
                                            <td><?php echo $data['pengarang']; ?></td>
                                            <td><?php echo $data['penerbit']; ?></td>
                                            <td><?php echo $data['tahun_terbit']; ?></td>
                                            <td><span class="badge bg-success"><?php echo $data['stok']; ?></span></td>
                                            <td>
                                                <a href="edit.php?id=<?php echo $data['id']; ?>" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil-square"></i>
                                                </a>
                                                <a href="delete.php?id=<?php echo $data['id']; ?>" 
                                                    class="btn btn-danger btn-sm" 
                                                    onclick="return confirm('Yakin ingin menghapus buku ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php 
                                        endwhile;
                                    else: 
                                    ?>
                                        <tr>
                                            <td colspan="8" class="text-center">Tidak ada data buku</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <div class="card-footer text-muted">
                        Total Buku: <strong><?php echo mysqli_num_rows($result); ?></strong> item
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center mt-5 mb-3">
        <p class="text-muted">&copy; 2025 Sistem Perpustakaan Digital</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>