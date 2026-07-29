<?php
require_once 'db/config.php';
require_once 'db/queries.php';

$page_title  = "Kegiatan";
$active_menu = "kegiatan";
include 'includes/header.php';

/** Kelas CSS tag berdasarkan warna yang dipilih admin */
function kegiatan_tag_class($warna) {
    if ($warna === 'emas') return 'gold';
    if ($warna === 'biru') return 'sky';
    return '';
}

/** Ambil paragraf pertama saja sebagai ringkasan di halaman listing */
function kegiatan_excerpt($teks, $maxLen = 220) {
    $paragraphs = preg_split('/\r\n\r\n|\n\n/', trim($teks));
    $first = trim($paragraphs[0]);
    if (mb_strlen($first) > $maxLen) {
        $first = mb_substr($first, 0, $maxLen) . '...';
    }
    return htmlspecialchars($first);
}

$items = get_all_kegiatan();
?>

<div class="page-header">
  <h1>Kegiatan &amp; Dokumentasi</h1>
  <p class="subtitle">Dokumentasi sosialisasi dan pemantauan kegiatan statistik di Kelurahan Ciptomulyo.</p>
</div>

<div class="kegiatan-list">

<?php if (empty($items)): ?>

  <p style="text-align:center; color:var(--muted);">Belum ada kegiatan yang ditambahkan.</p>

<?php else: $i = 0; foreach ($items as $item): $i++; ?>

  <?php if ($item['jenis'] === 'eksternal'): ?>

    <!-- Kartu tipe: Eksternal (misal: dashboard monitoring) -->
    <div class="kegiatan-card monitoring">
      <div class="kegiatan-body full">
        <div class="monitoring-icon">
          <svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="14" rx="2"/><path d="M8 21h8M12 17v4"/><path d="M7 13l3-3 2 2 4-5"/></svg>
        </div>
        <span class="kegiatan-tag <?php echo kegiatan_tag_class($item['tag_warna']); ?>">
          <?php if ($item['tag_warna'] === 'biru'): ?><span class="live-dot"></span><?php endif; ?>
          <?php echo htmlspecialchars($item['tag']); ?>
        </span>
        <h2><?php echo htmlspecialchars($item['judul']); ?></h2>
        <p><?php echo nl2br(htmlspecialchars($item['deskripsi'])); ?></p>
        <a class="kegiatan-link button" href="<?php echo htmlspecialchars($item['link_eksternal']); ?>" target="_blank" rel="noopener">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          Buka Dashboard Monitoring
        </a>
      </div>
    </div>

  <?php else: ?>

    <!-- Kartu tipe: Artikel (punya halaman detail sendiri) -->
    <div class="kegiatan-card<?php echo ($i % 2 === 0) ? ' reverse' : ''; ?>">
      <div class="kegiatan-media">
        <img src="assets/img/kegiatan/<?php echo htmlspecialchars($item['gambar_utama']); ?>" alt="<?php echo htmlspecialchars($item['judul']); ?>">
      </div>
      <div class="kegiatan-body">
        <span class="kegiatan-tag <?php echo kegiatan_tag_class($item['tag_warna']); ?>"><?php echo htmlspecialchars($item['tag']); ?></span>
        <h2><?php echo htmlspecialchars($item['judul']); ?></h2>
        <p><?php echo kegiatan_excerpt($item['deskripsi']); ?></p>
        <a class="kegiatan-btn" href="kegiatan-detail.php?id=<?php echo (int)$item['id']; ?>">
          Baca Selengkapnya
        </a>
      </div>
    </div>

  <?php endif; ?>

<?php endforeach; endif; ?>

</div>

<?php include 'includes/footer.php'; ?>