<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';
require_once '../db/queries.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: kegiatan-list.php');
    exit;
}

/**
 * PENTING — akar masalah "edit tidak bisa disimpan":
 * Kalau total ukuran file yang diupload (gambar utama + semua foto galeri)
 * melebihi batas post_max_size di server, PHP akan MENGOSONGKAN $_POST dan
 * $_FILES sepenuhnya sebelum script ini jalan. Akibatnya field "id" ikut
 * hilang, dan proses di bawah gagal dengan pesan yang membingungkan
 * ("Judul dan deskripsi wajib diisi") padahal penyebab sebenarnya adalah
 * ukuran upload, bukan isian yang kosong. Kasus ini dideteksi lebih dulu
 * supaya pesannya jelas, dan user diarahkan balik ke form yang sedang
 * diedit (bukan ke halaman list begitu saja).
 */
if (empty($_POST) && empty($_FILES)) {
    $contentLength = (int)($_SERVER['CONTENT_LENGTH'] ?? 0);
    if ($contentLength > 0) {
        $_SESSION['flash'] = [
            'type'    => 'error',
            'message' => 'Gagal menyimpan: total ukuran file yang diupload terlalu besar untuk server ini (batas server saat ini kira-kira ' . ini_get('post_max_size') . '). Coba kompres foto atau upload galeri secara bertahap (beberapa foto dulu, simpan, lalu tambah lagi nanti).',
        ];
        $backId = 0;
        if (!empty($_SERVER['HTTP_REFERER']) && preg_match('/[?&]id=(\d+)/', $_SERVER['HTTP_REFERER'], $m)) {
            $backId = (int)$m[1];
        }
        header('Location: kegiatan-form.php' . ($backId ? ('?id=' . $backId) : ''));
        exit;
    }
}

$UPLOAD_DIR = '../assets/img/kegiatan/';
$ALLOWED_EXT = ['jpg', 'jpeg', 'png', 'webp'];
$MAX_SIZE = 5 * 1024 * 1024; // 5MB

/** Simpan 1 file upload ke folder assets/img/kegiatan, return nama file baru atau null kalau tidak ada file */
function simpan_upload($file, $uploadDir, $allowedExt, $maxSize) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Gagal upload file (kode error: ' . $file['error'] . ').');
    }
    if ($file['size'] > $maxSize) {
        throw new Exception('Ukuran file terlalu besar (maksimal 5MB): ' . htmlspecialchars($file['name']));
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new Exception('Format file tidak didukung (harus jpg/png/webp): ' . htmlspecialchars($file['name']));
    }
    $newName = 'kg-' . uniqid() . '-' . time() . '.' . $ext;
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $newName)) {
        throw new Exception('Gagal menyimpan file ke server: ' . htmlspecialchars($file['name']));
    }
    return $newName;
}

try {
    $id       = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    $isEdit   = $id > 0;
    $existing = $isEdit ? get_kegiatan_by_id($id) : null;

    if ($isEdit && !$existing) {
        throw new Exception('Kegiatan yang ingin diedit tidak ditemukan.');
    }

    $judul     = trim($_POST['judul'] ?? '');
    $tag       = trim($_POST['tag'] ?? 'Sosialisasi');
    $tag_warna = in_array($_POST['tag_warna'] ?? '', ['hijau', 'emas', 'biru'], true) ? $_POST['tag_warna'] : 'hijau';
    $jenis     = ($_POST['jenis'] ?? 'artikel') === 'eksternal' ? 'eksternal' : 'artikel';
    $deskripsi = trim($_POST['deskripsi'] ?? '');
    $urutan    = (int)($_POST['urutan'] ?? 0);
    $link      = trim($_POST['link_eksternal'] ?? '');

    if ($judul === '' || $deskripsi === '') {
        throw new Exception('Judul dan deskripsi wajib diisi.');
    }
    if ($jenis === 'eksternal' && $link === '') {
        throw new Exception('Link tujuan wajib diisi untuk tipe "Link eksternal".');
    }

    // Gambar utama: upload baru kalau ada, kalau tidak pakai yang lama (waktu edit)
    $gambarUtama = $isEdit ? $existing['gambar_utama'] : null;
    if ($jenis === 'artikel' && isset($_FILES['gambar_utama'])) {
        $uploaded = simpan_upload($_FILES['gambar_utama'], $UPLOAD_DIR, $ALLOWED_EXT, $MAX_SIZE);
        if ($uploaded) $gambarUtama = $uploaded;
    }
    if ($jenis === 'eksternal') {
        $gambarUtama = null; // tipe eksternal tidak pakai gambar utama
    }

    // Galeri tambahan: upload baru DITAMBAHKAN ke galeri lama (bukan mengganti)
    $galeriLama = $isEdit && !empty($existing['galeri']) ? $existing['galeri'] : '';
    $galeriBaru = [];
    if ($jenis === 'artikel' && isset($_FILES['galeri']) && is_array($_FILES['galeri']['name'])) {
        $count = count($_FILES['galeri']['name']);
        for ($i = 0; $i < $count; $i++) {
            if ($_FILES['galeri']['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
            $fileArr = [
                'name'     => $_FILES['galeri']['name'][$i],
                'type'     => $_FILES['galeri']['type'][$i],
                'tmp_name' => $_FILES['galeri']['tmp_name'][$i],
                'error'    => $_FILES['galeri']['error'][$i],
                'size'     => $_FILES['galeri']['size'][$i],
            ];
            $uploaded = simpan_upload($fileArr, $UPLOAD_DIR, $ALLOWED_EXT, $MAX_SIZE);
            if ($uploaded) $galeriBaru[] = $uploaded;
        }
    }
    $galeriGabungan = trim(implode(',', array_filter(array_merge(
        $galeriLama !== '' ? explode(',', $galeriLama) : [],
        $galeriBaru
    ))), ',');
    if ($jenis === 'eksternal') {
        $galeriGabungan = null;
    }

    $payload = [
        'judul'          => $judul,
        'tag'            => $tag,
        'tag_warna'      => $tag_warna,
        'jenis'          => $jenis,
        'deskripsi'      => $deskripsi,
        'gambar_utama'   => $gambarUtama,
        'galeri'         => $galeriGabungan,
        'link_eksternal' => $jenis === 'eksternal' ? $link : null,
        'urutan'         => $urutan,
    ];

    if ($isEdit) {
        update_kegiatan($id, $payload);
        $message = 'Kegiatan berhasil diperbarui.';
    } else {
        insert_kegiatan($payload);
        $message = 'Kegiatan baru berhasil ditambahkan.';
    }

    $_SESSION['flash'] = ['type' => 'success', 'message' => $message];
    header('Location: kegiatan-list.php');
    exit;

} catch (Exception $e) {
    // Simpan pesan error DAN isian yang sudah diketik user, lalu arahkan balik
    // ke form (bukan ke halaman list) supaya user tidak perlu mengetik ulang
    // semuanya dari nol kalau gagal (mis. lupa isi link eksternal, dsb).
    $_SESSION['flash']        = ['type' => 'error', 'message' => $e->getMessage()];
    $_SESSION['kg_old_input'] = $_POST;
    $backId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
    header('Location: kegiatan-form.php' . ($backId ? ('?id=' . $backId) : ''));
    exit;
}