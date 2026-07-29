<?php
$page_title  = "Beranda";
$active_menu = "beranda";
include 'includes/header.php';
?>


<div class="hero">
  <div class="hero-slides">
    <img src="assets/img/tugu-malang.webp" alt="Tugu Malang" class="hero-slide active">
    <img src="assets/img/balai-kota-malang.jpg" alt="Balai Kota Malang" class="hero-slide">
  </div>
  <div class="hero-overlay" id="heroOverlay">
    <span class="hero-eyebrow">Portal Data Warga</span>
    <h1>Selamat Datang di Kelurahan Ciptomulyo</h1>
    <p>
      Website ini menyajikan data dan peta tematik kondisi sanitasi yang mencakup kondisi genangan air, saluran drainase,
      pengelolaan limbah tinja, jamban komunal, dan lokasi TPS/TPA per RW.
    </p>
  </div>
  <div class="hero-dots" id="heroDots"></div>
</div>
<script>
(function () {
  var slides = document.querySelectorAll('.hero-slide');
  var dotsWrap = document.getElementById('heroDots');
  if (!slides.length || !dotsWrap) return;
  var current = 0;
  slides.forEach(function (_, i) {
    var dot = document.createElement('button');
    dot.className = 'hero-dot' + (i === 0 ? ' active' : '');
    dot.setAttribute('aria-label', 'Gambar ' + (i + 1));
    dot.addEventListener('click', function () { goTo(i); });
    dotsWrap.appendChild(dot);
  });
  var dots = dotsWrap.querySelectorAll('.hero-dot');
  function goTo(index) {
    slides[current].classList.remove('active');
    dots[current].classList.remove('active');
    current = index;
    slides[current].classList.add('active');
    dots[current].classList.add('active');
  }
  if (slides.length > 1) {
    setInterval(function () { goTo((current + 1) % slides.length); }, 5000);
  }
})();
(function () {
  var hero = document.getElementById('heroOverlay');
  if (!hero || !('IntersectionObserver' in window)) {
    if (hero) hero.classList.add('in-view');
    return;
  }
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        hero.classList.add('in-view');
      } else {
        hero.classList.remove('in-view');
      }
    });
  }, { threshold: 0.2 });
  observer.observe(hero);
})();
</script>

<div class="services-section" id="servicesSection">
  <h2>Jelajahi Layanan Kami</h2>
  <p class="subtitle">Akses cepat ke semua fitur utama Kelurahan Ciptomulyo.</p>
  <div class="services-grid">
    <a href="peta-tematik.php" class="service-card map">
      <div class="service-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="1 6 1 22 8 18 16 22 23 18 23 2 16 6 8 2 1 6"/><line x1="8" y1="2" x2="8" y2="18"/><line x1="16" y1="6" x2="16" y2="22"/></svg>
      </div>
      <div class="service-title">Peta Tematik</div>
      <p class="service-desc">Visualisasi sebaran kondisi sanitasi secara detail per RW.</p>
      <span class="service-btn">Lihat Peta</span>
    </a>
    <a href="statistik.php" class="service-card stat">
      <div class="service-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
      </div>
      <div class="service-title">Statistik</div>
      <p class="service-desc">Visualisasi data sanitasi berdasarkan indikator dan wilayah.</p>
      <span class="service-btn">Lihat Statistik</span>
    </a>
    <a href="laporan.php" class="service-card report">
      <div class="service-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="8" y1="13" x2="16" y2="13"/><line x1="8" y1="17" x2="16" y2="17"/></svg>
      </div>
      <div class="service-title">Laporan</div>
      <p class="service-desc">Lihat dan unduh laporan kondisi sanitasi kelurahan.</p>
      <span class="service-btn">Lihat Laporan</span>
    </a>
    <a href="kegiatan.php" class="service-card kegiatan">
      <div class="service-icon">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><circle cx="8" cy="10" r="2"/><path d="M2 17l5-5 4 4 3-3 6 6"/></svg>
      </div>
      <div class="service-title">Kegiatan</div>
      <p class="service-desc">Dokumentasi sosialisasi dan monitoring hasil pendataan.</p>
      <span class="service-btn">Lihat Kegiatan</span>
    </a>
  </div>
</div>
<script>
(function () {
  var section = document.getElementById('servicesSection');
  if (!section || !('IntersectionObserver' in window)) {
    if (section) section.classList.add('in-view');
    return;
  }
  var observer = new IntersectionObserver(function (entries) {
    entries.forEach(function (entry) {
      if (entry.isIntersecting) {
        section.classList.add('in-view');
      } else {
        section.classList.remove('in-view');
      }
    });
  }, { threshold: 0.2 });
  observer.observe(section);
})();
</script>
<?php include 'includes/footer.php'; ?>