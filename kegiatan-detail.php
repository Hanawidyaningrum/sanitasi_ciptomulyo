<?php
require_once 'db/config.php';
require_once 'db/queries.php';

$id   = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$data = $id ? get_kegiatan_by_id($id) : null;

$page_title  = $data ? $data['judul'] : 'Kegiatan Tidak Ditemukan';
$active_menu = 'kegiatan';
include 'includes/header.php';

function kegiatan_tag_class($warna) {
    if ($warna === 'emas') return 'gold';
    if ($warna === 'biru') return 'sky';
    return '';
}
?>

<?php if (!$data): ?>

  <div class="kegiatan-detail">
    <div class="kegiatan-detail-inner">
      <h1>Kegiatan tidak ditemukan</h1>
      <p style="color:var(--muted); font-size:15px; line-height:1.8;">Maaf, halaman kegiatan yang kamu cari tidak tersedia. Silakan kembali ke halaman Kegiatan.</p>
    </div>
  </div>

  <div class="kegiatan-back-card">
    <a href="kegiatan.php" class="kegiatan-btn">&larr; Kembali ke Kegiatan</a>
  </div>

<?php else: ?>

  <article class="kegiatan-detail">
    <div class="kegiatan-detail-header">
      <span class="kegiatan-tag <?php echo kegiatan_tag_class($data['tag_warna']); ?>"><?php echo htmlspecialchars($data['tag']); ?></span>
      <h1><?php echo htmlspecialchars($data['judul']); ?></h1>
    </div>

    <?php if (!empty($data['gambar_utama'])): ?>
      <div class="kegiatan-detail-cover">
        <img src="assets/img/kegiatan/<?php echo htmlspecialchars($data['gambar_utama']); ?>" alt="<?php echo htmlspecialchars($data['judul']); ?>">
      </div>
    <?php endif; ?>

    <div class="kegiatan-detail-inner">
      <div class="kegiatan-detail-body">
        <?php
        $paragraphs = preg_split('/\r\n\r\n|\n\n/', trim($data['deskripsi']));
        foreach ($paragraphs as $par):
        ?>
          <p><?php echo nl2br(htmlspecialchars(trim($par))); ?></p>
        <?php endforeach; ?>
      </div>

      <?php if (!empty($data['galeri'])): ?>
        <div class="kegiatan-detail-gallery">
          <?php foreach (explode(',', $data['galeri']) as $img): $img = trim($img); if ($img === '') continue; ?>
            <img src="assets/img/kegiatan/<?php echo htmlspecialchars($img); ?>" alt="Dokumentasi kegiatan">
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </div>
  </article>

  <div class="kegiatan-back-card">
    <a href="kegiatan.php" class="kegiatan-btn">&larr; Kembali ke Kegiatan</a>
  </div>

<?php endif; ?>

<?php include 'includes/footer.php'; ?>