<?php

require_once 'db/queries.php';

$page_title  = "Laporan";
$active_menu = "laporan";

$rekap       = get_rekap_per_rw();
$tpsPoints   = get_tps_points();
$rusakPoints = get_rusak_points();

// Wrapper nama fungsi (biar konsisten dengan penamaan yang dipakai di isi laporan di bawah)
function rwLabel($n) { return rw_label($n); }
function findExtreme($rekap, $key, $type = 'max') { return find_extreme($rekap, $key, $type); }
function weightedAvg($rekap, $key, $totalRT = null) { return weighted_avg($rekap, $key); }

$totalRT = array_sum(array_column($rekap, 'jumlah_rt'));
$totalRW = count($rekap);

$genanganMax = findExtreme($rekap, 'genangan', 'max');
$genanganMin = findExtreme($rekap, 'genangan', 'min');
$tersumbatMax = findExtreme($rekap, 'tersumbat', 'max');
$rusakMax     = findExtreme($rekap, 'rusak_berat', 'max');
$rusakMin     = findExtreme($rekap, 'rusak_berat', 'min');
$septicMax    = findExtreme($rekap, 'limbah_septic', 'max');
$septicMin    = findExtreme($rekap, 'limbah_septic', 'min');
$lingkunganMax = findExtreme($rekap, 'limbah_lingkungan', 'max');
$jambanMax    = findExtreme($rekap, 'jamban', 'max');
$jambanMin    = findExtreme($rekap, 'jamban', 'min');

$avgGenangan   = weightedAvg($rekap, 'genangan');
$avgLingkungan = weightedAvg($rekap, 'limbah_lingkungan');
$avgSeptic     = weightedAvg($rekap, 'limbah_septic');

include 'includes/header.php';
?>

