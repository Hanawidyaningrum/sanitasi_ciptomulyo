-- =========================================================
-- Migrasi: Tabel `kegiatan` untuk halaman Kegiatan & Dokumentasi
-- Cara pakai: buka phpMyAdmin -> pilih database -> tab SQL -> tempel isi file ini -> Go
-- =========================================================

CREATE TABLE `kegiatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `judul` varchar(255) NOT NULL,
  `tag` varchar(50) NOT NULL DEFAULT 'Sosialisasi',
  `tag_warna` enum('hijau','emas','biru') NOT NULL DEFAULT 'hijau',
  `jenis` enum('artikel','eksternal') NOT NULL DEFAULT 'artikel',
  `deskripsi` text DEFAULT NULL,
  `gambar_utama` varchar(255) DEFAULT NULL,
  `galeri` text DEFAULT NULL COMMENT 'nama file gambar tambahan, dipisah koma',
  `link_eksternal` varchar(500) DEFAULT NULL COMMENT 'dipakai kalau jenis = eksternal',
  `urutan` int(11) NOT NULL DEFAULT 0 COMMENT 'angka kecil tampil lebih dulu',
  `dibuat_pada` timestamp NULL DEFAULT current_timestamp(),
  `diperbarui_pada` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Seed data: 3 kegiatan yang sudah ada saat ini, supaya tidak hilang saat pindah ke database

INSERT INTO `kegiatan` (`judul`, `tag`, `tag_warna`, `jenis`, `deskripsi`, `gambar_utama`, `galeri`, `link_eksternal`, `urutan`) VALUES
(
  'Sosialisasi Sensus Ekonomi 2026',
  'Sosialisasi',
  'hijau',
  'artikel',
  'SE2026 dilaksanakan di seluruh wilayah Indonesia dan mencakup seluruh jenis usaha, mulai dari usaha mikro, kecil, menengah, hingga besar.\n\nSensus Ekonomi berfungsi untuk memotret peta dan struktur perekonomian secara menyeluruh. Data dasarnya digunakan pemerintah untuk menyusun kebijakan pembangunan dan stimulus yang tepat sasaran, membantu pelaku usaha menganalisis potensi pasar, serta menjadi rujukan bagi akademisi.\n\nMari warga Kelurahan Ciptomulyo, sukseskan Sensus Ekonomi 2026. Dengan data yang akurat, kita wujudkan perencanaan yang tepat dan pembangunan ekonomi yang lebih maju, inklusif, dan berkelanjutan.',
  'se2026-4.jpg',
  'se2026-1.jpg,se2026-2.jpg,se2026-3.jpg',
  NULL,
  1
),
(
  'Sosialisasi Desa Cantik 2026',
  'Sosialisasi',
  'emas',
  'artikel',
  'Program Desa Cantik (Cinta Statistik) bertujuan menumbuhkan kepedulian dan pemahaman warga terhadap pentingnya data statistik yang akurat bagi perencanaan pembangunan wilayah.\n\nKegiatan sosialisasi dilaksanakan pada periode Mei-Agustus 2026 bekerja sama dengan Badan Pusat Statistik (BPS) Kota Malang.',
  'desacantik-poster.jpg',
  NULL,
  NULL,
  2
),
(
  'Monitoring Hasil Pendataan',
  'Monitoring Live',
  'biru',
  'eksternal',
  'Pantau progres dan hasil pendataan statistik wilayah secara langsung melalui dashboard monitoring berikut.',
  NULL,
  NULL,
  'https://datastudio.google.com/reporting/45ab025a-9b0f-49e5-bdb1-f009e46e4113',
  3
);
