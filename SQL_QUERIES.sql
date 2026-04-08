-- ═════════════════════════════════════════════════════════════════
-- QUERY SQL BERGUNA UNTUK ANALISIS DAN REPORTING
-- Aplikasi Tabungan Pribadi
-- ═════════════════════════════════════════════════════════════════

-- ═════════════════════════════════════════════════════════════════
-- 1. RINGKASAN KEUANGAN
-- ═════════════════════════════════════════════════════════════════

-- Total Saldo Semua User
SELECT 
    u.username,
    SUM(CASE WHEN t.jenis = 'masuk' THEN t.jumlah 
             WHEN t.jenis = 'keluar' THEN -t.jumlah 
             ELSE 0 END) as total_saldo
FROM users u
LEFT JOIN transaksi t ON u.id = t.user_id
GROUP BY u.id, u.username
ORDER BY total_saldo DESC;

-- Total Saldo User Tertentu (Ubah user_id)
SELECT 
    COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah 
                      WHEN jenis = 'keluar' THEN -jumlah 
                      ELSE 0 END), 0) as total_saldo
FROM transaksi
WHERE user_id = 1;

-- Ringkasan Pemasukan & Pengeluaran
SELECT 
    COUNT(CASE WHEN jenis = 'masuk' THEN 1 END) as jumlah_pemasukan,
    COUNT(CASE WHEN jenis = 'keluar' THEN 1 END) as jumlah_pengeluaran,
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as total_keluar,
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah 
             WHEN jenis = 'keluar' THEN -jumlah 
             ELSE 0 END) as saldo_akhir
FROM transaksi
WHERE user_id = 1;

-- ═════════════════════════════════════════════════════════════════
-- 2. ANALISIS BERDASARKAN WAKTU
-- ═════════════════════════════════════════════════════════════════

-- Ringkasan Per Bulan
SELECT 
    DATE_FORMAT(tanggal, '%Y-%m') as bulan,
    DATE_FORMAT(tanggal, '%M %Y') as bulan_text,
    COUNT(*) as jumlah_transaksi,
    SUM(CASE WHEN jenis = 'masuk' THEN 1 ELSE 0 END) as jumlah_masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN 1 ELSE 0 END) as jumlah_keluar,
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as total_keluar,
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah 
             WHEN jenis = 'keluar' THEN -jumlah 
             ELSE 0 END) as saldo_bulan
FROM transaksi
WHERE user_id = 1
GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
ORDER BY bulan DESC;

-- Ringkasan Per Minggu
SELECT 
    WEEK(tanggal) as minggu,
    DATE_FORMAT(MIN(tanggal), '%d %M %Y') as tgl_mulai,
    DATE_FORMAT(MAX(tanggal), '%d %M %Y') as tgl_akhir,
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as total_keluar
FROM transaksi
WHERE user_id = 1 AND YEAR(tanggal) = 2024
GROUP BY WEEK(tanggal)
ORDER BY minggu DESC;

-- Ringkasan Per Hari (7 Hari Terakhir)
SELECT 
    DATE_FORMAT(tanggal, '%d %M %Y (%W)') as hari,
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as keluar
FROM transaksi
WHERE user_id = 1 AND tanggal >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
GROUP BY DATE(tanggal)
ORDER BY tanggal DESC;

-- Transaksi Hari Ini
SELECT 
    DATE_FORMAT(tanggal, '%H:%i') as jam,
    jenis,
    jumlah,
    keterangan
FROM transaksi
WHERE user_id = 1 AND DATE(tanggal) = CURDATE()
ORDER BY tanggal DESC;

-- ═════════════════════════════════════════════════════════════════
-- 3. ANALISIS TREN
-- ═════════════════════════════════════════════════════════════════

-- Rata-rata Pemasukan Per Bulan
SELECT 
    AVG(total_masuk) as rata_rata_masuk
FROM (
    SELECT 
        DATE_FORMAT(tanggal, '%Y-%m') as bulan,
        SUM(jumlah) as total_masuk
    FROM transaksi
    WHERE user_id = 1 AND jenis = 'masuk'
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
) as summary;

-- Rata-rata Pengeluaran Per Bulan
SELECT 
    AVG(total_keluar) as rata_rata_keluar
FROM (
    SELECT 
        DATE_FORMAT(tanggal, '%Y-%m') as bulan,
        SUM(jumlah) as total_keluar
    FROM transaksi
    WHERE user_id = 1 AND jenis = 'keluar'
    GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
) as summary;

-- Persentase Pengeluaran dari Pemasukan
SELECT 
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END) as total_masuk,
    SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) as total_keluar,
    ROUND(
        (SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END) / 
         SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END)) * 100, 
        2
    ) as persen_keluar
FROM transaksi
WHERE user_id = 1;

-- ═════════════════════════════════════════════════════════════════
-- 4. TOP TRANSAKSI
-- ═════════════════════════════════════════════════════════════════

-- Top 5 Pemasukan Terbesar
SELECT 
    tanggal,
    jenis,
    jumlah,
    keterangan
FROM transaksi
WHERE user_id = 1 AND jenis = 'masuk'
ORDER BY jumlah DESC
LIMIT 5;

-- Top 5 Pengeluaran Terbesar
SELECT 
    tanggal,
    jenis,
    jumlah,
    keterangan
FROM transaksi
WHERE user_id = 1 AND jenis = 'keluar'
ORDER BY jumlah DESC
LIMIT 5;

