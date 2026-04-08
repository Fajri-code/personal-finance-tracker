<?php
require_once 'koneksi.php';

// Hapus session
session_destroy();

// Redirect ke login
header("Location: login.php");
exit;
?>