<div style="max-width:900px;margin:0 auto;padding:40px 24px 60px;">

  <div id="laporan-content" style="background:#ffffff;border:1px solid #e3d6b8;border-radius:22px;box-shadow:0 2px 10px rgba(44,38,32,0.08);padding:40px 44px;font-family:Arial,'Segoe UI',sans-serif;font-size:15px;font-weight:400;color:#2a2a2a;line-height:1.7;">

    <div style="border-bottom:3px solid #1b6b45;padding-bottom:16px;margin-bottom:28px;">
      <h1 style="font-family:inherit;color:#1b4332;margin:0 0 6px;font-size:16px;font-weight:700;">Laporan Kondisi Sanitasi</h1>
      <p style="font-family:inherit;font-weight:400;color:#666;margin:0;font-size:15px;">
        Kelurahan Ciptomulyo, Kecamatan Sukun, Kota Malang, Jawa Timur
      </p>
      <p style="font-family:inherit;font-weight:400;color:#999;margin:6px 0 0;font-size:15px;">
        Berdasarkan survei terhadap <?php echo $totalRT; ?> RT di <?php echo $totalRW; ?> RW &middot;
        Sumber: Kuesioner Sanitasi Kelurahan Ciptomulyo (KoboToolbox)
      </p>
    </div>

    <h2 style="font-family:inherit;color:#1b4332;font-size:16px;font-weight:700;">1. Ringkasan Eksekutif</h2>
    <p style="font-size:15px;font-weight:400;">
      Survei kondisi sanitasi di Kelurahan Ciptomulyo mencakup <?php echo $totalRT; ?> RT yang tersebar
      di <?php echo $totalRW; ?> RW. Secara keseluruhan, rata-rata <?php echo $avgGenangan; ?>% RT
      melaporkan adanya genangan air akibat intensitas hujan tinggi dalam setahun terakhir, dan
      <?php echo $avgLingkungan; ?>% RT masih mengelola limbah tinja dengan cara
      menyalurkannya sebagian besar langsung ke lingkungan/sungai, sementara <?php echo $avgSeptic; ?>% RT
      sudah menyalurkan limbah tinja ke septic tank.
    </p>
    <p style="font-size:15px;font-weight:400;">
      Kondisi antar-RW cukup bervariasi. <?php echo rwLabel($genanganMax['rw']); ?> mencatat
      persentase RT dengan genangan tertinggi (<?php echo $genanganMax['genangan']; ?>%), sedangkan
      <?php echo rwLabel($genanganMin['rw']); ?> mencatat yang terendah
      (<?php echo $genanganMin['genangan']; ?>%). Untuk kondisi saluran drainase,
      <?php echo rwLabel($tersumbatMax['rw']); ?> memiliki persentase drainase sering
      tersumbat tertinggi (<?php echo $tersumbatMax['tersumbat']; ?>%) sekaligus persentase drainase rusak
      berat tertinggi (<?php echo $rusakMax['rusak_berat']; ?>%).
    </p>

    <h2 style="font-family:inherit;color:#1b4332;font-size:16px;font-weight:700;margin-top:28px;">2. Temuan Utama</h2>

    <h3 style="font-family:inherit;color:#2d6a4f;font-size:16px;font-weight:700;">2.1 Genangan Air &amp; Saluran Drainase</h3>
    <ul style="padding-left:20px;font-size:15px;font-weight:400;">
      <li><?php echo rwLabel($genanganMax['rw']); ?> memiliki persentase RT dengan genangan tertinggi
          (<?php echo $genanganMax['genangan']; ?>%), sementara <?php echo rwLabel($genanganMin['rw']); ?>
          yang terendah (<?php echo $genanganMin['genangan']; ?>%).</li>
      <li><?php echo rwLabel($tersumbatMax['rw']); ?> paling banyak melaporkan saluran drainase yang sering
          tersumbat (<?php echo $tersumbatMax['tersumbat']; ?>% RT).</li>
      <li><?php echo rwLabel($rusakMax['rw']); ?> memiliki persentase drainase rusak berat tertinggi
          (<?php echo $rusakMax['rusak_berat']; ?>%), sedangkan <?php echo rwLabel($rusakMin['rw']); ?>
          tidak melaporkan drainase rusak berat sama sekali.</li>
      <li>Total <?php echo count($rusakPoints); ?> titik lokasi drainase rusak berat
          berhasil dipetakan dengan koordinat GPS dari seluruh kelurahan.</li>
    </ul>

    <h3 style="font-family:inherit;color:#2d6a4f;font-size:16px;font-weight:700;">2.2 Pengelolaan Limbah Tinja</h3>
    <ul style="padding-left:20px;font-size:15px;font-weight:400;">
      <li><?php echo rwLabel($septicMax['rw']); ?> memiliki persentase tertinggi RT yang menyalurkan limbah
          tinja ke septic tank (<?php echo $septicMax['limbah_septic']; ?>%), sedangkan
          <?php echo rwLabel($septicMin['rw']); ?> yang terendah (<?php echo $septicMin['limbah_septic']; ?>%).</li>
      <li><?php echo rwLabel($lingkunganMax['rw']); ?> memiliki persentase tertinggi RT yang limbah
          tinjanya masih banyak disalurkan langsung ke lingkungan/sungai
          (<?php echo $lingkunganMax['limbah_lingkungan']; ?>%).</li>
    </ul>

    <h3 style="font-family:inherit;color:#2d6a4f;font-size:16px;font-weight:700;">2.3 Fasilitas Sanitasi</h3>
    <ul style="padding-left:20px;font-size:15px;font-weight:400;">
      <li><?php echo rwLabel($jambanMax['rw']); ?> memiliki cakupan jamban komunal tertinggi
          (<?php echo $jambanMax['jamban']; ?>% RT), sementara <?php echo rwLabel($jambanMin['rw']); ?>
          belum memiliki jamban komunal sama sekali (<?php echo $jambanMin['jamban']; ?>%).</li>
      <li>Total <?php echo count($tpsPoints); ?> titik lokasi TPS/TPA berhasil dipetakan
          dengan koordinat GPS dari seluruh kelurahan.</li>
    </ul>

    <h2 style="font-family:inherit;color:#1b4332;font-size:16px;font-weight:700;margin-top:28px;">3. Rekap Data per RW</h2>
    <div style="overflow-x:auto;margin:16px 0 8px;">
      <table style="width:100%;border-collapse:collapse;font-family:inherit;font-size:15px;font-weight:400;background:#fff;
                     box-shadow:0 1px 3px rgba(0,0,0,0.06);border-radius:8px;overflow:hidden;">
        <thead>
          <tr style="background:#1b6b45;color:#fff;">
            <th style="padding:9px 10px;text-align:left;font-weight:700;">RW</th>
            <th style="padding:9px 10px;font-weight:700;">RT</th>
            <th style="padding:9px 10px;font-weight:700;">Genangan</th>
            <th style="padding:9px 10px;font-weight:700;">Drainase<br>Tersumbat</th>
            <th style="padding:9px 10px;font-weight:700;">Drainase<br>Rusak Berat</th>
            <th style="padding:9px 10px;font-weight:700;">Limbah<br>Septic Tank</th>
            <th style="padding:9px 10px;font-weight:700;">Limbah<br>Lingkungan</th>
            <th style="padding:9px 10px;font-weight:700;">Jamban<br>Komunal</th>
            <th style="padding:9px 10px;font-weight:700;">TPS/TPA</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($rekap as $i => $row): ?>
          <tr style="border-bottom:1px solid #eee;<?php echo $i % 2 === 1 ? 'background:#fafbfa;' : ''; ?>">
            <td style="padding:8px 10px;font-weight:400;color:#1b4332;"><?php echo rwLabel($row['rw']); ?></td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['jumlah_rt']; ?></td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['genangan']; ?>%</td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['tersumbat']; ?>%</td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['rusak_berat']; ?>%</td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['limbah_septic']; ?>%</td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['limbah_lingkungan']; ?>%</td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['jamban']; ?>%</td>
            <td style="padding:8px 10px;text-align:center;"><?php echo $row['tps_tpa']; ?>%</td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <p style="font-size:15px;font-weight:400;color:#999;">
      Lihat visualisasi grafik lengkap di halaman <a href="statistik.php" style="color:#1b6b45;">Statistik</a>
      dan sebaran spasial di halaman <a href="peta-tematik.php" style="color:#1b6b45;">Peta Tematik</a>.
    </p>

    <h2 style="font-family:inherit;color:#1b4332;font-size:16px;font-weight:700;margin-top:28px;">4. Rekomendasi Umum</h2>
    <p style="font-size:15px;font-weight:400;margin-bottom:10px;">
      Rekomendasi berikut disusun berdasarkan pola temuan data di atas, sebagai bahan pertimbangan awal
      dan bukan pengganti kajian teknis oleh instansi berwenang.
    </p>
    <ul style="padding-left:20px;font-size:15px;font-weight:400;">
      <li>Prioritaskan perbaikan/pembersihan saluran drainase di <?php echo rwLabel($tersumbatMax['rw']); ?>
          dan <?php echo rwLabel($rusakMax['rw']); ?>, mengingat kedua wilayah ini mencatat persentase
          drainase bermasalah tertinggi.</li>
      <li>Edukasi dan/atau penyediaan fasilitas pengelolaan limbah tinja komunal (septic tank bersama)
          perlu diprioritaskan di <?php echo rwLabel($lingkunganMax['rw']); ?>, mengingat wilayah ini
          memiliki persentase RT yang limbah tinjanya masih langsung ke lingkungan/sungai tertinggi.</li>
      <li>Pertimbangkan penambahan jamban komunal di <?php echo rwLabel($jambanMin['rw']); ?>, yang belum
          memiliki fasilitas tersebut sama sekali menurut data survei.</li>
      <li>Lakukan verifikasi lapangan ulang untuk titik-titik dengan koordinat GPS yang tidak konsisten
          (di luar batas kelurahan), agar peta sebaran titik drainase rusak dan TPS/TPA lebih akurat.</li>
    </ul>

    <h2 style="font-family:inherit;color:#1b4332;font-size:16px;font-weight:700;margin-top:28px;">5. Metodologi &amp; Sumber Data</h2>
    <p style="font-size:15px;font-weight:400;">
      Data dikumpulkan melalui kuesioner digital (KoboToolbox) yang diisi oleh perwakilan/pengurus tiap RT
      di Kelurahan Ciptomulyo, mencakup kondisi tempat pembuangan sampah, keberadaan jamban komunal,
      pengelolaan limbah tinja, dan kondisi saluran drainase. Titik lokasi TPS/TPA dan drainase rusak
      berat direkam menggunakan GPS perangkat surveyor di lapangan. Seluruh angka dan temuan di halaman
      ini dihitung otomatis dari database (bukan teks statis).
    </p>

  </div>

  <div style="margin:16px 0 0;padding:0;text-align:right;font-family:'Segoe UI',Arial,sans-serif;">
    <button id="btn-unduh-pdf" onclick="unduhLaporanPDF()" style="background:#0f7a5c;color:#fff;border:none;
       padding:10px 20px;border-radius:8px;font-weight:700;font-size:15.5px;cursor:pointer;">
      ⬇ Unduh PDF
    </button>
  </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>
<script>
function unduhLaporanPDF() {
  const btn = document.getElementById('btn-unduh-pdf');
  const teksAsli = btn.innerHTML;
  btn.innerHTML = 'Menyiapkan PDF...';
  btn.disabled = true;

  const element = document.getElementById('laporan-content');
  const opt = {
    margin:       [10, 10, 10, 10],
    filename:     'Laporan-Sanitasi-Ciptomulyo.pdf',
    image:        { type: 'jpeg', quality: 0.98 },
    html2canvas:  { scale: 2, useCORS: true },
    jsPDF:        { unit: 'mm', format: 'a4', orientation: 'portrait' },
    pagebreak:    { mode: ['avoid-all', 'css', 'legacy'] }
  };

  html2pdf().set(opt).from(element).save().then(function () {
    btn.innerHTML = teksAsli;
    btn.disabled = false;
  });
}
</script>

<?php include 'includes/footer.php'; ?>