-- Transaksi Terbaru (10 Transaksi Terakhir)
SELECT 
    id,
    DATE_FORMAT(tanggal, '%d-%m-%Y %H:%i') as tanggal,
    IF(jenis = 'masuk', '+', '-') as tipe,
    jumlah,
    keterangan
FROM transaksi
WHERE user_id = 1
ORDER BY tanggal DESC, id DESC
LIMIT 10;

-- ═════════════════════════════════════════════════════════════════
-- 5. STATISTIK DESKRIPTIF
-- ═════════════════════════════════════════════════════════════════

-- Statistik Pengeluaran (Min, Max, Rata-rata, Total)
SELECT 
    'PENGELUARAN' as kategori,
    COUNT(*) as jumlah_transaksi,
    MIN(jumlah) as pengeluaran_terkecil,
    MAX(jumlah) as pengeluaran_terbesar,
    ROUND(AVG(jumlah), 0) as rata_rata,
    SUM(jumlah) as total
FROM transaksi
WHERE user_id = 1 AND jenis = 'keluar';

-- Statistik Pemasukan (Min, Max, Rata-rata, Total)
SELECT 
    'PEMASUKAN' as kategori,
    COUNT(*) as jumlah_transaksi,
    MIN(jumlah) as pemasukan_terkecil,
    MAX(jumlah) as pemasukan_terbesar,
    ROUND(AVG(jumlah), 0) as rata_rata,
    SUM(jumlah) as total
FROM transaksi
WHERE user_id = 1 AND jenis = 'masuk';

-- ═════════════════════════════════════════════════════════════════
-- 6. LAPORAN CUSTOM
-- ═════════════════════════════════════════════════════════════════

-- Laporan Bulanan Detail
SELECT 
    DATE_FORMAT(tanggal, '%M %Y') as bulan,
    COUNT(*) as total_transaksi,
    SUM(CASE WHEN jenis = 'masuk' THEN 1 ELSE 0 END) as masuk_count,
    SUM(CASE WHEN jenis = 'keluar' THEN 1 ELSE 0 END) as keluar_count,
    FORMAT(SUM(CASE WHEN jenis = 'masuk' THEN jumlah ELSE 0 END), 0) as masuk_total,
    FORMAT(SUM(CASE WHEN jenis = 'keluar' THEN jumlah ELSE 0 END), 0) as keluar_total,
    FORMAT(SUM(CASE WHEN jenis = 'masuk' THEN jumlah 
                    WHEN jenis = 'keluar' THEN -jumlah 
                    ELSE 0 END), 0) as saldo
FROM transaksi
WHERE user_id = 1
GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
ORDER BY tanggal DESC;

-- Laporan Semua Transaksi Terformat
SELECT 
    id,
    DATE_FORMAT(tanggal, '%d/%m/%Y') as tanggal,
    UPPER(jenis) as jenis,
    FORMAT(jumlah, 0) as jumlah,
    keterangan,
    DATE_FORMAT(created_at, '%d/%m/%Y %H:%i') as waktu_input
FROM transaksi
WHERE user_id = 1
ORDER BY tanggal DESC, id DESC;

-- ═════════════════════════════════════════════════════════════════
-- 7. QUERY UNTUK DASHBOARD
-- ═════════════════════════════════════════════════════════════════

-- Widget Saldo (untuk dashboard)
SELECT 
    SUM(CASE WHEN jenis = 'masuk' THEN jumlah 
             WHEN jenis = 'keluar' THEN -jumlah 
             ELSE 0 END) as saldo
FROM transaksi
WHERE user_id = 1;

-- Widget Pemasukan Bulan Ini
SELECT 
    SUM(jumlah) as pemasukan
FROM transaksi
WHERE user_id = 1 
    AND jenis = 'masuk' 
    AND MONTH(tanggal) = MONTH(CURDATE())
    AND YEAR(tanggal) = YEAR(CURDATE());

-- Widget Pengeluaran Bulan Ini
SELECT 
    SUM(jumlah) as pengeluaran
FROM transaksi
WHERE user_id = 1 
    AND jenis = 'keluar' 
    AND MONTH(tanggal) = MONTH(CURDATE())
    AND YEAR(tanggal) = YEAR(CURDATE());

-- ═════════════════════════════════════════════════════════════════
-- 8. MAINTENANCE & UTILITAS
-- ═════════════════════════════════════════════════════════════════

-- Cek jumlah transaksi per user
SELECT 
    u.id,
    u.username,
    COUNT(t.id) as jumlah_transaksi
FROM users u
LEFT JOIN transaksi t ON u.id = t.user_id
GROUP BY u.id, u.username
ORDER BY jumlah_transaksi DESC;

-- Cek data duplikat (jika ada)
SELECT 
    tanggal, 
    jenis, 
    jumlah, 
    keterangan,
    COUNT(*) as duplikat
FROM transaksi
WHERE user_id = 1
GROUP BY tanggal, jenis, jumlah, keterangan
HAVING COUNT(*) > 1;

-- Transaksi tanpa user (orphan data - jika ada)
SELECT 
    t.id,
    t.user_id,
    t.tanggal,
    t.jenis,
    t.jumlah
FROM transaksi t
LEFT JOIN users u ON t.user_id = u.id
WHERE u.id IS NULL;

-- ═════════════════════════════════════════════════════════════════

CATATAN PENGGUNAAN:
1. Ganti "user_id = 1" dengan ID user yang sesuai
2. Jalankan query di Database > SQL Tab di phpMyAdmin
3. Format currency dengan FORMAT(jumlah, 0) atau ROUND(jumlah, 2)
4. Timezone bisa disesuaikan dengan CONVERT_TZ()

═════════════════════════════════════════════════════════════════
