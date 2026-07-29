<?php
/**
 * statistik.php
 * Menampilkan rekap statistik sanitasi per RW dalam bentuk tabel & grafik.
 *
 * Rekap dihitung LANGSUNG dari database (tabel survei_rt) setiap halaman
 * dibuka, pakai fungsi get_rekap_per_rw() di db/queries.php — jadi begitu
 * ada data baru lewat panel admin (/admin), halaman ini otomatis update.
 */

require_once 'db/queries.php';

$page_title  = "Statistik";
$active_menu = "statistik";

$rekap = get_rekap_per_rw();
$rekap_json = json_encode($rekap);
$tpsPoints   = get_tps_points();
$rusakPoints = get_rusak_points();

// ---- Hitung ringkasan tertimbang (weighted by jumlah RT) untuk kartu ringkasan ----
$totalRT = array_sum(array_column($rekap, 'jumlah_rt'));
$overall = [];
foreach (['genangan','tersumbat','rusak_berat','limbah_septic','limbah_lingkungan','jamban','tps_tpa'] as $key) {
    $overall[$key] = weighted_avg($rekap, $key);
}

include 'includes/header.php';
?>

<div class="stats-bar" id="stats-bar">
  <div class="stat-card">
    <div class="stat-value" data-target="<?php echo count($rekap); ?>" id="stat-rw">0</div>
    <div class="stat-label">Total RW</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" data-target="<?php echo $totalRT; ?>" id="stat-rt">0</div>
    <div class="stat-label">RT Disurvei</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" data-target="<?php echo count($tpsPoints); ?>" id="stat-tps">0</div>
    <div class="stat-label">Titik TPS/TPA</div>
  </div>
  <div class="stat-card">
    <div class="stat-value" data-target="<?php echo count($rusakPoints); ?>" id="stat-rusak">0</div>
    <div class="stat-label">Titik Drainase Rusak</div>
  </div>
</div>

