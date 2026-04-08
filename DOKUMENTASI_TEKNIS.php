<?php
/**
 * ============================================
 * DOKUMENTASI TEKNIS APLIKASI TABUNGAN
 * ============================================
 * 
 * File ini adalah referensi teknis untuk developer.
 * Buka file ini dengan text editor, jangan dijalankan di browser.
 */

/**
 * ============================================
 * 1. ALUR LOGIN
 * ============================================
 * 
 * Proses Login:
 * 1. User akses login.php
 * 2. Form POST dengan username & password
 * 3. Query ke tabel users untuk verifikasi
 * 4. Jika cocok: set $_SESSION['user_id'] dan $_SESSION['username']
 * 5. Redirect ke index.php
 * 6. Jika tidak cocok: tampilkan error message
 * 
 * Session Management:
 * - Session dimulai di koneksi.php
 * - Setiap file cek isset($_SESSION['user_id'])
 * - Jika tidak ada: redirect ke login.php
 * - Session destroy di logout.php
 */

/**
 * ============================================
 * 2. ALUR DASHBOARD (index.php)
 * ============================================
 * 
 * Proses:
 * 1. Cek login (redirect jika belum login)
 * 2. Query 1: Hitung total saldo
 *    SELECT SUM(CASE WHEN jenis='masuk' THEN jumlah 
 *                   WHEN jenis='keluar' THEN -jumlah END)
 * 
 * 3. Query 2: Hitung total pemasukan
 *    SELECT SUM(jumlah) WHERE jenis='masuk'
 * 
 * 4. Query 3: Hitung total pengeluaran
 *    SELECT SUM(jumlah) WHERE jenis='keluar'
 * 
 * 5. Query 4: Ambil 50 transaksi terakhir
 *    SELECT * ORDER BY tanggal DESC, id DESC LIMIT 50
 * 
 * 6. Display statistik dalam 3 card (Primary, Success, Danger)
 * 7. Display tabel transaksi dengan tombol hapus
 */

/**
 * ============================================
 * 3. ALUR TAMBAH TRANSAKSI (tambah.php)
 * ============================================
 * 
 * Proses:
 * 1. Tampilkan form dengan field:
 *    - Tanggal (date input)
 *    - Jenis (select: masuk/keluar)
 *    - Jumlah (number input)
 *    - Keterangan (textarea)
 * 
 * 2. Jika form di-submit (POST):
 *    a. Validasi field tidak kosong
 *    b. Validasi jumlah > 0
 *    c. Jika error: tampilkan pesan error
 *    d. Jika valid: INSERT ke database
 *    e. Jika sukses: tampilkan pesan sukses
 * 
 * 3. Query INSERT:
 *    INSERT INTO transaksi 
 *    (user_id, tanggal, jenis, jumlah, keterangan) 
 *    VALUES (?, ?, ?, ?, ?)
 * 
 * 4. Gunakan Prepared Statement untuk keamanan
 */

/**
 * ============================================
 * 4. ALUR HAPUS TRANSAKSI (hapus.php)
 * ============================================
 * 
 * Proses:
 * 1. Terima parameter id dari URL: ?id=123
 * 2. Validasi id tidak kosong
 * 3. Cek apakah transaksi dengan id tersebut milik user yang login
 *    Query: SELECT id FROM transaksi WHERE id=? AND user_id=?
 * 4. Jika tidak ditemukan: redirect ke index (security)
 * 5. Jika ditemukan: hapus transasksi
 *    Query: DELETE FROM transaksi WHERE id=? AND user_id=?
 * 6. Redirect kembali ke index.php
 */

/**
 * ============================================
 * 5. FORMAT RUPIAH
 * ============================================
 * 
 * Function: format_rupiah($jumlah)
 * Return: "Rp XXX.XXX"
 * 
 * Contoh:
 * format_rupiah(5000000) -> "Rp 5.000.000"
 * format_rupiah(150000) -> "Rp 150.000"
 * 
 * Digunakan di:
 * - index.php (tampilkan statistik dan tabel)
 */

