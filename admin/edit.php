<?php
require 'auth.php';
require_once '../db/config.php';
require_once '../db/queries.php';

$UPLOAD_DIR = '../assets/drainase/';
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$error = '';

/** Simpan foto titik drainase rusak dengan pola nama yang dikenali frontend: rtXX_rwXX_titikN.jpg */
function simpan_foto_titik($file, $rt, $rw, $titikKe, $uploadDir) {
    if (!isset($file) || $file['error'] === UPLOAD_ERR_NO_FILE) {
        return null; // tidak ada file baru diupload
    }
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new Exception('Gagal upload foto titik ' . $titikKe . ' (kode error: ' . $file['error'] . ').');
    }
    if ($file['size'] > 5 * 1024 * 1024) {
        throw new Exception('Ukuran foto titik ' . $titikKe . ' terlalu besar (maks 5MB).');
    }
    $rtStr = str_pad($rt, 2, '0', STR_PAD_LEFT);
    $rwStr = str_pad($rw, 2, '0', STR_PAD_LEFT);
    $filename = "rt{$rtStr}_rw{$rwStr}_titik{$titikKe}.jpg";
    if (!move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
        throw new Exception('Gagal menyimpan foto titik ' . $titikKe . ' ke server.');
    }
    return $filename;
}

// ================== PROSES SIMPAN (POST) ==================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $postId = isset($_POST['id']) ? (int)$_POST['id'] : 0;
        $isEdit = $postId > 0;

        $rw = (int)($_POST['rw'] ?? 0);
        $rt = (int)($_POST['rt'] ?? 0);
        if ($rw < 1 || $rt < 1) {
            throw new Exception('RW dan RT wajib diisi dengan angka yang benar.');
        }

        $d = [
            'rw' => $rw,
            'rt' => $rt,
            'nama_pemberi_informasi'    => trim($_POST['nama_pemberi_informasi'] ?? ''),
            'jabatan_pemberi_informasi' => trim($_POST['jabatan_pemberi_informasi'] ?? ''),
            'tps_tpa_ada'               => $_POST['tps_tpa_ada'] ?? 'Tidak Ada',
            'lokasi_tps_lat'            => trim($_POST['lokasi_tps_lat'] ?? ''),
            'lokasi_tps_lon'            => trim($_POST['lokasi_tps_lon'] ?? ''),
            'jamban_komunal_ada'        => $_POST['jamban_komunal_ada'] ?? 'Tidak Ada',
            'pembersihan_jamban'        => trim($_POST['pembersihan_jamban'] ?? ''),
            'pengelolaan_limbah_tinja'  => $_POST['pengelolaan_limbah_tinja'] ?? '',
            'genangan_ada'              => $_POST['genangan_ada'] ?? 'Tidak Ada',
            'tinggi_genangan'           => trim($_POST['tinggi_genangan'] ?? ''),
            'waktu_surut_keterangan'    => trim($_POST['waktu_surut_keterangan'] ?? ''),
            'drainase_ada'              => $_POST['drainase_ada'] ?? '',
            'drainase_rusak_berat'      => $_POST['drainase_rusak_berat'] ?? '',
            'drainase_lapor'            => $_POST['drainase_lapor'] ?? '',
            'laporan_bentuk'            => trim($_POST['laporan_bentuk'] ?? ''),
            'drainase_tersumbat'        => $_POST['drainase_tersumbat'] ?? '',
            'penyebab_sumbatan'         => trim($_POST['penyebab_sumbatan'] ?? ''),
            'penyebab_lainnya'          => trim($_POST['penyebab_lainnya'] ?? ''),
            'pembersihan_drainase'      => trim($_POST['pembersihan_drainase'] ?? ''),
            'catatan'                   => trim($_POST['catatan'] ?? ''),
        ];

        if ($isEdit) {
            update_survei($postId, $d);
            $surveiId = $postId;
        } else {
            $surveiId = insert_survei($d);
        }

        // Titik drainase rusak: hapus dulu yang lama, lalu simpan ulang dari form (maks 5 titik)
        $oldTitik = delete_titik_by_survei($surveiId);
        // Peta simpan nama file lama supaya bisa dihapus kalau diganti dengan foto baru
        $oldFilesByIndex = [];
        foreach ($oldTitik as $t) {
            $oldFilesByIndex[$t['urutan_titik']] = $t;
        }

        for ($i = 1; $i <= 5; $i++) {
            $lat = trim($_POST["titik_lat_$i"] ?? '');
            $lon = trim($_POST["titik_lon_$i"] ?? '');
            if ($lat === '' || $lon === '') continue; // titik ini tidak diisi, lewati

            $fotoBaru = null;
            if (isset($_FILES["titik_foto_$i"])) {
                $fotoBaru = simpan_foto_titik($_FILES["titik_foto_$i"], $rt, $rw, $i, $UPLOAD_DIR);
            }
            $urlManual = trim($_POST["titik_url_$i"] ?? '');

            // Kalau upload foto baru -> nama file lokal otomatis dipakai frontend (tidak perlu isi dokumentasi_url)
            // Kalau tidak upload foto tapi isi link manual -> dipakai sebagai fallback dokumentasi_url
            $dokumentasiUrl = $fotoBaru ? null : ($urlManual !== '' ? $urlManual : null);

            insert_titik_rusak($surveiId, $i, $lat, $lon, $dokumentasiUrl);
        }

        $_SESSION['flash'] = ['type' => 'success', 'message' => $isEdit ? 'Data RT berhasil diperbarui.' : 'Data RT baru berhasil ditambahkan.'];
        header('Location: survei-list.php');
        exit;

    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}

