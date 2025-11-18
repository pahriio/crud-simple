-- Buat database
CREATE DATABASE IF NOT EXISTS perpustakaan;
USE perpustakaan;

-- Buat tabel buku
CREATE TABLE IF NOT EXISTS buku (
    id INT(11) AUTO_INCREMENT PRIMARY KEY,
    kode_buku VARCHAR(50) NOT NULL,
    judul VARCHAR(200) NOT NULL,
    pengarang VARCHAR(100) NOT NULL,
    penerbit VARCHAR(100) NOT NULL,
    tahun_terbit INT(4) NOT NULL,
    stok INT(11) NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert data contoh
INSERT INTO buku (kode_buku, judul, pengarang, penerbit, tahun_terbit, stok) VALUES
('BK001', 'Laskar Pelangi', 'Andrea Hirata', 'Bentang Pustaka', 2005, 15),
('BK002', 'Bumi Manusia', 'Pramoedya Ananta Toer', 'Hasta Mitra', 1980, 10),
('BK003', 'Negeri 5 Menara', 'Ahmad Fuadi', 'Gramedia', 2009, 12),
('BK004', 'Perahu Kertas', 'Dee Lestari', 'Bentang Pustaka', 2009, 8),
('BK005', 'Sang Pemimpi', 'Andrea Hirata', 'Bentang Pustaka', 2006, 20);