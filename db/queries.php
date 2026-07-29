<?php
/**
 * db/queries.php
 * Kumpulan fungsi query yang dipakai bareng di peta-tematik.php,
 * statistik.php, dan laporan.php. Semua angka rekap dihitung langsung
 * dari tabel survei_rt tiap kali dipanggil (bukan disimpan statis) —
 * jadi begitu ada data baru masuk lewat panel admin, semua halaman
 * otomatis ikut update.
 */
require_once __DIR__ . '/config.php';

/**
 * Rekap persentase per RW, mirror dari formula COUNTIFS yang dulu
 * dipakai di Excel.
 */
function get_rekap_per_rw() {
    $pdo = get_db();
    $sql = "
        SELECT
          rw,
          COUNT(*) AS jumlah_rt,
          ROUND(SUM(tps_tpa_ada='Ada')/COUNT(*)*100,1) AS tps_tpa,
          ROUND(SUM(jamban_komunal_ada='Ada')/COUNT(*)*100,1) AS jamban,
          ROUND(SUM(genangan_ada='Ada')/COUNT(*)*100,1) AS genangan,
          ROUND(SUM(drainase_tersumbat='Ya')/NULLIF(SUM(drainase_tersumbat IS NOT NULL),0)*100,1) AS tersumbat,
          ROUND(SUM(drainase_rusak_berat='Ada')/NULLIF(SUM(drainase_rusak_berat IS NOT NULL),0)*100,1) AS rusak_berat,
          ROUND(SUM(pengelolaan_limbah_tinja='Disalurkan ke septic tank')/COUNT(*)*100,1) AS limbah_septic,
          ROUND(SUM(pengelolaan_limbah_tinja='Sebagian ke septic tank, sebagian ke lingkungan')/COUNT(*)*100,1) AS limbah_sebagian,
          ROUND(SUM(pengelolaan_limbah_tinja='Banyak yang langsung ke lingkungan/sungai')/COUNT(*)*100,1) AS limbah_lingkungan,
          ROUND(SUM(pengelolaan_limbah_tinja='Tidak diketahui')/COUNT(*)*100,1) AS limbah_tidak_diketahui
        FROM survei_rt
        GROUP BY rw
        ORDER BY rw
    ";
    $stmt = $pdo->query($sql);
    $rows = $stmt->fetchAll();
    // Pastikan semua nilai numerik jadi float/int (PDO kadang balikin string)
    foreach ($rows as &$r) {
        foreach ($r as $k => $v) {
            if ($k !== 'rw' && $k !== 'jumlah_rt') $r[$k] = $v === null ? 0 : (float) $v;
            else $r[$k] = (int) $v;
        }
    }
    return $rows;
}

/**
 * Hitung bounding box batas Kelurahan Ciptomulyo dari file geojson statis.
 * Dipakai buat menyaring titik GPS yang jelas-jelas di luar wilayah
 * (biasanya karena galat GPS device saat survei).
 */
function get_kelurahan_bounds() {
    static $bounds = null;
    if ($bounds !== null) return $bounds;

    $path = __DIR__ . '/../data/rw_boundaries.geojson';
    if (!file_exists($path)) return null;

    $geojson = json_decode(file_get_contents($path), true);
    $minx = $miny = INF; $maxx = $maxy = -INF;

    $walk = function ($coords) use (&$walk, &$minx, &$miny, &$maxx, &$maxy) {
        if (is_numeric($coords[0])) {
            [$x, $y] = $coords;
            if ($x < $minx) $minx = $x; if ($x > $maxx) $maxx = $x;
            if ($y < $miny) $miny = $y; if ($y > $maxy) $maxy = $y;
        } else {
            foreach ($coords as $c) $walk($c);
        }
    };
    foreach ($geojson['features'] as $f) { $walk($f['geometry']['coordinates']); }

    $pad = 0.001;
    $bounds = ['minx' => $minx - $pad, 'miny' => $miny - $pad, 'maxx' => $maxx + $pad, 'maxy' => $maxy + $pad];
    return $bounds;
}

/** Saring titik-titik yang koordinatnya di luar batas kelurahan */
function filter_points_in_bounds($points) {
    $b = get_kelurahan_bounds();
    if ($b === null) return $points; // kalau file boundary tidak ada, jangan filter apa-apa
    return array_values(array_filter($points, function ($p) use ($b) {
        return $p['lon'] >= $b['minx'] && $p['lon'] <= $b['maxx']
            && $p['lat'] >= $b['miny'] && $p['lat'] <= $b['maxy'];
    }));
}

