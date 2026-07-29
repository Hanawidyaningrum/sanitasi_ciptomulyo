<?php
/**
 * admin/auth.php
 * Helper cek login. Panggil require_once 'auth.php'; di baris paling atas
 * setiap halaman admin yang wajib login (kecuali login.php & setup.php sendiri).
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['admin_username'])) {
    header('Location: login.php');
    exit;
}
