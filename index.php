<?php
require_once 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data statistik
$query_total_saldo = "SELECT COALESCE(SUM(CASE WHEN jenis = 'masuk' THEN jumlah WHEN jenis = 'keluar' THEN -jumlah END), 0) as total_saldo FROM transaksi WHERE user_id = ?";
$stmt = $conn->prepare($query_total_saldo);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$saldo = $result->fetch_assoc()['total_saldo'];

$query_total_masuk = "SELECT COALESCE(SUM(jumlah), 0) as total FROM transaksi WHERE user_id = ? AND jenis = 'masuk'";
$stmt = $conn->prepare($query_total_masuk);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$total_masuk = $result->fetch_assoc()['total'];

$query_total_keluar = "SELECT COALESCE(SUM(jumlah), 0) as total FROM transaksi WHERE user_id = ? AND jenis = 'keluar'";
$stmt = $conn->prepare($query_total_keluar);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$total_keluar = $result->fetch_assoc()['total'];

// Ambil data transaksi terbaru (10 transaksi terakhir)
$query_transaksi = "SELECT * FROM transaksi WHERE user_id = ? ORDER BY tanggal DESC, id DESC LIMIT 50";
$stmt = $conn->prepare($query_transaksi);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result_transaksi = $stmt->get_result();

// Fungsi untuk format rupiah
function format_rupiah($jumlah) {
    return "Rp " . number_format($jumlah, 0, ',', '.');
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Aplikasi Tabungan</title>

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
                        <i class="fas fa-chart-line me-2"></i>
                        Dashboard Keuangan
                    </h1>
                    <p class="welcome-subtitle">Pantau dan kelola keuangan Anda dengan mudah</p>
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="row mb-4">
            <div class="col-12">
                <button class="btn btn-add-transaction" onclick="window.location.href='tambah.php'">
                    <i class="fas fa-plus-circle me-2"></i>
                    Tambah Transaksi
                </button>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4">
            <div class="col-xl-4 col-md-6 mb-4">
                <div class="stat-card balance-card">
                    <div class="card-icon">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Total Saldo</h3>
                        <p class="card-value"><?php echo format_rupiah($saldo); ?></p>
                        <div class="card-indicator">
                            <i class="fas fa-coins"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-6 mb-4">
                <div class="stat-card income-card">
                    <div class="card-icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Total Pemasukan</h3>
                        <p class="card-value"><?php echo format_rupiah($total_masuk); ?></p>
                        <div class="card-indicator">
                            <i class="fas fa-trending-up"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4 col-md-12 mb-4">
                <div class="stat-card expense-card">
                    <div class="card-icon">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div class="card-content">
                        <h3 class="card-title">Total Pengeluaran</h3>
                        <p class="card-value"><?php echo format_rupiah($total_keluar); ?></p>
                        <div class="card-indicator">
                            <i class="fas fa-trending-down"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Transaction History -->
        <div class="row">
            <div class="col-12">
                <div class="transaction-card">
                    <div class="card-header-modern">
                        <h4 class="card-title-modern">
                            <i class="fas fa-history me-2"></i>
                            Riwayat Transaksi
                        </h4>
                        <span class="transaction-count"><?php echo $result_transaksi->num_rows; ?> transaksi</span>
                    </div>

                    <div class="card-body-modern">
                        <?php if ($result_transaksi->num_rows > 0): ?>
                            <div class="table-responsive">
                                <table class="modern-table">
                                    <thead>
                                        <tr>
                                            <th><i class="fas fa-calendar-alt"></i> Tanggal</th>
                                            <th><i class="fas fa-tag"></i> Jenis</th>
                                            <th><i class="fas fa-comment"></i> Keterangan</th>
                                            <th><i class="fas fa-money-bill-wave"></i> Jumlah</th>
                                            <th><i class="fas fa-cogs"></i> Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $no = 1;
                                        while ($row = $result_transaksi->fetch_assoc()):
                                        ?>
                                            <tr class="table-row">
                                                <td class="date-cell">
                                                    <div class="date-content">
                                                        <span class="date-day"><?php echo date('d', strtotime($row['tanggal'])); ?></span>
                                                        <span class="date-month"><?php echo date('M Y', strtotime($row['tanggal'])); ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="badge-modern <?php echo $row['jenis'] == 'masuk' ? 'badge-income' : 'badge-expense'; ?>">
                                                        <i class="fas <?php echo $row['jenis'] == 'masuk' ? 'fa-arrow-up' : 'fa-arrow-down'; ?> me-1"></i>
                                                        <?php echo ucfirst($row['jenis']); ?>
                                                    </span>
                                                </td>
                                                <td class="description-cell">
                                                    <div class="description-content">
                                                        <span class="description-text"><?php echo htmlspecialchars($row['keterangan']); ?></span>
                                                    </div>
                                                </td>
                                                <td>
                                                    <span class="amount <?php echo $row['jenis'] == 'masuk' ? 'amount-income' : 'amount-expense'; ?>">
                                                        <i class="fas <?php echo $row['jenis'] == 'masuk' ? 'fa-plus' : 'fa-minus'; ?> me-1"></i>
                                                        <?php echo format_rupiah($row['jumlah']); ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <button class="btn-action btn-delete" onclick="confirmDelete(<?php echo $row['id']; ?>)">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="empty-state">
                                <div class="empty-icon">
                                    <i class="fas fa-inbox"></i>
                                </div>
                                <h5>Belum ada transaksi</h5>
                                <p>Mulai kelola keuangan Anda dengan menambah transaksi pertama</p>
                                <a href="tambah.php" class="btn btn-add-transaction">
                                    <i class="fas fa-plus-circle me-2"></i>
                                    Tambah Transaksi Pertama
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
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
        function confirmDelete(id) {
            if (confirm('Apakah Anda yakin ingin menghapus transaksi ini?')) {
                window.location.href = 'hapus.php?id=' + id;
            }
        }

        // Add loading animation
        document.addEventListener('DOMContentLoaded', function() {
            const cards = document.querySelectorAll('.stat-card');
            cards.forEach((card, index) => {
                setTimeout(() => {
                    card.style.opacity = '1';
                    card.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
</body>
</html>
