-- ===================================================
--  Database Aplikasi Tabungan Pribadi
--  SQL Script untuk membuat database dan tabel
-- ===================================================

-- 1. Buat Database
CREATE DATABASE IF NOT EXISTS db_tabungan;
USE db_tabungan;

-- 2. Tabel Users (untuk login)
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- 3. Tabel Transaksi
CREATE TABLE IF NOT EXISTS transaksi (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    tanggal DATE NOT NULL,
    jenis ENUM('masuk', 'keluar') NOT NULL,
    jumlah DECIMAL(15, 2) NOT NULL,
    keterangan VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_tanggal (tanggal)
);

-- 4. Masukkan data user demo
-- Username: admin, Password: 123456
INSERT INTO users (username, password, email) 
VALUES ('admin', '123456', 'admin@tabungan.local');

-- 5. Masukkan data transaksi contoh (opsional)
-- Data pemasukan
INSERT INTO transaksi (user_id, tanggal, jenis, jumlah, keterangan) 
VALUES 
(1, '2024-01-01', 'masuk', 5000000, 'Gaji Bulanan'),
(1, '2024-01-05', 'masuk', 1000000, 'Bonus Proyek'),
(1, '2024-01-15', 'masuk', 2000000, 'Freelance Pekerjaan');

-- Data pengeluaran
INSERT INTO transaksi (user_id, tanggal, jenis, jumlah, keterangan) 
VALUES 
(1, '2024-01-02', 'keluar', 500000, 'Listrik dan Air'),
(1, '2024-01-03', 'keluar', 300000, 'Makan Sehari-hari'),
(1, '2024-01-10', 'keluar', 200000, 'Bensin Kendaraan'),
(1, '2024-01-15', 'keluar', 1500000, 'Sewa Rumah'),
(1, '2024-01-20', 'keluar', 400000, 'Belanja Keperluan');

-- ===================================================
--  Query Bermanfaat untuk Analisis
-- ===================================================

-- Lihat total saldo untuk user tertentu
-- SELECT 
--     COALESCE(SUM(CASE 
--         WHEN jenis = 'masuk' THEN jumlah 
--         WHEN jenis = 'keluar' THEN -jumlah 
--     END), 0) as total_saldo
-- FROM transaksi
-- WHERE user_id = 1;

-- Lihat ringkasan pemasukan dan pengeluaran
-- SELECT 
--     SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as total_masuk,
--     SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as total_keluar
-- FROM transaksi
-- WHERE user_id = 1;

-- Lihat transaksi per bulan
-- SELECT 
--     DATE_FORMAT(tanggal, '%Y-%m') as bulan,
--     SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as masuk,
--     SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as keluar
-- FROM transaksi
-- WHERE user_id = 1
-- GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
-- ORDER BY bulan DESC;
