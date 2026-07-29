<?php
require 'auth.php';
require_once '../db/config.php';
require_once '../db/queries.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$admin_title = 'Data Sanitasi Ciptomulyo';
include '../includes/admin_header.php';

$filterRw    = isset($_GET['rw']) && $_GET['rw'] !== '' ? (int) $_GET['rw'] : null;
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

$allData = get_all_survei();

$rwList = array_values(array_unique(array_map(function ($r) { return (int) $r['rw']; }, $allData)));
sort($rwList);

// ===== Ringkasan Data =====
$totalRw = count($rwList);
$totalRt = count($allData);

$rtPerRw = [];

foreach ($allData as $row) {
    $rw = (int)$row['rw'];

    if (!isset($rtPerRw[$rw])) {
        $rtPerRw[$rw] = [];
    }

    // supaya RT tidak dihitung dua kali
    $rtPerRw[$rw][$row['rt']] = true;
}

// ===== Filter RW =====
$filtered = $filterRw !== null
    ? array_values(array_filter($allData, function ($r) use ($filterRw) { return (int) $r['rw'] === $filterRw; }))
    : $allData;

// ===== Pencarian =====
if ($searchQuery !== '') {
    $needle = strtolower($searchQuery);
    $filtered = array_values(array_filter($filtered, function ($r) use ($needle) {
        $rwPadded = str_pad($r['rw'], 3, '0', STR_PAD_LEFT);
        $rtPadded = str_pad($r['rt'], 2, '0', STR_PAD_LEFT);
        $haystack = strtolower(implode(' ', [
            'rw ' . $r['rw'],
            'rw ' . $rwPadded,
            $rwPadded,
            'rt ' . $r['rt'],
            'rt ' . $rtPadded,
            $rtPadded,
            $r['tps_tpa_ada'],
            $r['jamban_komunal_ada'],
            $r['genangan_ada'],
            $r['drainase_rusak_berat'] ?? '',
        ]));
        return strpos($haystack, $needle) !== false;
    }));
}

// ===== Pagination =====
$perPageOptions = [10, 25, 50, 100];
$perPage = isset($_GET['per_page']) && in_array((int) $_GET['per_page'], $perPageOptions)
    ? (int) $_GET['per_page'] : 10;

$totalItems = count($filtered);
$totalPages = max(1, (int) ceil($totalItems / $perPage));
$page       = isset($_GET['page']) ? (int) $_GET['page'] : 1;
if ($page < 1) $page = 1;
if ($page > $totalPages) $page = $totalPages;

$data = array_slice($filtered, ($page - 1) * $perPage, $perPage);

/** Bangun query string, menimpa parameter tertentu dan mempertahankan sisanya */
function ad_url(array $overrides = []) {
    global $filterRw, $searchQuery, $perPage, $page;
    $params = [
        'rw'       => $filterRw !== null ? $filterRw : '',
        'q'        => $searchQuery,
        'per_page' => $perPage,
        'page'     => $page,
    ];
    $params = array_merge($params, $overrides);
    $params = array_filter($params, function ($v) { return $v !== null && $v !== ''; });
    return '?' . http_build_query($params);
}
?>
<link rel="stylesheet" href="admin.css">

<div class="ad-container">
  <div class="ad-section-head">
    <h1 class="ad-h1" style="margin:0;">Data Sanitasi Ciptomulyo</h1>
  </div>

  <?php if ($flash): ?>
    <div class="ad-flash <?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
  <?php endif; ?>


  <?php if ($flash): ?>
    <div class="ad-flash <?php echo htmlspecialchars($flash['type']); ?>">
        <?php echo htmlspecialchars($flash['message']); ?>
    </div>
<?php endif; ?>

<!-- CARD RINGKASAN -->
<div class="ad-summary-grid">

    <div class="ad-summary-card green">
        <div class="ad-summary-number"><?php echo $totalRw; ?></div>
        <div class="ad-summary-title">Total RW</div>
    </div>

    <div class="ad-summary-card blue">
        <div class="ad-summary-number"><?php echo $totalRt; ?></div>
        <div class="ad-summary-title">Total RT</div>
    </div>

    <?php
    $summaryColors = ['green', 'blue', 'orange', 'purple', 'teal'];
    $colorIndex = 0;
    foreach ($rtPerRw as $rw => $rts):
        $cardColor = $summaryColors[$colorIndex % count($summaryColors)];
        $colorIndex++;
    ?>
        <div class="ad-summary-card <?php echo $cardColor; ?>">
            <div class="ad-summary-number">
                <?php echo count($rts); ?>
            </div>

            <div class="ad-summary-title">
                RW <?php echo str_pad($rw, 3, '0', STR_PAD_LEFT); ?>
            </div>

            <div class="ad-summary-sub">
                Jumlah RT
            </div>
        </div>
    <?php endforeach; ?>

</div>

