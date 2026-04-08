<?php
require_once 'koneksi.php';

// Cek apakah user sudah login
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Cek apakah ada parameter id
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Cek apakah transaksi milik user yang login
$query = "SELECT id FROM transaksi WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    // Transaksi tidak ditemukan atau bukan milik user
    header("Location: index.php");
    exit;
}

// Hapus transaksi
$query_delete = "DELETE FROM transaksi WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query_delete);
$stmt->bind_param("ii", $id, $user_id);

if ($stmt->execute()) {
    header("Location: index.php?pesan=terhapus");
} else {
    header("Location: index.php?pesan=error");
}
exit;
?>
