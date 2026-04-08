<?php
require_once 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$success = "";
$error = "";

// Proses form jika method POST
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $tanggal = $_POST['tanggal'] ?? '';
    $jenis = $_POST['jenis'] ?? '';
    $jumlah_raw = $_POST['jumlah'] ?? '';
    $keterangan = $_POST['keterangan'] ?? '';
    
    // Bersihkan format jumlah (hapus titik/koma)
    $jumlah = str_replace('.', '', $jumlah_raw);
    $jumlah = str_replace(',', '', $jumlah);
    
    // Validasi
    if (empty($tanggal) || empty($jenis) || empty($jumlah_raw) || empty($keterangan)) {
        $error = "Semua field harus diisi!";
    } elseif (!is_numeric($jumlah) || $jumlah <= 0) {
        $error = "Jumlah harus berupa angka dan lebih dari 0!";
    } else {
        // Insert data ke database
        $query = "INSERT INTO transaksi (user_id, tanggal, jenis, jumlah, keterangan) VALUES (?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($query);
        $jumlah = (int)$jumlah; // Convert ke integer
        $stmt->bind_param("issds", $user_id, $tanggal, $jenis, $jumlah, $keterangan);
        
        if ($stmt->execute()) {
            $success = "Transaksi berhasil ditambahkan!";
            // Reset form
            $_POST = [];
        } else {
            $error = "Error: " . $stmt->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Transaksi - Aplikasi Tabungan</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
    <!-- Modern Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark modern-navbar">
        <div class="container-fluid">
            <a class="navbar-brand d-flex align-items-center" href="index.php">
                <div class="brand-icon me-2">
                    <i class="fas fa-piggy-bank"></i>
                </div>
                <span class="brand-text">TabunganKu</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="index.php">
                            <i class="fas fa-home me-1"></i>
                            Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <span class="nav-link user-info">
                            <i class="fas fa-user-circle me-1"></i>
                            <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </span>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link logout-btn" href="logout.php">
                            <i class="fas fa-sign-out-alt me-1"></i>
                            Logout
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container-fluid main-content">
        <!-- Header Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="welcome-section">
                    <h1 class="welcome-title">
                        <i class="fas fa-plus-circle me-2"></i>
                        Tambah Transaksi Baru
                    </h1>
                    <p class="welcome-subtitle">Catat pemasukan atau pengeluaran Anda dengan mudah</p>
                </div>
            </div>
        </div>

        <!-- Form Card -->
        <div class="row justify-content-center">
            <div class="col-xl-6 col-lg-8 col-md-10">
                <div class="transaction-card">
                    <div class="card-header-modern">
                        <h4 class="card-title-modern">
                            <i class="fas fa-edit me-2"></i>
                            Form Transaksi
                        </h4>
                    </div>

                    <div class="card-body-modern p-4">
                        <?php if ($success): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="fas fa-check-circle me-2"></i>
                                <?php echo htmlspecialchars($success); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($error): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <?php echo htmlspecialchars($error); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="" class="modern-form">
                            <div class="form-group-modern">
                                <label for="tanggal" class="form-label-modern">
                                    <i class="fas fa-calendar-alt me-2"></i>
                                    Tanggal Transaksi <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control-modern" id="tanggal" name="tanggal" required
                                       value="<?php echo $_POST['tanggal'] ?? date('Y-m-d'); ?>">
                                <small class="form-hint">Pilih tanggal transaksi terjadi</small>
                            </div>

                            <div class="form-group-modern">
                                <label for="jenis" class="form-label-modern">
                                    <i class="fas fa-exchange-alt me-2"></i>
                                    Jenis Transaksi <span class="text-danger">*</span>
                                </label>
                                <div class="radio-group-modern">
                                    <div class="radio-option">
                                        <input type="radio" id="masuk" name="jenis" value="masuk"
                                               <?php echo isset($_POST['jenis']) && $_POST['jenis'] == 'masuk' ? 'checked' : ''; ?> required>
                                        <label for="masuk" class="radio-label income-label">
                                            <i class="fas fa-arrow-up me-2"></i>
                                            Pemasukan
                                        </label>
                                    </div>
                                    <div class="radio-option">
                                        <input type="radio" id="keluar" name="jenis" value="keluar"
                                               <?php echo isset($_POST['jenis']) && $_POST['jenis'] == 'keluar' ? 'checked' : ''; ?>>
                                        <label for="keluar" class="radio-label expense-label">
                                            <i class="fas fa-arrow-down me-2"></i>
                                            Pengeluaran
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group-modern">
                                <label for="jumlah" class="form-label-modern">
                                    <i class="fas fa-money-bill-wave me-2"></i>
                                    Jumlah (Rp) <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control-modern" id="jumlah" name="jumlah"
                                       placeholder="Contoh: 50000 atau 50.000" required
                                       value="<?php echo $_POST['jumlah'] ?? ''; ?>">
                                <small class="form-hint">Bisa pakai format 50000 atau 50.000</small>
                            </div>

                            <div class="form-group-modern">
                                <label for="keterangan" class="form-label-modern">
                                    <i class="fas fa-comment me-2"></i>
                                    Keterangan <span class="text-danger">*</span>
                                </label>
                                <textarea class="form-control-modern" id="keterangan" name="keterangan" rows="4"
                                          placeholder="Contoh: Gaji bulanan, Bayar listrik, dll" required><?php echo $_POST['keterangan'] ?? ''; ?></textarea>
                                <small class="form-hint">Jelaskan detail transaksi ini</small>
                            </div>

                            <div class="form-actions">
                                <a href="index.php" class="btn btn-cancel">
                                    <i class="fas fa-times me-2"></i>
                                    Batal
                                </a>
                                <button type="submit" class="btn btn-submit">
                                    <i class="fas fa-save me-2"></i>
                                    Simpan Transaksi
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Footer -->
    <footer class="modern-footer">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="footer-text">
                        <i class="fas fa-heart text-danger me-1"></i>
                        Dibuat dengan cinta untuk pengelolaan keuangan yang lebih baik
                    </p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JS -->
    <script>
        // Format input jumlah secara real-time
        document.getElementById('jumlah').addEventListener('input', function(e) {
            let value = e.target.value.replace(/[^\d]/g, '');
            if (value) {
                e.target.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
            }
        });

        // Auto focus pada field pertama
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('tanggal').focus();
        });
    </script>
</body>
</html>