<div style="max-width:1100px;margin:0 auto;padding:32px 24px 60px;font-family:'Segoe UI',Arial,sans-serif;">

  <h1 style="color:#1b4332;margin-bottom:4px;">Statistik Sanitasi</h1>
  <p style="color:#666;margin-top:0;font-size:14px;">
    Rekap kondisi sanitasi <?php echo $totalRT; ?> RT di <?php echo count($rekap); ?> RW,
    Kelurahan Ciptomulyo, Kecamatan Sukun, Kota Malang.
  </p>

  <!-- ===== Kartu ringkasan (rata-rata tertimbang seluruh kelurahan) ===== -->
  <div style="display:flex;gap:14px;flex-wrap:wrap;margin:24px 0 36px;">
    <?php
    $cards = [
      ['label' => 'RT dengan Genangan',        'value' => $overall['genangan'],    'bad' => true],
      ['label' => 'Drainase Sering Tersumbat',  'value' => $overall['tersumbat'],   'bad' => true],
      ['label' => 'Drainase Rusak Berat',       'value' => $overall['rusak_berat'], 'bad' => true],
      ['label' => 'Limbah Tinja ke Septic Tank','value' => $overall['limbah_septic'],'bad' => false],
      ['label' => 'Punya Jamban Komunal',       'value' => $overall['jamban'],      'bad' => false],
      ['label' => 'Punya TPS/TPA',              'value' => $overall['tps_tpa'],     'bad' => false],
    ];
    foreach ($cards as $c):
        $color = $c['bad'] ? '#c1121f' : '#1b6b45';
    ?>
    <div style="flex:1;min-width:150px;background:#fff;border:1px solid #e2e8e4;border-radius:10px;
                padding:16px;text-align:center;box-shadow:0 1px 3px rgba(0,0,0,0.04);">
      <div style="font-size:24px;font-weight:800;color:<?php echo $color; ?>;"><?php echo $c['value']; ?>%</div>
      <div style="font-size:11.5px;color:#667;margin-top:4px;"><?php echo $c['label']; ?></div>
    </div>
    <?php endforeach; ?>
  </div>

  <!-- ===== Tabel rekap per RW ===== -->
  <h2 style="color:#1b4332;font-size:18px;margin-bottom:12px;">Rekap Per RW</h2>
  <div style="overflow-x:auto;margin-bottom:40px;">
    <table style="width:100%;border-collapse:collapse;font-size:12.5px;background:#fff;
                   box-shadow:0 1px 3px rgba(0,0,0,0.06);border-radius:8px;overflow:hidden;">
      <thead>
        <tr style="background:#1b6b45;color:#fff;">
          <th style="padding:10px 12px;text-align:left;">RW</th>
          <th style="padding:10px 12px;">Jumlah RT</th>
          <th style="padding:10px 12px;">Genangan</th>
          <th style="padding:10px 12px;">Drainase Tersumbat</th>
          <th style="padding:10px 12px;">Drainase Rusak Berat</th>
          <th style="padding:10px 12px;">Limbah→Septic Tank</th>
          <th style="padding:10px 12px;">Limbah→Lingkungan</th>
          <th style="padding:10px 12px;">Jamban Komunal</th>
          <th style="padding:10px 12px;">TPS/TPA</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($rekap as $i => $row): ?>
        <tr style="border-bottom:1px solid #eee;<?php echo $i % 2 === 1 ? 'background:#fafbfa;' : ''; ?>">
          <td style="padding:9px 12px;font-weight:700;color:#1b4332;">RW <?php echo str_pad($row['rw'], 3, '0', STR_PAD_LEFT); ?></td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['jumlah_rt']; ?></td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['genangan']; ?>%</td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['tersumbat']; ?>%</td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['rusak_berat']; ?>%</td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['limbah_septic']; ?>%</td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['limbah_lingkungan']; ?>%</td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['jamban']; ?>%</td>
          <td style="padding:9px 12px;text-align:center;"><?php echo $row['tps_tpa']; ?>%</td>
        </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>

  <!-- ===== Grafik ===== -->
  <h2 style="color:#1b4332;font-size:18px;margin-bottom:12px;">Perbandingan Kondisi Drainase per RW</h2>
  <div style="background:#fff;border:1px solid #e2e8e4;border-radius:10px;padding:20px;margin-bottom:36px;">
    <canvas id="chartDrainase" height="90"></canvas>
  </div>

  <h2 style="color:#1b4332;font-size:18px;margin-bottom:12px;">Pengelolaan Limbah Tinja per RW</h2>
  <div style="background:#fff;border:1px solid #e2e8e4;border-radius:10px;padding:20px;margin-bottom:36px;">
    <canvas id="chartLimbah" height="90"></canvas>
  </div>

  <div style="display:flex;gap:20px;flex-wrap:wrap;">
    <div style="flex:1;min-width:280px;background:#fff;border:1px solid #e2e8e4;border-radius:10px;padding:20px;">
      <h2 style="color:#1b4332;font-size:16px;margin:0 0 12px;">Pengelolaan Limbah Tinja (Kelurahan)</h2>
      <canvas id="chartLimbahPie"></canvas>
    </div>
    <div style="flex:1;min-width:280px;background:#fff;border:1px solid #e2e8e4;border-radius:10px;padding:20px;">
      <h2 style="color:#1b4332;font-size:16px;margin:0 0 12px;">Fasilitas Sanitasi (Kelurahan)</h2>
      <canvas id="chartFasilitasPie"></canvas>
    </div>
  </div>

