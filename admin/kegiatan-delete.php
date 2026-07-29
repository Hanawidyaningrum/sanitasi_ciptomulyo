<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';
require_once '../db/queries.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $item = get_kegiatan_by_id($id);
    if ($item) {
        // Hapus file gambar terkait dari server (kalau ada)
        $uploadDir = '../assets/img/kegiatan/';
        if (!empty($item['gambar_utama'])) {
            $path = $uploadDir . $item['gambar_utama'];
            if (is_file($path)) { @unlink($path); }
        }
        if (!empty($item['galeri'])) {
            foreach (explode(',', $item['galeri']) as $g) {
                $g = trim($g);
                if ($g === '') continue;
                $path = $uploadDir . $g;
                if (is_file($path)) { @unlink($path); }
            }
        }
        delete_kegiatan($id);
        $_SESSION['flash'] = ['type' => 'success', 'message' => 'Kegiatan berhasil dihapus.'];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Kegiatan tidak ditemukan.'];
    }
}

header('Location: kegiatan-list.php');
exit;