<div class="ad-toolbar"></div>

  <div class="ad-toolbar">
    <form class="ad-search-box" method="get">
      <?php if ($filterRw !== null): ?><input type="hidden" name="rw" value="<?php echo $filterRw; ?>"><?php endif; ?>
      <input type="hidden" name="per_page" value="<?php echo $perPage; ?>">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Cari RW, RT, atau status...">
    </form>

    <div class="ad-toolbar-right">
      <a href="dashboard.php" class="ad-btn">Kembali ke Dashboard</a>

      <?php if (!empty($rwList)): ?>
        <form class="ad-filter" method="get">
          <?php if ($searchQuery !== ''): ?><input type="hidden" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>"><?php endif; ?>
          <input type="hidden" name="per_page" value="<?php echo $perPage; ?>">
          <select name="rw" id="rw" onchange="this.form.submit()">
            <option value="">Semua RW</option>
            <?php foreach ($rwList as $rw): ?>
              <option value="<?php echo $rw; ?>" <?php echo $filterRw === $rw ? 'selected' : ''; ?>>
                <?php echo rw_label($rw); ?>
              </option>
            <?php endforeach; ?>
          </select>
        </form>
      <?php endif; ?>

      <a href="edit.php" class="ad-btn">Tambah Data</a>
    </div>
  </div>

  <?php if (empty($data)): ?>
    <div class="ad-empty">
      <?php echo $searchQuery !== '' || $filterRw !== null ? 'Tidak ada data yang cocok.' : 'Belum ada data survei RT. Klik "Tambah Data" untuk menambahkan.'; ?>
    </div>
  <?php else: ?>
    <table class="ad-table">
      <thead>
        <tr>
          <th>RW</th>
          <th>RT</th>
          <th>TPS/TPA</th>
          <th>Jamban</th>
          <th>Genangan</th>
          <th>Drainase Rusak</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($data as $row): ?>
          <tr>
            <td><?php echo str_pad($row['rw'], 3, '0', STR_PAD_LEFT); ?></td>
            <td><?php echo str_pad($row['rt'], 2, '0', STR_PAD_LEFT); ?></td>
            <td><span class="ad-badge <?php echo $row['tps_tpa_ada'] === 'Ada' ? 'ada' : 'tidak'; ?>"><?php echo htmlspecialchars($row['tps_tpa_ada']); ?></span></td>
            <td><span class="ad-badge <?php echo $row['jamban_komunal_ada'] === 'Ada' ? 'ada' : 'tidak'; ?>"><?php echo htmlspecialchars($row['jamban_komunal_ada']); ?></span></td>
            <td><span class="ad-badge <?php echo $row['genangan_ada'] === 'Ada' ? 'ada' : 'tidak'; ?>"><?php echo htmlspecialchars($row['genangan_ada']); ?></span></td>
            <td><span class="ad-badge <?php echo $row['drainase_rusak_berat'] === 'Ada' ? 'ada' : 'tidak'; ?>"><?php echo htmlspecialchars($row['drainase_rusak_berat'] ?? '-'); ?></span></td>
            <td class="ad-actions">
              <a class="edit" href="edit.php?id=<?php echo (int) $row['id']; ?>">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
                Edit
              </a>
              <a class="delete" href="delete.php?id=<?php echo (int) $row['id']; ?>" onclick="return confirm('Yakin mau hapus data RT <?php echo (int) $row['rt']; ?> RW <?php echo (int) $row['rw']; ?>? Semua titik drainase rusak terkait juga akan ikut terhapus.');">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                Hapus
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="ad-pagination-bar">
      <div></div>

      <div class="ad-pagination-inner">
        <form class="ad-pp-select" method="get">
          <?php if ($filterRw !== null): ?><input type="hidden" name="rw" value="<?php echo $filterRw; ?>"><?php endif; ?>
          <?php if ($searchQuery !== ''): ?><input type="hidden" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>"><?php endif; ?>
          <input type="hidden" name="page" value="1">
          <label for="per_page">Rows per page</label>
          <select name="per_page" id="per_page" onchange="this.form.submit()">
            <?php foreach ($perPageOptions as $opt): ?>
              <option value="<?php echo $opt; ?>" <?php echo $opt === $perPage ? 'selected' : ''; ?>><?php echo $opt; ?></option>
            <?php endforeach; ?>
          </select>
        </form>

        <div class="ad-page-info">Page <?php echo $page; ?> of <?php echo $totalPages; ?></div>

        <div class="ad-pg-nav">
          <a class="ad-pg-btn <?php echo $page <= 1 ? 'disabled' : ''; ?>" href="<?php echo ad_url(['page' => 1]); ?>" aria-label="Halaman pertama">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
          </a>
          <a class="ad-pg-btn <?php echo $page <= 1 ? 'disabled' : ''; ?>" href="<?php echo ad_url(['page' => max(1, $page - 1)]); ?>" aria-label="Halaman sebelumnya">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
          </a>
          <a class="ad-pg-btn <?php echo $page >= $totalPages ? 'disabled' : ''; ?>" href="<?php echo ad_url(['page' => min($totalPages, $page + 1)]); ?>" aria-label="Halaman selanjutnya">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
          <a class="ad-pg-btn <?php echo $page >= $totalPages ? 'disabled' : ''; ?>" href="<?php echo ad_url(['page' => $totalPages]); ?>" aria-label="Halaman terakhir">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include '../includes/admin_footer.php'; ?>