/**
 * ============================================
 * 6. PREPARED STATEMENT (Keamanan)
 * ============================================
 * 
 * Semua query menggunakan Prepared Statement
 * untuk mencegah SQL Injection.
 * 
 * Format:
 * $query = "SELECT * FROM table WHERE id = ?";
 * $stmt = $conn->prepare($query);
 * $stmt->bind_param("i", $id);  // i=integer, s=string, d=decimal
 * $stmt->execute();
 * $result = $stmt->get_result();
 * 
 * Parameter Types:
 * "i" = Integer
 * "s" = String
 * "d" = Double/Decimal
 * "b" = Blob
 */

/**
 * ============================================
 * 7. STRUKTUR RESPONSE
 * ============================================
 * 
 * Data saldo ditampilkan dalam 3 card:
 * 
 * Card 1 - TOTAL SALDO (Primary - Blue)
 * ├─ Nilai: Pemasukan - Pengeluaran
 * ├─ Warna: #667eea
 * └─ Icon: 💰
 * 
 * Card 2 - TOTAL PEMASUKAN (Success - Green)
 * ├─ Nilai: SUM(jumlah) WHERE jenis='masuk'
 * ├─ Warna: #48bb78
 * └─ Icon: 📈
 * 
 * Card 3 - TOTAL PENGELUARAN (Danger - Red)
 * ├─ Nilai: SUM(jumlah) WHERE jenis='keluar'
 * ├─ Warna: #f56565
 * └─ Icon: 📉
 */

/**
 * ============================================
 * 8. TABEL TRANSAKSI FORMAT
 * ============================================
 * 
 * Kolom:
 * | No | Tanggal (dd-mm-yyyy) | Jenis (Badge) | Keterangan | 
 * | Jumlah (Rp) | Aksi (Tombol Hapus) |
 * 
 * Row hover: background berubah menjadi #f8f9fa
 * Jenis display:
 * - Masuk: <span class="badge bg-success">Masuk</span>
 * - Keluar: <span class="badge bg-danger">Keluar</span>
 * 
 * Jumlah color:
 * - Masuk: text-success (hijau) + "+"
 * - Keluar: text-danger (merah) + "-"
 */

/**
 * ============================================
 * 9. VALIDASI INPUT
 * ============================================
 * 
 * Di tambah.php:
 * ✓ Semua field harus diisi (required)
 * ✓ Jumlah harus number > 0
 * ✓ Tanggal harus valid date
 * ✓ Jenis harus 'masuk' atau 'keluar'
 * 
 * Pesan Error:
 * - "Semua field harus diisi!"
 * - "Jumlah harus lebih dari 0!"
 */

/**
 * ============================================
 * 10. BOOTSTRAP CLASSES YANG DIGUNAKAN
 * ============================================
 * 
 * Grid:
 * - .container (max-width: 1200px)
 * - .row (flex container)
 * - .col-md-4, .col-md-6, .col-md-12 (responsive columns)
 * - .table-responsive (horizontal scroll di mobile)
 * 
 * Components:
 * - .navbar, .navbar-brand, .nav-link
 * - .card, .card-header, .card-body, .card-title
 * - .table, .badge, .btn
 * - .alert, .alert-success, .alert-danger, .alert-info
 * - .form-control, .form-select, .form-label
 * 
 * Utilities:
 * - .mt-5, .mb-3, .mb-4 (margin)
 * - .text-center, .text-end, .text-muted
 * - .py-3, .px-3 (padding)
 * - .fw-bold (font-weight)
 * - .display-flex, .justify-content-center, .align-items-center
 */

/**
 * ============================================
 * 11. CSS CUSTOM
 * ============================================
 * 
 * Override Bootstrap:
 * - Primary color: #667eea (bukan #0d6efd)
 * - Card shadow: 0 4px 12px rgba(0,0,0,0.08)
 * - Button radius: 6px (bukan default)
 * - Navbar shadow: 0 2px 8px rgba(0,0,0,0.1)
 * 
 * Effects:
 * - Card hover: translateY(-5px) + shadow increase
 * - Button hover: color change
 * - Table row hover: background color change
 * - Link hover: underline
 */