// ================== TAMPILKAN FORM (GET, atau POST yang gagal) ==================
$data = null;
if ($id > 0) {
    $data = get_survei_by_id($id);
}
$isEdit = $data !== null;

if (!$isEdit) {
    $data = [
        'id' => 0, 'rw' => '', 'rt' => '', 'nama_pemberi_informasi' => '', 'jabatan_pemberi_informasi' => '',
        'tps_tpa_ada' => 'Tidak Ada', 'lokasi_tps_lat' => '', 'lokasi_tps_lon' => '',
        'jamban_komunal_ada' => 'Tidak Ada', 'pembersihan_jamban' => '', 'pengelolaan_limbah_tinja' => '',
        'genangan_ada' => 'Tidak Ada', 'tinggi_genangan' => '', 'waktu_surut_keterangan' => '',
        'drainase_ada' => '', 'drainase_rusak_berat' => '', 'drainase_lapor' => '', 'laporan_bentuk' => '',
        'drainase_tersumbat' => '', 'penyebab_sumbatan' => '', 'penyebab_lainnya' => '', 'pembersihan_drainase' => '',
        'catatan' => '', 'titik_list' => [],
    ];
}
// Kalau POST gagal, pertahankan input yang tadi diketik ulang ke form (kecuali file)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error) {
    foreach ($data as $k => $v) {
        if (isset($_POST[$k])) $data[$k] = $_POST[$k];
    }
}

$titikExisting = [];
if (!empty($data['titik_list'])) {
    foreach ($data['titik_list'] as $t) {
        $titikExisting[(int)$t['urutan_titik']] = $t;
    }
}

$admin_title = $isEdit ? 'Edit Data RT' : 'Tambah Data Sanitasi Ciptomulyo';
include '../includes/admin_header.php';
?>
<link rel="stylesheet" href="admin.css">

