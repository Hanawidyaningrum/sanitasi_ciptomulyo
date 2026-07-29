<?php
/**
 * includes/header.php
 * Dipakai di semua halaman. Set $page_title dan $active_menu SEBELUM include file ini.
 *
 * Contoh pemakaian di halaman lain:
 *   <?php
 *   $page_title  = "Statistik";
 *   $active_menu = "statistik";
 *   include 'includes/header.php';
 *   ?>
 */
if (!isset($page_title))  { $page_title = "Peta Tematik Sanitasi"; }
if (!isset($active_menu)) { $active_menu = ""; }

function nav_active($key, $active_menu) {
    return $key === $active_menu ? 'active' : '';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($page_title); ?> — Kelurahan Ciptomulyo</title>
<link rel="icon" type="image/png" href="assets/img/logo-kota-malang.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.markercluster/1.5.3/MarkerCluster.Default.css" />
<link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<div class="navbar">
  <div class="brand">
    <div class="badge"><img src="assets/img/logo-kota-malang.png" alt="Logo Kota Malang" onerror="this.replaceWith(Object.assign(document.createElement('span'),{textContent:'CM'}))"></div>
    <div class="titles">
      <div>Pemerintah Kelurahan Ciptomulyo</div>
      <div>Kec. Sukun — Kota Malang</div>
    </div>
  </div>
  <div class="menu" id="navMenu">
    <a href="index.php" class="<?php echo nav_active('beranda', $active_menu); ?>"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M12 3l9 7v11a1 1 0 0 1-1 1h-5v-8H9v8H4a1 1 0 0 1-1-1V10z"/></svg></span>Beranda</a>
    <a href="peta-tematik.php" class="<?php echo nav_active('peta', $active_menu); ?>"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M1 6l7-4 8 4 7-4v16l-7 4-8-4-7 4z"/></svg></span>Peta Tematik</a>
    <a href="statistik.php" class="<?php echo nav_active('statistik', $active_menu); ?>"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="currentColor"><rect x="4" y="12" width="4" height="9" rx="1"/><rect x="10" y="6" width="4" height="15" rx="1"/><rect x="16" y="2" width="4" height="19" rx="1"/></svg></span>Statistik</a>
    <a href="laporan.php" class="<?php echo nav_active('laporan', $active_menu); ?>"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M6 2h8l6 6v14a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V3a1 1 0 0 1 1-1z"/></svg></span>Laporan</a>
    <a href="kegiatan.php" class="<?php echo nav_active('kegiatan', $active_menu); ?>"><span class="nav-icon"><svg viewBox="0 0 24 24" fill="currentColor"><path d="M4 4h16a1 1 0 0 1 1 1v14a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V5a1 1 0 0 1 1-1zm0 4v2h16V8zm2 5v2h5v-2zm0 4v2h9v-2z"/></svg></span>Kegiatan</a>
  </div>
  <button class="hamburger" id="navToggle" aria-label="Buka menu" aria-expanded="false" aria-controls="navMenu">
    <span></span><span></span><span></span>
  </button>
</div>
<script>
(function () {
  var btn = document.getElementById('navToggle');
  var menu = document.getElementById('navMenu');
  if (!btn || !menu) return;
  btn.addEventListener('click', function () {
    var isOpen = menu.classList.toggle('open');
    btn.classList.toggle('open', isOpen);
    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });
  // Tutup menu otomatis saat salah satu link diklik (biar tidak nyangkut terbuka)
  menu.querySelectorAll('a').forEach(function (a) {
    a.addEventListener('click', function () {
      menu.classList.remove('open');
      btn.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
    });
  });
})();
</script>