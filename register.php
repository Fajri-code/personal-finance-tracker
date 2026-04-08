<?php
require_once 'koneksi.php';

// Jika sudah login, redirect ke index.php
if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$error = "";
$success = "";

// Proses registrasi
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $password_confirm = $_POST['password_confirm'] ?? '';
    
    // Validasi
    if (empty($username) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = "Semua field harus diisi!";
    } elseif (strlen($username) < 3) {
        $error = "Username minimal 3 karakter!";
    } elseif (strlen($password) < 6) {
        $error = "Password minimal 6 karakter!";
    } elseif ($password !== $password_confirm) {
        $error = "Password tidak cocok!";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Format email tidak valid!";
    } else {
        // Cek username sudah ada
        $query_check = "SELECT id FROM users WHERE username = ?";
        $stmt_check = $conn->prepare($query_check);
        $stmt_check->bind_param("s", $username);
        $stmt_check->execute();
        $result_check = $stmt_check->get_result();
        
        if ($result_check->num_rows > 0) {
            $error = "Username sudah terdaftar!";
        } else {
            // Insert user baru
            $query_insert = "INSERT INTO users (username, password, email) VALUES (?, ?, ?)";
            $stmt_insert = $conn->prepare($query_insert);
            $stmt_insert->bind_param("sss", $username, $password, $email);
            
            if ($stmt_insert->execute()) {
                $success = "Registrasi berhasil! Silakan login dengan akun Anda.";
                $_POST = [];
            } else {
                $error = "Error: " . $stmt_insert->error;
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Aplikasi Tabungan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/style.css">
</head>
<body class="auth-body">
    <div class="auth-bg-elements">
        <div class="bg-element bg-element-1"></div>
        <div class="bg-element bg-element-2"></div>
        <div class="bg-element bg-element-3"></div>
    </div>

    <div class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <div class="brand-logo">
                    <i class="fas fa-piggy-bank"></i>
                </div>
                <h1 class="auth-title">Bergabung Sekarang</h1>
                <p class="auth-subtitle">Buat akun tabungan Anda dan mulai mengelola keuangan</p>
            </div>

            <form class="auth-form" method="POST" action="">
                <?php if ($error): ?>
                    <div class="alert alert-danger" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i><?php echo htmlspecialchars($error); ?>
                    </div>
                <?php endif; ?>

                <?php if ($success): ?>
                    <div class="alert alert-success" role="alert">
                        <i class="fas fa-check-circle me-2"></i><?php echo htmlspecialchars($success); ?>
                    </div>
                <?php endif; ?>

                <div class="form-group-modern">
                    <label for="username" class="form-label-modern">
                        <i class="fas fa-user me-2"></i>Username
                    </label>
                    <input type="text" class="form-control-modern" id="username" name="username" required
                           placeholder="Masukkan username Anda" value="<?php echo $_POST['username'] ?? ''; ?>">
                    <small class="form-hint">Username harus unik dan minimal 3 karakter</small>
                </div>

                <div class="form-group-modern">
                    <label for="email" class="form-label-modern">
                        <i class="fas fa-envelope me-2"></i>Email
                    </label>
                    <input type="email" class="form-control-modern" id="email" name="email" required
                           placeholder="contoh@email.com" value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>

                <div class="form-group-modern">
                    <label for="password" class="form-label-modern">
                        <i class="fas fa-lock me-2"></i>Password
                    </label>
                    <input type="password" class="form-control-modern" id="password" name="password" required
                           placeholder="Minimal 6 karakter">
                    <small class="form-hint">Password minimal 6 karakter untuk keamanan</small>
                </div>

                <div class="form-group-modern">
                    <label for="password_confirm" class="form-label-modern">
                        <i class="fas fa-lock me-2"></i>Konfirmasi Password
                    </label>
                    <input type="password" class="form-control-modern" id="password_confirm" name="password_confirm" required
                           placeholder="Ulangi password Anda">
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                </button>
            </form>

            <div class="auth-footer">
                <p class="auth-footer-text">Sudah punya akun?</p>
                <a href="login.php" class="auth-link">
                    <i class="fas fa-sign-in-alt me-1"></i>Login di sini
                </a>

                <div class="demo-info">
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>Demo: username: demo, password: demo123
                    </small>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
