<?php
session_start();
if (!isset($_SESSION['admin_username'])) {
    header('Location: login.php');
    exit;
}
require_once '../db/config.php';
require_once '../db/queries.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$admin_title = 'Kelola Kegiatan';
include '../includes/admin_header.php';

$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';

$allItems = get_all_kegiatan();

// ===== Pencarian =====
$filtered = $allItems;
if ($searchQuery !== '') {
    $needle = strtolower($searchQuery);
    $filtered = array_values(array_filter($filtered, function ($r) use ($needle) {
        $tipeLabel = $r['jenis'] === 'eksternal' ? 'link eksternal' : 'artikel';
        $haystack = strtolower(implode(' ', [
            $r['judul'],
            $tipeLabel,
            $r['jenis'],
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

$items = array_slice($filtered, ($page - 1) * $perPage, $perPage);

/** Bangun query string, menimpa parameter tertentu dan mempertahankan sisanya */
function kg_url(array $overrides = []) {
    global $searchQuery, $perPage, $page;
    $params = [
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
    <h1 class="ad-h1" style="margin:0;">Kelola Kegiatan &amp; Dokumentasi</h1>
  </div>

  <?php if ($flash): ?>
    <div class="ad-flash <?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
  <?php endif; ?>

  <div class="ad-toolbar">
    <form class="ad-search-box" method="get">
      <input type="hidden" name="per_page" value="<?php echo $perPage; ?>">
      <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      <input type="text" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>" placeholder="Cari judul atau tipe...">
    </form>

    <div class="ad-toolbar-right">
      <a href="dashboard.php" class="ad-btn">Kembali ke Dashboard</a>
      <a href="kegiatan-form.php" class="ad-btn">Tambah Kegiatan Baru</a>
    </div>
  </div>

  <?php if (empty($items)): ?>
    <div class="ad-empty">
      <?php echo $searchQuery !== '' ? 'Tidak ada kegiatan yang cocok.' : 'Belum ada kegiatan. Klik "Tambah Kegiatan Baru" untuk menambahkan.'; ?>
    </div>
  <?php else: ?>
    <table class="ad-table">
      <thead>
        <tr>
          <th>Urutan</th>
          <th>Gambar</th>
          <th>Judul</th>
          <th>Tipe</th>
          <th>Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item): ?>
          <tr>
            <td><?php echo (int) $item['urutan']; ?></td>
            <td>
              <?php if (!empty($item['gambar_utama'])): ?>
                <img style="width:56px; height:40px; object-fit:cover; border-radius:6px; background:#eee;" src="../assets/img/kegiatan/<?php echo htmlspecialchars($item['gambar_utama']); ?>" alt="">
              <?php else: ?>
                <span style="color:#bbb; font-size:12px;">(tidak ada)</span>
              <?php endif; ?>
            </td>
            <td><?php echo htmlspecialchars($item['judul']); ?></td>
            <td>
              <span class="ad-badge <?php echo $item['jenis'] === 'eksternal' ? 'tidak' : 'ada'; ?>">
                <?php echo $item['jenis'] === 'eksternal' ? 'Link Eksternal' : 'Artikel'; ?>
              </span>
            </td>
            <td class="ad-actions">
              <a class="edit" href="kegiatan-form.php?id=<?php echo (int) $item['id']; ?>">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5z"/></svg>
                Edit
              </a>
              <a class="delete" href="kegiatan-delete.php?id=<?php echo (int) $item['id']; ?>" onclick="return confirm('Yakin mau hapus kegiatan ini? Tindakan ini tidak bisa dibatalkan.');">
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
          <a class="ad-pg-btn <?php echo $page <= 1 ? 'disabled' : ''; ?>" href="<?php echo kg_url(['page' => 1]); ?>" aria-label="Halaman pertama">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="11 17 6 12 11 7"/><polyline points="18 17 13 12 18 7"/></svg>
          </a>
          <a class="ad-pg-btn <?php echo $page <= 1 ? 'disabled' : ''; ?>" href="<?php echo kg_url(['page' => max(1, $page - 1)]); ?>" aria-label="Halaman sebelumnya">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
          </a>
          <a class="ad-pg-btn <?php echo $page >= $totalPages ? 'disabled' : ''; ?>" href="<?php echo kg_url(['page' => min($totalPages, $page + 1)]); ?>" aria-label="Halaman selanjutnya">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 18 15 12 9 6"/></svg>
          </a>
          <a class="ad-pg-btn <?php echo $page >= $totalPages ? 'disabled' : ''; ?>" href="<?php echo kg_url(['page' => $totalPages]); ?>" aria-label="Halaman terakhir">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="13 17 18 12 13 7"/><polyline points="6 17 11 12 6 7"/></svg>
          </a>
        </div>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include '../includes/admin_footer.php'; ?>