/**
 * ============================================
 * 12. DATABASE QUERIES CHEATSHEET
 * ============================================
 */

// Total saldo user
// SELECT SUM(CASE WHEN jenis='masuk' THEN jumlah 
//                 WHEN jenis='keluar' THEN -jumlah END) as saldo
// FROM transaksi WHERE user_id = 1;

// Total pemasukan
// SELECT SUM(jumlah) as total FROM transaksi 
// WHERE user_id = 1 AND jenis = 'masuk';

// Total pengeluaran
// SELECT SUM(jumlah) as total FROM transaksi 
// WHERE user_id = 1 AND jenis = 'keluar';

// Ringkasan per bulan
// SELECT DATE_FORMAT(tanggal, '%Y-%m') as bulan,
//        SUM(CASE WHEN jenis='masuk' THEN jumlah ELSE 0 END) as masuk,
//        SUM(CASE WHEN jenis='keluar' THEN jumlah ELSE 0 END) as keluar
// FROM transaksi WHERE user_id = 1
// GROUP BY DATE_FORMAT(tanggal, '%Y-%m')
// ORDER BY bulan DESC;

// Transaksi hari ini
// SELECT * FROM transaksi WHERE user_id = 1 
// AND DATE(tanggal) = CURDATE()
// ORDER BY id DESC;

// Transaksi bulan ini
// SELECT * FROM transaksi WHERE user_id = 1 
// AND MONTH(tanggal) = MONTH(CURDATE())
// AND YEAR(tanggal) = YEAR(CURDATE())
// ORDER BY tanggal DESC;

/**
 * ============================================
 * 13. KONFIGURASI (koneksi.php)
 * ============================================
 * 
 * $host = "localhost"        : Server MySQL
 * $user = "root"             : User MySQL
 * $password = ""             : Password MySQL (kosong)
 * $database = "db_tabungan"  : Nama database
 * 
 * Jika menggunakan config berbeda:
 * - Update nilai di koneksi.php
 * - Pastikan database dan tabel sudah dibuat
 * - Jalankan database_script.sql
 */

/**
 * ============================================
 * 14. FITUR KEAMANAN YANG SUDAH DITERAPKAN
 * ============================================
 * 
 * ✓ Session-based authentication
 * ✓ Prepared Statements (prevent SQL Injection)
 * ✓ User isolation (setiap user hanya lihat data mereka)
 * ✓ Confirmation dialog sebelum hapus data
 * ✓ htmlspecialchars() untuk prevent XSS
 * 
 * ⚠️ BELUM DITERAPKAN (untuk production):
 * ✗ Password hashing (md5, bcrypt, dll)
 * ✗ CSRF token
 * ✗ Rate limiting
 * ✗ Input sanitization lebih ketat
 * ✗ HTTPS
 */

/**
 * ============================================
 * 15. TIPS PENGEMBANGAN
 * ============================================
 * 
 * 1. Tambah kategori transaksi:
 *    - Alter table + new column 'kategori'
 *    - Update form tambah.php
 *    - Filter di dashboard
 * 
 * 2. Tambah fitur export:
 *    - PHP library: PHPExcel atau SimpleXLSX
 *    - Generate file Excel dari data transaksi
 * 
 * 3. Tambah fitur search/filter:
 *    - Form tambahan di dashboard
 *    - WHERE clause dinamis berdasarkan filter
 * 
 * 4. Tambah grafik:
 *    - Chart.js library
 *    - Bar chart pemasukan menurut bulan
 *    - Pie chart kategori pengeluaran
 * 
 * 5. Tambah API:
 *    - Create REST API endpoints
 *    - Return JSON responses
 *    - Mobile app integration
 */

?>