<style>
  :root {
    --ev-green: #17734a;
    --ev-green-dark: #0f4f33;
    --ev-green-light: #e8f5ee;
    --ev-border: #e2e5e2;
    --ev-text: #1c1f1e;
    --ev-muted: #8a938e;
  }

  .ad-container {
    max-width: 800px;
    margin: 0 auto;
    padding: 32px 24px 60px;
  }

  .ad-h1 {
    font-size: 24px;
    font-weight: 800;
    margin: 0 0 4px;
    color: #10221a;
    letter-spacing: -0.3px;
  }

  .ad-sub {
    font-size: 13.5px;
    color: var(--ev-muted);
    margin: 0 0 24px;
  }

  .ev-form {
    background: #fff;
    border-radius: 16px;
    padding: 32px;
    box-shadow: 0 1px 2px rgba(16,34,26,0.04), 0 8px 24px rgba(16,34,26,0.06);
    border: 1px solid var(--ev-border);
    max-width: none;
    margin: 0;
  }

  .ev-section-title {
    font-size: 11.5px;
    font-weight: 800;
    text-transform: uppercase;
    letter-spacing: 0.6px;
    color: var(--ev-green);
    margin: 0 0 16px;
    padding: 0 0 10px;
    border-top: none;
    border-bottom: 1px solid var(--ev-border);
  }

  .ev-section-title:not(:first-child) {
    margin-top: 30px;
  }

  .ev-section-title .hint {
    text-transform: none;
    letter-spacing: normal;
  }

  .ev-field {
    margin-bottom: 18px;
  }

  .ev-field:last-child {
    margin-bottom: 0;
  }

  .ev-field label {
    display: block;
    font-weight: 700;
    font-size: 13.5px;
    color: #2a2f2d;
    margin-bottom: 7px;
  }

  .ev-field .hint {
    font-weight: 400;
    color: var(--ev-muted);
    font-size: 12px;
    margin-left: 6px;
  }

  .ev-field input[type=text],
  .ev-field input[type=number],
  .ev-field select,
  .ev-field textarea {
    width: 100%;
    padding: 11px 14px;
    border: 1.5px solid var(--ev-border);
    border-radius: 10px;
    font-size: 14px;
    font-family: inherit;
    color: var(--ev-text);
    background: #fbfcfb;
    box-sizing: border-box;
    transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
  }

  .ev-field input::placeholder,
  .ev-field textarea::placeholder {
    color: #b3bab6;
  }

  .ev-field input:hover,
  .ev-field select:hover,
  .ev-field textarea:hover {
    border-color: #c7ceca;
  }

  .ev-field input:focus,
  .ev-field select:focus,
  .ev-field textarea:focus {
    outline: none;
    border-color: var(--ev-green);
    background: #fff;
    box-shadow: 0 0 0 3.5px rgba(23,115,74,0.12);
  }

  .ev-field select {
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='9' viewBox='0 0 14 9'%3E%3Cpath d='M1 1L7 7L13 1' stroke='%23667069' stroke-width='1.8' fill='none' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 14px center;
    padding-right: 38px;
    cursor: pointer;
  }

  .ev-field textarea {
    min-height: 80px;
    resize: vertical;
    line-height: 1.6;
  }

  .ev-row {
    display: flex;
    gap: 16px;
  }

  .ev-row > div {
    flex: 1;
    min-width: 0;
  }

  .ev-titik-box {
    border: 1.5px dashed #c7d2cc;
    border-radius: 12px;
    padding: 18px;
    margin-bottom: 14px;
    background: #fbfcfb;
    transition: border-color .15s ease;
  }

  .ev-titik-box:focus-within {
    border-color: var(--ev-green);
  }

  .ev-titik-box h4 {
    margin: 0 0 12px;
    font-size: 13px;
    font-weight: 800;
    color: var(--ev-green);
    text-transform: uppercase;
    letter-spacing: 0.4px;
  }

  .ev-titik-current {
    font-size: 12px;
    color: var(--ev-green-dark);
    background: var(--ev-green-light);
    padding: 7px 10px;
    border-radius: 8px;
    margin-bottom: 8px;
  }

  .ev-titik-box input[type=file] {
    width: 100%;
    font-size: 13.5px;
    color: var(--ev-muted);
    padding: 12px;
    border: 1.5px dashed #c7d2cc;
    border-radius: 10px;
    background: #fff;
    box-sizing: border-box;
    cursor: pointer;
  }

  .ev-titik-box input[type=file]::file-selector-button {
    padding: 8px 16px;
    margin-right: 14px;
    border: none;
    border-radius: 7px;
    background: var(--ev-green);
    color: #fff;
    font-weight: 700;
    font-size: 13px;
    cursor: pointer;
    transition: background .15s ease;
  }

  .ev-titik-box input[type=file]::file-selector-button:hover {
    background: var(--ev-green-dark);
  }

  .ev-submit-row {
    display: flex;
    gap: 12px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid var(--ev-border);
  }

  .ev-btn {
    padding: 12px 26px;
    border-radius: 10px;
    font-weight: 700;
    font-size: 14px;
    border: none;
    cursor: pointer;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    transition: background .15s ease, transform .1s ease, box-shadow .15s ease;
  }

  .ev-btn.primary {
    background: var(--ev-green);
    color: #fff;
    box-shadow: 0 2px 8px rgba(23,115,74,0.28);
  }

  .ev-btn.primary:hover {
    background: var(--ev-green-dark);
    box-shadow: 0 4px 12px rgba(23,115,74,0.35);
  }

  .ev-btn.primary:active {
    transform: translateY(1px);
  }

  .ev-btn.secondary {
    background: #f1f2f1;
    color: #4a504c;
  }

  .ev-btn.secondary:hover {
    background: #e6e8e6;
  }

  .ev-error {
    background: #fdecea;
    color: #a3341f;
    border: 1.5px solid #f5c6bf;
    padding: 13px 16px;
    border-radius: 12px;
    margin-bottom: 20px;
    font-size: 14px;
    font-weight: 600;
    max-width: none;
  }
