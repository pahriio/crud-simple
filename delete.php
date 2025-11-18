<?php
include 'koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Query delete data
$query = "DELETE FROM buku WHERE id = '$id'";

if (mysqli_query($koneksi, $query)) {
    header("Location: index.php?pesan=hapus");
} else {
    header("Location: index.php?pesan=gagal");
}
?>