/** Titik lokasi TPS/TPA yang punya koordinat GPS */
function get_tps_points() {
    $pdo = get_db();
    $stmt = $pdo->query("
        SELECT rw, rt, lokasi_tps_lat AS lat, lokasi_tps_lon AS lon
        FROM survei_rt
        WHERE tps_tpa_ada = 'Ada' AND lokasi_tps_lat IS NOT NULL AND lokasi_tps_lon IS NOT NULL
    ");
    $points = $stmt->fetchAll();
    foreach ($points as &$p) { $p['lat'] = (float) $p['lat']; $p['lon'] = (float) $p['lon']; }
    return filter_points_in_bounds($points);
}

/**
 * Titik lokasi drainase rusak berat (bisa lebih dari satu per RT).
 *
 * Foto dokumentasi diprioritaskan dari file lokal di assets/drainase/
 * dengan pola nama "rt{RT}_rw{RW}_titik{urutan}.jpg" — foto-foto ini
 * sudah didownload manual dari KoboToolbox karena link API Kobo di
 * kolom dokumentasi_url bersifat privat (butuh token) dan tidak bisa
 * dipakai langsung sebagai src <img> di browser publik.
 *
 * Kalau file lokal untuk suatu titik belum ada, baru fallback ke
 * dokumentasi_url dari database (kalau ada), atau kosong sama sekali.
 */
function get_rusak_points() {
    $pdo = get_db();
    $stmt = $pdo->query("
        SELECT s.rw, s.rt, d.urutan_titik AS titik, d.lat, d.lon, d.dokumentasi_url
        FROM drainase_rusak_titik d
        JOIN survei_rt s ON s.id = d.survei_rt_id
        ORDER BY s.rw, s.rt, d.urutan_titik
    ");
    $points = $stmt->fetchAll();

    foreach ($points as &$p) {
        $p['lat'] = (float) $p['lat'];
        $p['lon'] = (float) $p['lon'];

        $rtStr = str_pad($p['rt'], 2, '0', STR_PAD_LEFT);
        $rwStr = str_pad($p['rw'], 2, '0', STR_PAD_LEFT);
        $filename = "rt{$rtStr}_rw{$rwStr}_titik{$p['titik']}.jpg";
        $localPath = __DIR__ . '/../assets/drainase/' . $filename;

        if (file_exists($localPath)) {
            $p['dokumentasi'] = 'assets/drainase/' . $filename;
        } else {
            $p['dokumentasi'] = $p['dokumentasi_url'] ?: null;
        }
        unset($p['dokumentasi_url']);
    }

    return filter_points_in_bounds($points);
}

/** Rata-rata tertimbang (dibobot jumlah RT) untuk satu indikator — dipakai di laporan/statistik */
function weighted_avg($rekap, $key) {
    $totalRT = array_sum(array_column($rekap, 'jumlah_rt'));
    if ($totalRT == 0) return 0;
    $sum = 0;
    foreach ($rekap as $r) { $sum += $r['jumlah_rt'] * ($r[$key] / 100); }
    return round($sum / $totalRT * 100, 1);
}

function find_extreme($rekap, $key, $type = 'max') {
    $best = null;
    foreach ($rekap as $r) {
        if ($best === null) { $best = $r; continue; }
        if ($type === 'max' && $r[$key] > $best[$key]) $best = $r;
        if ($type === 'min' && $r[$key] < $best[$key]) $best = $r;
    }
    return $best;
}

function rw_label($n) { return 'RW ' . str_pad($n, 3, '0', STR_PAD_LEFT); }

/* ================== Kegiatan & Dokumentasi ================== */

/** Ambil semua kegiatan untuk ditampilkan di halaman publik, urut sesuai kolom `urutan` */
function get_all_kegiatan() {
    $pdo = get_db();
    $stmt = $pdo->query("SELECT * FROM kegiatan ORDER BY urutan ASC, id ASC");
    return $stmt->fetchAll();
}

/** Ambil 1 kegiatan berdasarkan ID (dipakai di halaman detail) */
function get_kegiatan_by_id($id) {
    $pdo = get_db();
    $stmt = $pdo->prepare("SELECT * FROM kegiatan WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    return $row ?: null;
}

/** Simpan kegiatan baru. Return ID kegiatan yang baru dibuat. */
function insert_kegiatan($data) {
    $pdo = get_db();
    $stmt = $pdo->prepare("
        INSERT INTO kegiatan (judul, tag, tag_warna, jenis, deskripsi, gambar_utama, galeri, link_eksternal, urutan)
        VALUES (:judul, :tag, :tag_warna, :jenis, :deskripsi, :gambar_utama, :galeri, :link_eksternal, :urutan)
    ");
    $stmt->execute([
        ':judul'          => $data['judul'],
        ':tag'            => $data['tag'],
        ':tag_warna'      => $data['tag_warna'],
        ':jenis'          => $data['jenis'],
        ':deskripsi'      => $data['deskripsi'],
        ':gambar_utama'   => $data['gambar_utama'],
        ':galeri'         => $data['galeri'],
        ':link_eksternal' => $data['link_eksternal'],
        ':urutan'         => $data['urutan'],
    ]);
    return $pdo->lastInsertId();
}

/** Update kegiatan yang sudah ada berdasarkan ID */
function update_kegiatan($id, $data) {
    $pdo = get_db();

    $stmt = $pdo->prepare("
        UPDATE kegiatan
        SET
            judul = :judul,
            tag = :tag,
            tag_warna = :tag_warna,
            jenis = :jenis,
            deskripsi = :deskripsi,
            gambar_utama = :gambar_utama,
            galeri = :galeri,
            link_eksternal = :link_eksternal,
            urutan = :urutan
        WHERE id = :id
    ");

    $stmt->execute([
        ':judul'          => $data['judul'],
        ':tag'            => $data['tag'],
        ':tag_warna'      => $data['tag_warna'],
        ':jenis'          => $data['jenis'],
        ':deskripsi'      => $data['deskripsi'],
        ':gambar_utama'   => $data['gambar_utama'],
        ':galeri'         => $data['galeri'],
        ':link_eksternal' => $data['link_eksternal'],
        ':urutan'         => $data['urutan'],
        ':id'             => $id
    ]);

    return $stmt->rowCount();
}

/** Hapus kegiatan berdasarkan ID */
function delete_kegiatan($id) {
    $pdo = get_db();
    $stmt = $pdo->prepare("DELETE FROM kegiatan WHERE id = ?");
    $stmt->execute([$id]);
}


/* ================== Admin: CRUD Data Survei RT ================== */

/** Ambil semua data survei RT, urut RW lalu RT, untuk ditampilkan di dashboard admin */
function get_all_survei() {
    $pdo = get_db();
    return $pdo->query("SELECT * FROM survei_rt ORDER BY rw ASC, rt ASC")->fetchAll();
}

/** Ambil 1 data survei RT berdasarkan ID, termasuk daftar titik drainase rusaknya */
function get_survei_by_id($id) {
    $pdo = get_db();
    $stmt = $pdo->prepare("SELECT * FROM survei_rt WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch();
    if (!$row) return null;

    $stmt2 = $pdo->prepare("SELECT * FROM drainase_rusak_titik WHERE survei_rt_id = ? ORDER BY urutan_titik ASC");
    $stmt2->execute([$id]);
    $row['titik_list'] = $stmt2->fetchAll();
    return $row;
}

/** Simpan data survei RT baru. Return ID baris yang baru dibuat. */
function insert_survei($d) {
    $pdo = get_db();
    $stmt = $pdo->prepare("
        INSERT INTO survei_rt (
            rw, rt, nama_pemberi_informasi, jabatan_pemberi_informasi,
            tps_tpa_ada, lokasi_tps_lat, lokasi_tps_lon,
            jamban_komunal_ada, pembersihan_jamban, pengelolaan_limbah_tinja,
            genangan_ada, tinggi_genangan, waktu_surut_keterangan,
            drainase_ada, drainase_rusak_berat, drainase_lapor, laporan_bentuk,
            drainase_tersumbat, penyebab_sumbatan, penyebab_lainnya, pembersihan_drainase,
            catatan
        ) VALUES (
            :rw, :rt, :nama_pemberi_informasi, :jabatan_pemberi_informasi,
            :tps_tpa_ada, :lokasi_tps_lat, :lokasi_tps_lon,
            :jamban_komunal_ada, :pembersihan_jamban, :pengelolaan_limbah_tinja,
            :genangan_ada, :tinggi_genangan, :waktu_surut_keterangan,
            :drainase_ada, :drainase_rusak_berat, :drainase_lapor, :laporan_bentuk,
            :drainase_tersumbat, :penyebab_sumbatan, :penyebab_lainnya, :pembersihan_drainase,
            :catatan
        )
    ");
    $stmt->execute(survei_bind_params($d));
    return $pdo->lastInsertId();
}

/** Update data survei RT yang sudah ada */
function update_survei($id, $d) {
    $pdo = get_db();
    $stmt = $pdo->prepare("
        UPDATE survei_rt SET
            rw = :rw, rt = :rt, nama_pemberi_informasi = :nama_pemberi_informasi,
            jabatan_pemberi_informasi = :jabatan_pemberi_informasi,
            tps_tpa_ada = :tps_tpa_ada, lokasi_tps_lat = :lokasi_tps_lat, lokasi_tps_lon = :lokasi_tps_lon,
            jamban_komunal_ada = :jamban_komunal_ada, pembersihan_jamban = :pembersihan_jamban,
            pengelolaan_limbah_tinja = :pengelolaan_limbah_tinja,
            genangan_ada = :genangan_ada, tinggi_genangan = :tinggi_genangan,
            waktu_surut_keterangan = :waktu_surut_keterangan,
            drainase_ada = :drainase_ada, drainase_rusak_berat = :drainase_rusak_berat,
            drainase_lapor = :drainase_lapor, laporan_bentuk = :laporan_bentuk,
            drainase_tersumbat = :drainase_tersumbat, penyebab_sumbatan = :penyebab_sumbatan,
            penyebab_lainnya = :penyebab_lainnya, pembersihan_drainase = :pembersihan_drainase,
            catatan = :catatan
        WHERE id = :id
    ");
    $params = survei_bind_params($d);
    $params[':id'] = $id;
    $stmt->execute($params);
}

/** Helper: susun array parameter bind supaya insert & update tidak duplikasi kode */
function survei_bind_params($d) {
    return [
        ':rw'                         => $d['rw'],
        ':rt'                         => $d['rt'],
        ':nama_pemberi_informasi'     => $d['nama_pemberi_informasi'] ?: null,
        ':jabatan_pemberi_informasi'  => $d['jabatan_pemberi_informasi'] ?: null,
        ':tps_tpa_ada'                => $d['tps_tpa_ada'],
        ':lokasi_tps_lat'             => $d['lokasi_tps_lat'] !== '' ? $d['lokasi_tps_lat'] : null,
        ':lokasi_tps_lon'             => $d['lokasi_tps_lon'] !== '' ? $d['lokasi_tps_lon'] : null,
        ':jamban_komunal_ada'         => $d['jamban_komunal_ada'],
        ':pembersihan_jamban'         => $d['pembersihan_jamban'] ?: null,
        ':pengelolaan_limbah_tinja'   => $d['pengelolaan_limbah_tinja'] ?: null,
        ':genangan_ada'               => $d['genangan_ada'],
        ':tinggi_genangan'            => $d['tinggi_genangan'] ?: null,
        ':waktu_surut_keterangan'     => $d['waktu_surut_keterangan'] ?: null,
        ':drainase_ada'               => $d['drainase_ada'] ?: null,
        ':drainase_rusak_berat'       => $d['drainase_rusak_berat'] ?: null,
        ':drainase_lapor'             => $d['drainase_lapor'] ?: null,
        ':laporan_bentuk'             => $d['laporan_bentuk'] ?: null,
        ':drainase_tersumbat'         => $d['drainase_tersumbat'] ?: null,
        ':penyebab_sumbatan'          => $d['penyebab_sumbatan'] ?: null,
        ':penyebab_lainnya'           => $d['penyebab_lainnya'] ?: null,
        ':pembersihan_drainase'       => $d['pembersihan_drainase'] ?: null,
        ':catatan'                    => $d['catatan'] ?: null,
    ];
}

/** Hapus data survei RT (titik drainase rusak ikut terhapus otomatis lewat delete_titik_by_survei sebelum ini dipanggil) */
function delete_survei($id) {
    $pdo = get_db();
    $stmt = $pdo->prepare("DELETE FROM survei_rt WHERE id = ?");
    $stmt->execute([$id]);
}

/** Hapus semua titik drainase rusak milik satu survei RT (dipanggil sebelum insert ulang saat update) */
function delete_titik_by_survei($survei_id) {
    $pdo = get_db();
    $stmt = $pdo->prepare("SELECT * FROM drainase_rusak_titik WHERE survei_rt_id = ?");
    $stmt->execute([$survei_id]);
    $rows = $stmt->fetchAll();
    $pdo->prepare("DELETE FROM drainase_rusak_titik WHERE survei_rt_id = ?")->execute([$survei_id]);
    return $rows; // dikembalikan supaya file dokumentasi lama bisa ikut dihapus dari server kalau perlu
}

/** Tambah 1 titik drainase rusak untuk sebuah survei RT */
function insert_titik_rusak($survei_id, $urutan, $lat, $lon, $dokumentasi_url) {
    $pdo = get_db();
    $stmt = $pdo->prepare("
        INSERT INTO drainase_rusak_titik (survei_rt_id, urutan_titik, lat, lon, dokumentasi_url)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->execute([$survei_id, $urutan, $lat, $lon, $dokumentasi_url]);
}
