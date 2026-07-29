<?php
require_once 'auth.php';
require_once '../db/config.php';
require_once '../db/queries.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

$admin_title = 'Dashboard';
include '../includes/admin_header.php';

$totalRT = count(get_all_survei());
$totalKegiatan = count(get_all_kegiatan());
?>
<link rel="stylesheet" href="admin.css">

<div class="ad-container">
  <h1 class="ad-h1">Dashboard Admin</h1>
  <p class="ad-sub">Kelola data sanitasi dan konten website Kelurahan Ciptomulyo.</p>

  <?php if ($flash): ?>
    <div class="ad-flash <?php echo htmlspecialchars($flash['type']); ?>"><?php echo htmlspecialchars($flash['message']); ?></div>
  <?php endif; ?>

  <div class="ad-menu-grid">
    <a href="survei-list.php" class="ad-menu-card">
      <h3>📋 Data Survei RT</h3>
      <p>kelola data sanitasi (TPS/TPA, jamban, drainase, genangan, dll).</p>
    </a>
    <a href="kegiatan-list.php" class="ad-menu-card alt">
      <h3>📰 Kelola Kegiatan &amp; Dokumentasi</h3>
      <p>kelola konten halaman Kegiatan, sosialisasi, dan link monitoring.</p>
    </a>
  </div>
</div>

<?php include '../includes/admin_footer.php'; ?>
