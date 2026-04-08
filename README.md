# 🏦 Aplikasi Tabungan Pribadi

Website tabungan pribadi sederhana yang dibangun dengan **PHP Native** dan **MySQL Database**.

---

## 📋 Daftar Fitur

✅ **Login & Authentication** - Login sederhana dengan username dan password  
✅ **Dashboard** - Menampilkan statistik saldo, pemasukan, dan pengeluaran  
✅ **Tambah Transaksi** - Form untuk menambah transaksi masuk/keluar  
✅ **Riwayat Transaksi** - Tabel yang menampilkan semua transaksi  
✅ **Hapus Transaksi** - Tombol untuk menghapus transaksi yang tidak diperlukan  
✅ **Responsive Design** - Tampilan baik di desktop, tablet, dan mobile  
✅ **User-friendly Interface** - Menggunakan Bootstrap 5 untuk styling  

---

## 🗄️ Struktur Database

### Tabel `users`
Menyimpan data pengguna untuk login.

| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | ID pengguna (auto increment) |
| username | VARCHAR(50) | Username untuk login (unique) |
| password | VARCHAR(255) | Password (plaintext - demo) |
| email | VARCHAR(100) | Email pengguna |
| created_at | TIMESTAMP | Waktu pembuatan akun |

### Tabel `transaksi`
Menyimpan data transaksi keuangan.

| Column | Type | Description |
|--------|------|-------------|
| id | INT (PK) | ID transaksi (auto increment) |
| user_id | INT (FK) | ID pengguna (referensi tabel users) |
| tanggal | DATE | Tanggal transaksi |
| jenis | ENUM | Jenis transaksi ('masuk' atau 'keluar') |
| jumlah | DECIMAL(15,2) | Jumlah uang dalam rupiah |
| keterangan | VARCHAR(255) | Deskripsi transaksi |
| created_at | TIMESTAMP | Waktu transaksi dibuat |

---

## 📁 Struktur File Aplikasi

```
tabungan/
├── koneksi.php              # Koneksi ke database MySQL
├── login.php                # Halaman login
├── index.php                # Dashboard utama
├── tambah.php               # Form untuk menambah transaksi
├── hapus.php                # Script untuk menghapus transaksi
├── logout.php               # Script untuk logout
├── database_script.sql      # SQL untuk membuat database
├── README.md                # Dokumentasi ini
└── assets/
    └── style.css            # CSS styling
```

---

## 📝 Penjelasan Setiap File

### 1. **koneksi.php** (Database Connection)
```php
// File untuk menghubungkan aplikasi ke database MySQL
// Fungsi:
// - Koneksi ke database 'db_tabungan'
// - Set charset UTF-8
// - Handle error koneksi
```
**Fitur:**
- Menghubung ke localhost dengan username: `root`, password: kosong
- Database: `db_tabungan`

---

### 2. **login.php** (Authentication)
```
Halaman login untuk mengamankan aplikasi.
```
**Fitur:**
- Form username dan password
- Validasi data user dari database
- Session management
- Redirect ke dashboard jika sudah login

**Demo Login:**
- Username: `admin`
- Password: `123456`

---

### 3. **index.php** (Dashboard)
```
Halaman utama yang menampilkan ringkasan keuangan.
```
**Fitur:**
- ✅ Cek login (redirect ke login jika belum login)
- ✅ Menampilkan Total Saldo (pemasukan - pengeluaran)
- ✅ Menampilkan Total Pemasukan
- ✅ Menampilkan Total Pengeluaran
- ✅ Tabel Riwayat Transaksi
- ✅ Tombol Tambah & Hapus Transaksi
- ✅ Profile user & Logout button

**Query yang digunakan:**
```sql
-- Total saldo
SELECT COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah 
        WHEN jenis = 'keluar' THEN -jumlah END), 0) 
FROM transaksi WHERE user_id = ?

-- Total masuk
SELECT COALESCE(SUM(jumlah), 0) FROM transaksi 
WHERE user_id = ? AND jenis = 'masuk'

-- Total keluar
SELECT COALESCE(SUM(jumlah), 0) FROM transaksi 
WHERE user_id = ? AND jenis = 'keluar'

-- Riwayat transaksi
SELECT * FROM transaksi WHERE user_id = ? 
ORDER BY tanggal DESC LIMIT 50
```

---