</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.0/chart.umd.min.js"></script>
<script>
// ===== Animasi angka naik untuk kartu ringkasan di atas =====
function animateCount(el, target, duration = 900) {
  const startTime = performance.now();
  function tick(now) {
    const progress = Math.min((now - startTime) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    el.textContent = Math.round(target * eased);
    if (progress < 1) requestAnimationFrame(tick);
  }
  requestAnimationFrame(tick);
}
document.querySelectorAll('.stat-value').forEach(el => {
  animateCount(el, parseInt(el.dataset.target, 10) || 0);
});

const rekap = <?php echo $rekap_json ?: '[]'; ?>;
const rwLabels = rekap.map(r => 'RW ' + String(r.rw).padStart(3, '0'));

const palette = {
  genangan: '#e76f5f', tersumbat: '#f4a261', rusak_berat: '#c1121f',
  septic: '#2d6a4f', sebagian: '#87bba2', lingkungan: '#e76f5f', tidak_tahu: '#cccccc',
  jamban: '#2a9d8f', tps: '#e9c46a'
};

// ===== Chart 1: Grouped bar — kondisi drainase per RW =====
new Chart(document.getElementById('chartDrainase'), {
  type: 'bar',
  data: {
    labels: rwLabels,
    datasets: [
      { label: 'Genangan Air', data: rekap.map(r => r.genangan), backgroundColor: palette.genangan },
      { label: 'Drainase Tersumbat', data: rekap.map(r => r.tersumbat), backgroundColor: palette.tersumbat },
      { label: 'Drainase Rusak Berat', data: rekap.map(r => r.rusak_berat), backgroundColor: palette.rusak_berat },
    ]
  },
  options: {
    responsive: true,
    plugins: { legend: { position: 'bottom' } },
    scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } } }
  }
});

// ===== Chart 2: Grouped bar — pengelolaan limbah tinja per RW =====
new Chart(document.getElementById('chartLimbah'), {
  type: 'bar',
  data: {
    labels: rwLabels,
    datasets: [
      { label: 'Septic Tank', data: rekap.map(r => r.limbah_septic), backgroundColor: palette.septic },
      { label: 'Sebagian Septic Tank', data: rekap.map(r => r.limbah_sebagian), backgroundColor: palette.sebagian },
      { label: 'Langsung ke Lingkungan', data: rekap.map(r => r.limbah_lingkungan), backgroundColor: palette.lingkungan },
      { label: 'Tidak Diketahui', data: rekap.map(r => r.limbah_tidak_diketahui), backgroundColor: palette.tidak_tahu },
    ]
  },
  options: {
    responsive: true,
    plugins: { legend: { position: 'bottom' } },
    scales: { y: { beginAtZero: true, max: 100, ticks: { callback: v => v + '%' } }, x: { stacked: false } }
  }
});

// ===== Chart 3: Pie — agregat pengelolaan limbah tinja se-kelurahan (tertimbang jumlah RT) =====
function weightedTotal(key) {
  return rekap.reduce((sum, r) => sum + (r.jumlah_rt * (r[key] || 0) / 100), 0);
}
const totalRT = rekap.reduce((s, r) => s + r.jumlah_rt, 0);

new Chart(document.getElementById('chartLimbahPie'), {
  type: 'doughnut',
  data: {
    labels: ['Septic Tank', 'Sebagian Septic Tank', 'Langsung ke Lingkungan', 'Tidak Diketahui'],
    datasets: [{
      data: [
        weightedTotal('limbah_septic'), weightedTotal('limbah_sebagian'),
        weightedTotal('limbah_lingkungan'), weightedTotal('limbah_tidak_diketahui')
      ],
      backgroundColor: [palette.septic, palette.sebagian, palette.lingkungan, palette.tidak_tahu]
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' },
      tooltip: { callbacks: { label: ctx => `${ctx.label}: ${Math.round(ctx.parsed/totalRT*100)}% RT` } }
    }
  }
});

// ===== Chart 4: Pie — fasilitas sanitasi (jamban komunal & TPS/TPA) =====
new Chart(document.getElementById('chartFasilitasPie'), {
  type: 'doughnut',
  data: {
    labels: ['Punya Jamban Komunal', 'Tidak Punya Jamban Komunal'],
    datasets: [{
      data: [weightedTotal('jamban'), totalRT - weightedTotal('jamban')],
      backgroundColor: [palette.jamban, '#e2e8e4']
    }]
  },
  options: {
    responsive: true,
    plugins: {
      legend: { position: 'bottom' },
      tooltip: { callbacks: { label: ctx => `${ctx.label}: ${Math.round(ctx.parsed/totalRT*100)}% RT` } }
    }
  }
});
</script>

<?php include 'includes/footer.php'; ?>
