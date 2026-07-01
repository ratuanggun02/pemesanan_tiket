
CREATE DATABASE db_pemesanan_tiket_museum;
USE db_pemesanan_tiket_museum;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nim VARCHAR(20) NOT NULL UNIQUE,
    nama_lengkap VARCHAR(100) NOT NULL,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin','petugas') NOT NULL DEFAULT 'petugas',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS pemesanan (
    id VARCHAR(20) PRIMARY KEY,
    nama_pemesan VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    no_telp VARCHAR(20) NOT NULL,
    nama_museum VARCHAR(100) NOT NULL,
    tanggal_kunjungan DATE NOT NULL,
    jumlah_tiket INT NOT NULL DEFAULT 1,
    harga_satuan INT NOT NULL DEFAULT 25000,
    total_harga INT NOT NULL DEFAULT 0,
    status_pembayaran ENUM('Belum Bayar','Sudah Bayar') NOT NULL DEFAULT 'Belum Bayar',
    bukti_pembayaran VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (nim, nama_lengkap, username, password, role) VALUES
('251011700044', 'Ratu Anggun', 'ratuanggun', '$2y$10$replace.this.hash.run.seed_user.php', 'admin');

INSERT INTO pemesanan (id, nama_pemesan, email, no_telp, nama_museum, tanggal_kunjungan, jumlah_tiket, harga_satuan, total_harga, status_pembayaran, bukti_pembayaran) VALUES
('251011700044', 'Ratu Anggun', 'ratu.anggun@gmail.com', '081234567001', 'Museum Nasional Indonesia', '2026-07-05', 2, 25000, 50000, 'Sudah Bayar', NULL),
('251011700045', 'Bagas Saputra', 'bagas.saputra@gmail.com', '081234567002', 'Museum Fatahillah', '2026-07-06', 3, 20000, 60000, 'Sudah Bayar', NULL),
('251011700046', 'Citra Lestari', 'citra.lestari@gmail.com', '081234567003', 'Museum Geologi Bandung', '2026-07-08', 1, 15000, 15000, 'Belum Bayar', NULL),
('251011700047', 'Dimas Pratama', 'dimas.pratama@gmail.com', '081234567004', 'Museum Wayang', '2026-07-10', 4, 20000, 80000, 'Sudah Bayar', NULL),
('251011700048', 'Eka Wulandari', 'eka.wulandari@gmail.com', '081234567005', 'Museum Nasional Indonesia', '2026-07-12', 2, 25000, 50000, 'Belum Bayar', NULL);