### 4. **tambah.php** (Add Transaction)
```
Halaman form untuk menambah transaksi baru.
```
**Fitur:**
- Field Tanggal (input date)
- Field Jenis (dropdown: Masuk/Keluar)
- Field Jumlah (angka positif)
- Field Keterangan (textarea)
- Validasi input sebelum disimpan
- Pesan success/error

**Validasi:**
- Semua field harus diisi
- Jumlah harus lebih dari 0
- Tanggal tidak boleh kosong

---

### 5. **hapus.php** (Delete Transaction)
```
Script untuk menghapus transaksi tertentu.
```
**Fitur:**
- Menerima parameter `id` dari URL
- Validasi user memiliki transaksi tersebut
- Delete dari database
- Redirect ke dashboard

**Keamanan:**
- Cek apakah transaksi milik user yang login
- Menggunakan Prepared Statement untuk mencegah SQL Injection

---

### 6. **logout.php** (Logout)
```
Script untuk keluar dari aplikasi.
```
**Fitur:**
- Destroy session
- Redirect ke halaman login

---

### 7. **database_script.sql** (Database Setup)
```
File SQL untuk membuat database dan tabel.
```
**Isi:**
- CREATE DATABASE db_tabungan
- CREATE TABLE users
- CREATE TABLE transaksi
- INSERT data user demo
- INSERT data transaksi contoh

---

### 8. **style.css** (Styling)
```
CSS styling untuk membuat UI lebih menarik.
```
**Fitur:**
- Custom navbar styling
- Card hover effects
- Responsive table
- Button animations
- Mobile responsive design

---

## 🚀 Cara Setup dan Instalasi

### Step 1: Buat Database
1. Buka **phpMyAdmin** (`http://localhost/phpmyadmin`)
2. Klik tab **SQL**
3. Copy-paste isi dari file `database_script.sql`
4. Klik **Go/Execute**
5. Database dan tabel akan otomatis terbuat

### Step 2: Verifikasi Struktur Folder
```
c:\xampp\htdocs\tabungan\
├── koneksi.php
├── login.php
├── index.php
├── tambah.php
├── hapus.php
├── logout.php
├── database_script.sql
├── README.md
└── assets\
    └── style.css
```

### Step 3: Jalankan Aplikasi
1. Start XAMPP (Apache & MySQL)
2. Buka browser: `http://localhost/tabungan/login.php`
3. Login dengan:
   - Username: **admin**
   - Password: **123456**

---

## 🔒 Security Notes (Catatan Keamanan)

⚠️ **DEMO ONLY** - Aplikasi ini adalah demo sederhana dan **TIDAK AMAN** untuk production!

**Masalah Keamanan:**
- ❌ Password tidak ter-enkripsi (stored plaintext)
- ❌ Tidak ada CSRF protection
- ❌ Input validation minimal
- ❌ SQL Injection risk jika tidak hati-hati

**Untuk Production, tambahkan:**
- ✅ Password hashing dengan `password_hash()`
- ✅ CSRF token protection
- ✅ Input sanitization dengan `mysqli_real_escape_string()`
- ✅ Use Prepared Statements (sudah diterapkan)
- ✅ HTTPS encryption
- ✅ Rate limiting
- ✅ Session timeout

---

## 💡 Cara Pengembangan Lebih Lanjut

### 1. Tambah User Management
```php
// Fitur registrasi user baru
// Update profile user
// Ganti password
```

### 2. Tambah Filter dan Export
```php
// Filter transaksi berdasarkan tanggal
// Export ke Excel/PDF
// Print laporan bulanan
```

### 3. Tambah Kategori Transaksi
```php
// Kategorisasi transaksi (Makanan, Transport, dll)
// Pie chart kategori pengeluaran
```

### 4. Tambah Grafik dan Chart
```php
// Chart.js untuk visualisasi
// Grafik pemasukan/pengeluaran per bulan
// Pie chart kategori
```

### 5. Upgrade ke Framework
```php
// Gunakan Laravel atau CodeIgniter
// MVC pattern lebih terstruktur
// Built-in security features
```

---

## 📧 Kontak & Support

Jika ada pertanyaan atau bug, silakan buat issue atau hubungi developer.

---

## 📄 License

Bebas digunakan untuk keperluan pribadi dan pembelajaran.

---

## ✍️ Changelog

### Version 1.0 (Current)
- ✅ Login & Authentication
- ✅ Dashboard dengan statistik
- ✅ CRUD Transaksi
- ✅ UI menggunakan Bootstrap 5
- ✅ Responsive design

---

**Happy Saving! 💰✨**
