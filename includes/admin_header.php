<?php
/**
 * admin/includes/admin_header.php
 * Set $admin_title sebelum include file ini.
 */
if (!isset($admin_title)) { $admin_title = 'Panel Admin'; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?php echo htmlspecialchars($admin_title); ?> — Panel Admin</title>
<link rel="icon" type="image/png" href="../assets/img/logo-kota-malang.png">
<link rel="stylesheet" href="admin.css">
</head>
<body>
<div class="admin-nav">
  <div class="brand">🛠️ Panel Admin — Data Sanitasi Ciptomulyo</div>
  <div class="spacer"></div>
  <a href="../peta-tematik.php" target="_blank" class="nav-btn">Lihat Website</a>
  <div class="user-menu" id="userMenu">
    <button type="button" class="nav-btn user-btn" id="userMenuBtn" aria-expanded="false" aria-haspopup="true">
      👤 <?php echo htmlspecialchars($_SESSION['admin_username'] ?? ''); ?>
      <svg class="user-caret" width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>
    </button>
    <div class="user-dropdown" id="userDropdown">
      <a href="logout.php">🚪 Logout</a>
    </div>
  </div>
</div>
<script>
(function () {
  var btn = document.getElementById('userMenuBtn');
  var menu = document.getElementById('userMenu');
  if (!btn || !menu) return;
  btn.addEventListener('click', function (e) {
    e.stopPropagation();
    var isOpen = menu.classList.toggle('open');
    btn.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
  });
  document.addEventListener('click', function (e) {
    if (!menu.contains(e.target)) {
      menu.classList.remove('open');
      btn.setAttribute('aria-expanded', 'false');
    }
  });
})();
</script>
<div class="admin-wrap">