</style>

<div class="ad-container">
  <h1 class="ad-h1"><?php echo $isEdit ? 'Edit Data RT' : 'Tambah Data Sanitasi Ciptomulyo'; ?></h1>
  <p class="ad-sub"><?php echo $isEdit ? 'Perbarui data hasil survei sanitasi untuk RT ini.' : 'Isi data hasil survei sanitasi untuk 1 RT di Kelurahan Ciptomulyo.'; ?></p>

  <?php if ($error): ?>
    <div class="ev-error"><?php echo htmlspecialchars($error); ?></div>
  <?php endif; ?>

  <form class="ev-form" method="post" enctype="multipart/form-data">
    <?php if ($isEdit): ?><input type="hidden" name="id" value="<?php echo (int)$data['id']; ?>"><?php endif; ?>

    <div class="ev-section-title">Data Umum</div>
    <div class="ev-row">
      <div class="ev-field">
        <label>RW</label>
        <input type="number" name="rw" min="1" required value="<?php echo htmlspecialchars($data['rw']); ?>">
      </div>
      <div class="ev-field">
        <label>RT</label>
        <input type="number" name="rt" min="1" required value="<?php echo htmlspecialchars($data['rt']); ?>">
      </div>
    </div>
    <div class="ev-row">
      <div class="ev-field">
        <label>Nama Pemberi Informasi</label>
        <input type="text" name="nama_pemberi_informasi" value="<?php echo htmlspecialchars($data['nama_pemberi_informasi'] ?? ''); ?>">
      </div>
      <div class="ev-field">
        <label>Jabatan Pemberi Informasi</label>
        <input type="text" name="jabatan_pemberi_informasi" value="<?php echo htmlspecialchars($data['jabatan_pemberi_informasi'] ?? ''); ?>" placeholder="Misal: Ketua RT">
      </div>
    </div>

    <div class="ev-section-title">TPS / TPA</div>
    <div class="ev-row">
      <div class="ev-field">
        <label>Ada TPS/TPA?</label>
        <select name="tps_tpa_ada">
          <option value="Ada" <?php echo $data['tps_tpa_ada'] === 'Ada' ? 'selected' : ''; ?>>Ada</option>
          <option value="Tidak Ada" <?php echo $data['tps_tpa_ada'] === 'Tidak Ada' ? 'selected' : ''; ?>>Tidak Ada</option>
        </select>
      </div>
      <div class="ev-field">
        <label>Latitude Lokasi TPS</label>
        <input type="text" name="lokasi_tps_lat" value="<?php echo htmlspecialchars($data['lokasi_tps_lat'] ?? ''); ?>" placeholder="-7.9982730">
      </div>
      <div class="ev-field">
        <label>Longitude Lokasi TPS</label>
        <input type="text" name="lokasi_tps_lon" value="<?php echo htmlspecialchars($data['lokasi_tps_lon'] ?? ''); ?>" placeholder="112.6318230">
      </div>
    </div>

    <div class="ev-section-title">Jamban &amp; Limbah Tinja</div>
    <div class="ev-row">
      <div class="ev-field">
        <label>Ada Jamban Komunal?</label>
        <select name="jamban_komunal_ada">
          <option value="Ada" <?php echo $data['jamban_komunal_ada'] === 'Ada' ? 'selected' : ''; ?>>Ada</option>
          <option value="Tidak Ada" <?php echo $data['jamban_komunal_ada'] === 'Tidak Ada' ? 'selected' : ''; ?>>Tidak Ada</option>
        </select>
      </div>
      <div class="ev-field">
        <label>Pembersihan Jamban</label>
        <input type="text" name="pembersihan_jamban" value="<?php echo htmlspecialchars($data['pembersihan_jamban'] ?? ''); ?>" placeholder="Misal: rutin 1x/minggu">
      </div>
    </div>
    <div class="ev-field">
      <label>Pengelolaan Limbah Tinja</label>
      <select name="pengelolaan_limbah_tinja">
        <option value="">-- Pilih --</option>
        <?php
        $opsiLimbah = ['Disalurkan ke septic tank', 'Sebagian ke septic tank, sebagian ke lingkungan', 'Banyak yang langsung ke lingkungan/sungai', 'Tidak diketahui'];
        foreach ($opsiLimbah as $opsi):
        ?>
          <option value="<?php echo htmlspecialchars($opsi); ?>" <?php echo ($data['pengelolaan_limbah_tinja'] ?? '') === $opsi ? 'selected' : ''; ?>><?php echo htmlspecialchars($opsi); ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="ev-section-title">Genangan Air</div>
    <div class="ev-row">
      <div class="ev-field">
        <label>Ada Genangan?</label>
        <select name="genangan_ada">
          <option value="Ada" <?php echo $data['genangan_ada'] === 'Ada' ? 'selected' : ''; ?>>Ada</option>
          <option value="Tidak Ada" <?php echo $data['genangan_ada'] === 'Tidak Ada' ? 'selected' : ''; ?>>Tidak Ada</option>
        </select>
      </div>
      <div class="ev-field">
        <label>Tinggi Genangan</label>
        <input type="text" name="tinggi_genangan" value="<?php echo htmlspecialchars($data['tinggi_genangan'] ?? ''); ?>" placeholder="Misal: 10-20 cm">
      </div>
      <div class="ev-field">
        <label>Waktu Surut <span class="hint">teks bebas</span></label>
        <input type="text" name="waktu_surut_keterangan" value="<?php echo htmlspecialchars($data['waktu_surut_keterangan'] ?? ''); ?>" placeholder="Misal: 5-10 menit">
      </div>
    </div>

    <div class="ev-section-title">Drainase</div>
    <div class="ev-row">
      <div class="ev-field">
        <label>Ada Drainase?</label>
        <select name="drainase_ada">
          <option value="">-- Pilih --</option>
          <option value="Ada" <?php echo ($data['drainase_ada'] ?? '') === 'Ada' ? 'selected' : ''; ?>>Ada</option>
          <option value="Tidak Ada" <?php echo ($data['drainase_ada'] ?? '') === 'Tidak Ada' ? 'selected' : ''; ?>>Tidak Ada</option>
        </select>
      </div>
      <div class="ev-field">
        <label>Drainase Rusak Berat?</label>
        <select name="drainase_rusak_berat">
          <option value="">-- Pilih --</option>
          <option value="Ada" <?php echo ($data['drainase_rusak_berat'] ?? '') === 'Ada' ? 'selected' : ''; ?>>Ada</option>
          <option value="Tidak Ada" <?php echo ($data['drainase_rusak_berat'] ?? '') === 'Tidak Ada' ? 'selected' : ''; ?>>Tidak Ada</option>
        </select>
      </div>
      <div class="ev-field">
        <label>Drainase Tersumbat?</label>
        <select name="drainase_tersumbat">
          <option value="">-- Pilih --</option>
          <option value="Ya" <?php echo ($data['drainase_tersumbat'] ?? '') === 'Ya' ? 'selected' : ''; ?>>Ya</option>
          <option value="Tidak" <?php echo ($data['drainase_tersumbat'] ?? '') === 'Tidak' ? 'selected' : ''; ?>>Tidak</option>
        </select>
      </div>
    </div>
    <div class="ev-row">
      <div class="ev-field">
        <label>Sudah Pernah Lapor?</label>
        <select name="drainase_lapor">
          <option value="">-- Pilih --</option>
          <option value="Ya" <?php echo ($data['drainase_lapor'] ?? '') === 'Ya' ? 'selected' : ''; ?>>Ya</option>
          <option value="Tidak" <?php echo ($data['drainase_lapor'] ?? '') === 'Tidak' ? 'selected' : ''; ?>>Tidak</option>
        </select>
      </div>
      <div class="ev-field">
        <label>Bentuk Laporan</label>
        <input type="text" name="laporan_bentuk" value="<?php echo htmlspecialchars($data['laporan_bentuk'] ?? ''); ?>" placeholder="Misal: lisan ke RT/RW">
      </div>
    </div>
    <div class="ev-row">
      <div class="ev-field">
        <label>Penyebab Sumbatan</label>
        <input type="text" name="penyebab_sumbatan" value="<?php echo htmlspecialchars($data['penyebab_sumbatan'] ?? ''); ?>" placeholder="Misal: sampah menumpuk">
      </div>
      <div class="ev-field">
        <label>Penyebab Lainnya</label>
        <input type="text" name="penyebab_lainnya" value="<?php echo htmlspecialchars($data['penyebab_lainnya'] ?? ''); ?>">
      </div>
    </div>
    <div class="ev-field">
      <label>Pembersihan Drainase</label>
      <input type="text" name="pembersihan_drainase" value="<?php echo htmlspecialchars($data['pembersihan_drainase'] ?? ''); ?>" placeholder="Misal: rutin 2x/bulan">
    </div>

    <div class="ev-section-title">Titik GPS Drainase Rusak <span class="hint">opsional, maksimal 5 titik — isi lat &amp; lon untuk mengaktifkan titik</span></div>
    <?php for ($i = 1; $i <= 5; $i++): $t = $titikExisting[$i] ?? null; ?>
      <div class="ev-titik-box">
        <h4>Titik ke-<?php echo $i; ?></h4>
        <div class="ev-row">
          <div class="ev-field">
            <label>Latitude</label>
            <input type="text" name="titik_lat_<?php echo $i; ?>" value="<?php echo $t ? htmlspecialchars($t['lat']) : ''; ?>" placeholder="-7.9982730">
          </div>
          <div class="ev-field">
            <label>Longitude</label>
            <input type="text" name="titik_lon_<?php echo $i; ?>" value="<?php echo $t ? htmlspecialchars($t['lon']) : ''; ?>" placeholder="112.6318230">
          </div>
        </div>
        <div class="ev-field">
          <label>Foto Dokumentasi <span class="hint">JPG, disimpan otomatis dengan nama sesuai RT/RW/titik</span></label>
          <?php if ($t): $rtStr = str_pad($data['rt'], 2, '0', STR_PAD_LEFT); $rwStr = str_pad($data['rw'], 2, '0', STR_PAD_LEFT); $expectedFile = "rt{$rtStr}_rw{$rwStr}_titik{$i}.jpg"; ?>
            <?php if (file_exists('../assets/drainase/' . $expectedFile)): ?>
              <div class="ev-titik-current">Foto saat ini: <?php echo htmlspecialchars($expectedFile); ?> (upload baru untuk mengganti)</div>
            <?php endif; ?>
          <?php endif; ?>
          <input type="file" name="titik_foto_<?php echo $i; ?>" accept="image/jpeg,image/jpg">
        </div>
        <div class="ev-field">
          <label>Atau Link Dokumentasi Eksternal <span class="hint">dipakai kalau tidak upload foto</span></label>
          <input type="text" name="titik_url_<?php echo $i; ?>" value="<?php echo $t ? htmlspecialchars($t['dokumentasi_url'] ?? '') : ''; ?>" placeholder="https://...">
        </div>
      </div>
    <?php endfor; ?>

    <div class="ev-section-title">Catatan Tambahan</div>
    <div class="ev-field">
      <textarea name="catatan"><?php echo htmlspecialchars($data['catatan'] ?? ''); ?></textarea>
    </div>

    <div class="ev-submit-row">
      <button type="submit" class="ev-btn primary">Simpan</button>
      <a href="survei-list.php" class="ev-btn secondary">Batal</a>
    </div>
  </form>
</div>

<?php include '../includes/admin_footer.php'; ?>