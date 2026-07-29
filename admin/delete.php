<?php
require 'auth.php';
require_once '../db/config.php';
require_once '../db/queries.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($id > 0) {
    $item = get_survei_by_id($id);
    if ($item) {
        // Hapus dulu foto-foto titik drainase rusak terkait (kalau ada file lokal)
        $uploadDir = '../assets/drainase/';
        $rtStr = str_pad($item['rt'], 2, '0', STR_PAD_LEFT);
        $rwStr = str_pad($item['rw'], 2, '0', STR_PAD_LEFT);
        foreach ($item['titik_list'] as $t) {
            $filename = "rt{$rtStr}_rw{$rwStr}_titik{$t['urutan_titik']}.jpg";
            $path = $uploadDir . $filename;
            if (is_file($path)) { @unlink($path); }
        }

        delete_titik_by_survei($id); // hapus semua titik drainase rusak milik RT ini
        delete_survei($id);          // baru hapus data survei RT-nya

        $_SESSION['flash'] = ['type' => 'success', 'message' => "Data RT {$item['rt']} RW {$item['rw']} berhasil dihapus."];
    } else {
        $_SESSION['flash'] = ['type' => 'error', 'message' => 'Data RT tidak ditemukan.'];
    }
}

header('Location: survei-list.php');
exit;
