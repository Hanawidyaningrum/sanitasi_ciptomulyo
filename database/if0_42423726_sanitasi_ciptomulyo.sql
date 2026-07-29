-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql310.infinityfree.com
-- Generation Time: Jul 21, 2026 at 12:32 AM
-- Server version: 11.4.12-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_42423726_sanitasi_ciptomulyo`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `drainase_rusak_titik`
--

CREATE TABLE `drainase_rusak_titik` (
  `id` int(11) NOT NULL,
  `survei_rt_id` int(11) NOT NULL,
  `urutan_titik` tinyint(3) UNSIGNED NOT NULL,
  `lat` decimal(10,7) NOT NULL,
  `lon` decimal(10,7) NOT NULL,
  `dokumentasi_url` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drainase_rusak_titik`
--

INSERT INTO `drainase_rusak_titik` (`id`, `survei_rt_id`, `urutan_titik`, `lat`, `lon`, `dokumentasi_url`) VALUES
(1, 14, 1, '-7.9982730', '112.6318230', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713012680/attachments/attxmhgqh7c8gUKrUdopAces/'),
(2, 14, 2, '-7.9982820', '112.6316430', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713012680/attachments/attRM3Gsm32T7douZUyX5wvM/'),
(3, 14, 3, '-7.9982460', '112.6315230', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713012680/attachments/attsBqRhazzQMYf92kJSg2PV/'),
(4, 14, 4, '-7.9982260', '112.6314850', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713012680/attachments/attKu3XNZkXNmBWgMyDL2Wuf/'),
(5, 14, 5, '-7.9984300', '112.6318260', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713012680/attachments/atthgxZcTwZukDjMTqhm3ua4/'),
(6, 28, 1, '-8.0061920', '112.6271730', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713792185/attachments/atto3YHm82KtvcvQqNMmFvfk/'),
(7, 28, 2, '-8.0059610', '112.6271800', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713792185/attachments/attGjzj9cZ6PqCME4EobSbHf/'),
(8, 28, 3, '-8.0060130', '112.6273050', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713792185/attachments/attUnHxhwHQsJ4r7X2CDJHe7/'),
(9, 28, 4, '-8.0057770', '112.6271380', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/713792185/attachments/attyrWzPg7XPfNzq35g67VFp/'),
(10, 32, 1, '-7.9985150', '112.6285680', NULL),
(11, 32, 2, '-8.0016970', '112.6210350', NULL),
(12, 32, 3, '-8.0046120', '112.6204450', NULL),
(13, 32, 4, '-8.0015920', '112.6210950', NULL),
(14, 32, 5, '-7.9985340', '112.6286460', NULL),
(15, 38, 1, '-7.9934330', '112.6314930', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/716672083/attachments/attXSSCVTadYuftwa3b6p2fF/'),
(16, 38, 2, '-7.9933350', '112.6315120', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/716672083/attachments/att4bio3v4NebfsBmgRQuPw9/'),
(17, 38, 3, '-7.9932030', '112.6316060', 'https://kf.kobotoolbox.org/api/v2/assets/aNt33bsy6PiwNfYSBWSxm6/data/716672083/attachments/attVy8awguHnUYaYMCqfNY87/'),
(18, 54, 1, '-7.9980540', '112.6289580', NULL),
(19, 54, 2, '-7.9982590', '112.6290660', NULL),
(20, 54, 3, '-7.9978220', '112.6284200', NULL),
(21, 54, 4, '-7.9978330', '112.6284160', NULL),
(22, 54, 5, '-7.9978180', '112.6284120', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `survei_rt`
--

CREATE TABLE `survei_rt` (
  `id` int(11) NOT NULL,
  `rw` tinyint(3) UNSIGNED NOT NULL,
  `rt` tinyint(3) UNSIGNED NOT NULL,
  `nama_pemberi_informasi` varchar(150) DEFAULT NULL,
  `jabatan_pemberi_informasi` varchar(100) DEFAULT NULL,
  `tps_tpa_ada` enum('Ada','Tidak Ada') NOT NULL DEFAULT 'Tidak Ada',
  `lokasi_tps_lat` decimal(10,7) DEFAULT NULL,
  `lokasi_tps_lon` decimal(10,7) DEFAULT NULL,
  `jamban_komunal_ada` enum('Ada','Tidak Ada') NOT NULL DEFAULT 'Tidak Ada',
  `pembersihan_jamban` varchar(150) DEFAULT NULL,
  `pengelolaan_limbah_tinja` enum('Disalurkan ke septic tank','Sebagian ke septic tank, sebagian ke lingkungan','Banyak yang langsung ke lingkungan/sungai','Tidak diketahui') DEFAULT NULL,
  `genangan_ada` enum('Ada','Tidak Ada') NOT NULL DEFAULT 'Tidak Ada',
  `tinggi_genangan` varchar(50) DEFAULT NULL,
  `waktu_surut_keterangan` varchar(120) DEFAULT NULL,
  `drainase_ada` enum('Ada','Tidak Ada') DEFAULT NULL,
  `drainase_rusak_berat` enum('Ada','Tidak Ada') DEFAULT NULL,
  `drainase_lapor` enum('Ya','Tidak') DEFAULT NULL,
  `laporan_bentuk` varchar(150) DEFAULT NULL,
  `drainase_tersumbat` enum('Ya','Tidak') DEFAULT NULL,
  `penyebab_sumbatan` varchar(255) DEFAULT NULL,
  `penyebab_lainnya` varchar(255) DEFAULT NULL,
  `pembersihan_drainase` varchar(150) DEFAULT NULL,
  `catatan` text DEFAULT NULL,
  `submitted_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `survei_rt`
--

INSERT INTO `survei_rt` (`id`, `rw`, `rt`, `nama_pemberi_informasi`, `jabatan_pemberi_informasi`, `tps_tpa_ada`, `lokasi_tps_lat`, `lokasi_tps_lon`, `jamban_komunal_ada`, `pembersihan_jamban`, `pengelolaan_limbah_tinja`, `genangan_ada`, `tinggi_genangan`, `waktu_surut_keterangan`, `drainase_ada`, `drainase_rusak_berat`, `drainase_lapor`, `laporan_bentuk`, `drainase_tersumbat`, `penyebab_sumbatan`, `penyebab_lainnya`, `pembersihan_drainase`, `catatan`, `submitted_at`, `created_at`, `updated_at`) VALUES
(1, 5, 12, 'Sulaiman', 'Ketua RT 12', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. Sampah dikumpulkan oleh petugas per 3 hari dari rumah-rumah warga 2. Tidak ada drainase namun ada saluran got kecil', '2026-04-01 02:03:48', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(2, 5, 1, 'Rokim', 'Ketua RT 1', 'Tidak Ada', NULL, NULL, 'Ada', 'Berkala (beberapa kali dalam setahun)', 'Disalurkan ke septic tank', 'Ada', '5-10 cm', '2-3', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. Pembuangan limbah tinja komunal berbentuk bio fuel, terdapat 6-7 titik di RT 1, 1 bio fuel nya sekitar untuk 3 rumah dan dibersihkan setiap 3-6 bulan sekali. 2. Terdapat genangan air di permukaan tanah karena tidak ada got atau drainase jadi air hujan yang menggenang langsung mengalir ke sungai, jika sunga penuh maka air menggengan di sepanjang jalan di depan rumah warga.', '2026-04-01 02:42:39', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(3, 5, 10, 'Alek', 'Ketua RT 10', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak pernah dilakukan', 'Disalurkan ke septic tank', 'Ada', '5-10 cm', '5-10', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. 1 Jamban komunal untuk 35 rumah. 2. Sampah rumah tangga diangkut petugas sampah 2 hari sekali.', '2026-04-01 03:40:49', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(4, 5, 8, 'Sugeng Sunyoto', 'Ketua RT 8', 'Tidak Ada', NULL, NULL, 'Ada', 'Berkala (beberapa kali dalam setahun)', 'Disalurkan ke septic tank', 'Ada', '5-10 cm', '5-10 menit', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. Sampah per rumah diangkut petugas per 2 hari sekali. 2. Pengajuan subsidi obat bio fuel sudah sering diajukan ke kelurahan namun belum ada tindakan', '2026-04-01 03:43:14', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(5, 1, 7, 'Agus Sulistyanto', 'Ketua RT 7', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'dibersihkan 3 sampai 4 kali untuk drainase', '2026-04-01 03:52:36', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(6, 5, 11, 'Asmunadi', 'Ketua RT 11', 'Tidak Ada', NULL, NULL, 'Ada', 'Berkala (beberapa kali dalam setahun)', 'Disalurkan ke septic tank', 'Ada', '>10 cm', '5- 10 menit', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. Pengolahan limbah tinja ada 1 jamban komunal di RT 11. 2. Sampah rumah tangga diangkut per 2 hari sekali oleh petugas sampah. 3. Genangan air sekitar 5-10 cm surut ketika hujan reda.', '2026-04-01 04:07:00', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(7, 1, 8, 'Sadili', 'Ketua RT 8', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '>10 cm', '2 hari', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', '3 bulan sekali sama warga rutin 2 kali sama DLH', '2026-04-01 04:09:56', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(8, 1, 1, 'Bangun Asmoro', 'Ketua RT 1', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'Tidak ada kegiatan pembersihan bersama karena selama ini belum ada masalah', '2026-04-01 04:33:49', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(9, 1, 2, 'Anggit Priambodo', 'Ketua RT 2', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '5-10 cm', '10-15 menit setelah tergenang', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', '1 tahun sekali menjelang agustusan', '2026-04-01 06:14:17', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(10, 3, 12, 'Ahmad Fadholla', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '>10 cm', '5', 'Ada', 'Tidak Ada', NULL, NULL, 'Ya', 'Sampah rumah tangga', NULL, 'Rutin (>1 kali setiap bulan)', 'Saluran Drainase dibersihkan berkala dan terdapat kerja bakti oleh masyarakat sekitar', '2026-04-01 06:39:08', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(11, 3, 11, 'Ernawati', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Untuk pembuang sampah dikumpulkan dalam tong sampah dan terdapat petugas yang membersihkan secara berkala, lalu di salurkan ke pembuangan akhir pada rw 4, drainase terdapat paralon pipa kecil untuk penyaluran air', '2026-04-01 06:50:46', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(12, 3, 9, 'Mustama', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Tidak diketahui', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'Untuk tempat pembuangan sampah di ambil oleh petugas, dan sapiteng di salurkan melalui pipa lanjung menuju mergosono dan tidak diketahui tempat pembuangan akhirnya seperti apa, untuk drainase tergolong baru dan belum pernah di bersihkan dikarenakan masi baru', '2026-04-01 07:04:50', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(13, 3, 10, 'Haryanto', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '5-10 cm', '5 mnt setelah hujan', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Genangan di bawah mata kaki dan dapat di bersihkan apabila di sapu, sapiteng kurang lebih sama dengan rt 9 pembuangan di salurkan ke mergosono menggunakan pipa', '2026-04-01 07:19:50', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(14, 3, 2, 'Mujiraharjo', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Ada', 'Berkala (beberapa kali dalam setahun)', 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '>10 cm', '30 - 60', 'Ada', 'Ada', NULL, 'Secara lisan/ proposal ke kelurahan', 'Ya', 'Lainnya', 'Titik kumpul akhir air dari RT lain dan jalan raya', 'Berkala (beberapa kali dalam setahun)', 'Wilayah rt termasuk dataran yang cukup rendah sehingga air berkumpul di wilayah rt yang menyebabkan banjir setinggi pinggang dan kualitas materialnya yang kurang baik sehingga sering terjadi kerusakan yang menyebabkan cidera pada warga sekitar, untuk sapiteng kurang lebih sama dengan rt yang lainnya yaitu di salurkan ke mergosono namun tidak di ketahui apakah tempat pembuangan akhirnya langsung ke sungai atau ke tempat pembuangan, pihak masyarakat setempat meyakini bahwa titik akhir pembuangan langsung ke sungai', '2026-04-01 08:03:27', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(15, 1, 6, 'Suhari Slamet', 'Ketua RT 6', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Ada', '>10 cm', '10 menit setelah hujan reda', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'setiap 3 bulan', '2026-04-01 08:16:06', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(16, 3, 7, 'Rochiem', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Ada', '>10 cm', '5 - 10', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'Terdapat instansi untuk penyaluran tinja dan di salurkan menggunakan pipa dan akhir pembuangan berada di mergosono', '2026-04-01 08:33:26', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(17, 1, 11, 'Joko Istanto', 'Ketua RT 11', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'kerja bakti kampung', '2026-04-01 08:47:53', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(18, 1, 15, 'Mulyono', 'Ketua RT 15', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '>10 cm', '30 menit', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'pengelolaan limbah tinja menggunakan IPAL dan IPAL pernah trouble di bagian posisi pemasangan pipa pembuangan, tapi sudah pernah diperbaiki dan tidak trouble lagi', '2026-04-01 09:45:52', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(19, 3, 6, 'Shalan', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', 'Untuk pembuangan tinja melalui pipa dan pembuangan akhir terdapat di mergosono', '2026-04-01 10:51:57', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(20, 1, 3, 'Cahya Abadi Setiawan', 'Ketua RT 3', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '5-10 cm', '5 menit', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'Tidaka ada kegiatan pembersihan drainase karena drainase sangat jarang bermasalah', '2026-04-01 11:31:45', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(21, 3, 8, 'Pendik', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Ada', '>10 cm', '30', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'Dikarenakan semua rt pada rw 3 pembuangannya melalui IPAL mengharapkan adanya petugas yang dapat membersihkan secara berkala', '2026-04-01 11:35:46', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(22, 5, 3, 'Kusmad', 'Ketua RT 3', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '>10 cm', '10', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. Pengelolahan limbah tinja sebagian rumah memakai septic tank pribadi, sebagian pembuangan ke got besar. 2. Genangan air sekitar 1 meter ketika curah hujan tinggi dan surut ketika hujan reda sekitar 10-15 menit. 3. Pembuangan sampah diangkut petugas dari per rumah setiap 2 hari sekali', '2026-04-01 11:50:57', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(23, 1, 13, 'Diantoko', 'Ketua RT 13', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'pengelolaan limbah tinja langsung pakai IPAL dan IPAL sering tersumbat. banjir diakibatkan oleh luberan sungai', '2026-04-01 12:19:47', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(24, 5, 4, 'Maliki', 'Ketua RT 4', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '>10 cm', '10-15', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. Genangan air saat curah hujan tinggi sekitar > 10 cm, surut setelah hujan reda. 2. Di RT 4 tidak ada jamban komunal, jadi pembuangan limbah tinjah langsung ke sungai irigasi di dekat pabrik kulit. 3. Drainase tidak ada karena RT 4 merupakan tanah PJKA. 4. Sampah diambil oleh petugas setiap hari maksimal 3 hari sekali, warga RT 4 melakukan iuran sampah 10 ribu per bulan.', '2026-04-01 12:37:57', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(25, 1, 14, 'Mulyanto', 'Ketua RT 14', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'pembuangan tinja menggunakan IPAL,  kegiatan pembersihan saluran drainase ikut kelurahan', '2026-04-01 12:40:36', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(26, 5, 7, 'Anang', 'Ketua RT 7', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '5-10 cm', '5', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', '1. Untuk pengolahan limbah tinja sekitar 20 rumah berbagi titik biofuel dengan warga RT 6, sebagian sisanya pembuangan limbah tinja langsung dialirkan ke sungai atau saluran got besar. 2. Ada drainase di RT 7 dan  dibersihkan oleh warga secara berkala dengan inisiatif warga sendiri. 3. Sampah diambil oleh petugas per 2 maksimal 3 hari lalu dikumpulkan untuk menuju ke TPS di Bentul.', '2026-04-01 13:24:07', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(27, 5, 2, 'Muslihan', 'Ketua RT 2', 'Tidak Ada', NULL, NULL, 'Ada', 'Berkala (beberapa kali dalam setahun)', 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '>10 cm', '20', 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1. Di RT 2 ada 27 rumah, ada 9 titik biofuel. Sebagian besar pengolahan limbah tinja nya dengan biofuel, sisanya dialirkan langsung ke sungai kecil atau got. 2. Tidak ada saluran drainase. 3. Sampah per rumah dikumpulkan oleh petugas sampah per 2 hari, dengan iuran 10 ribu per bulan. 4. Genangan air terjadi saat curah hujan tinggi, dan menggenang selama hujan turun lalu surut kurang dari 30 menit', '2026-04-01 13:53:49', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(28, 1, 16, 'Nanang Pramoto', 'Ketua RT 16', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Ada', '5-10 cm', '10 menit', 'Ada', 'Ada', NULL, 'Proposal ke DPUPRPKP', 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', '1 tahun 3 kali pembersihan drainase', '2026-04-02 02:38:32', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(29, 1, 10, 'Suharnanto', 'Ketua RT 10', 'Tidak Ada', NULL, NULL, 'Ada', 'Berkala (beberapa kali dalam setahun)', 'Sebagian ke septic tank, sebagian ke lingkungan', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', 'ada drainase yang diameter nya kecil tapi tidak rusak berat', '2026-04-02 02:51:51', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(30, 1, 9, 'Indra Sulistiono', 'Ketua RT 9', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '>10 cm', '10-15 menit setelah hujan reda', 'Ada', 'Tidak Ada', NULL, NULL, 'Ya', 'Penumpukkan tanah atau lumpur di saluran', NULL, 'Tidak pernah dilakukan', 'genangannya dari sungai yang meluap. sungai tidak ada bak control dan tidak pernah dibersihkan. saluran pembuangan langsung ke sungai tersumbat karena penumpukan tanah.', '2026-04-02 10:33:35', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(31, 1, 12, 'Fatkhur Rohman', 'Ketua RT 12', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'Tidak ada pembersihan karena tidak ada masalah', '2026-04-02 12:21:28', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(32, 2, 4, 'Bu Widya', 'Istri Rt 4', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'di sepanjang rt 4 di depan rumah memiliki 2 drynase, dan seluruh warga memakai suptitank', '2026-04-03 02:19:39', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(33, 2, 8, 'Bobby Erwin', 'Ketua RT 8', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'di rt 8 tidak ada jamban komunal, di rumah setiap warga memiliki jamban sendiri dan memiliki septitank', '2026-04-03 02:47:33', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(34, 5, 5, 'Mochamad Shokeh', 'Ketua RT 5', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak pernah dilakukan', 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '5-10 cm', '15', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', '1. Pengolaha  limbah tinja, ada  titik biofuel di RT 5 sebagian warga berbagi biofuel dengan warga RT 6, sebagian sisanya langsung dialirkan ke sungai. 2. Untuk pengolahan sampah rumah tangga diambil oleh petugas per 2 hari maksimal 4 hari. 3. Ada saluran drainase di RT 5, namun selama ini tidak pernah rusak berat, dan dibersihkan dengan inisiatif warga sendiri, jadi tidak ada kegiatan kerja bakti rutinan.', '2026-04-03 12:13:42', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(35, 5, 9, 'Iskandar', 'Ketua RT 9', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak pernah dilakukan', 'Sebagian ke septic tank, sebagian ke lingkungan', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', '1. Biofuel di RT 9 ada yang terkendala dan mampet, jadi butuh penyedotan. 2. Untuk drainase ada selokan', '2026-04-03 12:41:57', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(36, 5, 6, 'Agus', 'Ketua RT 6', 'Tidak Ada', NULL, NULL, 'Ada', 'Berkala (beberapa kali dalam setahun)', 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', '1. Beton drainase sering rusak berat karena pemasangan kurang baik dan tanah ambles, tapi untuk alirannya masih efektif. 2. Pengolahan limbah tinja sebagian besar warga langsung dialirkan ke sungai, sedikit yang memakai biofuel karena warga kebanyakan tidak mau, dikarenakan sering mampet. 3. Pengolahan sampah rumah tangga diambil oleh petugas per 2 hari, lalu baru dibawa oleh petugas ke TPS dan TPA', '2026-04-03 13:04:55', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(37, 2, 14, 'Idham Kholid', 'Ketua RT 14', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Ada', '>10 cm', '15 Menit', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', '-', '2026-04-06 06:46:14', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(38, 3, 14, 'Ikhlas riwayati', 'Ketua rt', 'Ada', '-7.9929250', '112.6313340', 'Ada', 'Rutin (≥ 1 kali setiap bulan)', 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Ada', NULL, 'Secara lisan/ proposal ke kelurahan', 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'Kerusakan drainase sampai meresap hingga sumur warga sehingga air sumur tidak dapat di minum', '2026-04-06 07:28:40', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(39, 2, 7, 'Siti Jazilah', 'Ibu RT 07', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Ya', 'Sampah rumah tangga', NULL, 'Berkala (beberapa kali dalam setahun)', '-', '2026-04-07 05:38:38', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(40, 2, 9, 'Ibu Solikah', 'Ibu RT 09', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Sebagian ke septic tank, sebagian ke lingkungan', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', '-', '2026-04-07 05:51:37', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(41, 4, 4, 'pak subagiyomei', 'Ketua RT 4 ', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', 'setiap ada saluran yang tersumbat langsung dibersihkan', '2026-04-07 06:15:31', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(42, 3, 3, 'Agus', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Wilayah rt setempat aman dan untuk pengolahan tinja kurang lebih sama dengan rt lainnya', '2026-04-07 07:15:23', '2026-07-16 09:56:08', '2026-07-16 09:56:08');
INSERT INTO `survei_rt` (`id`, `rw`, `rt`, `nama_pemberi_informasi`, `jabatan_pemberi_informasi`, `tps_tpa_ada`, `lokasi_tps_lat`, `lokasi_tps_lon`, `jamban_komunal_ada`, `pembersihan_jamban`, `pengelolaan_limbah_tinja`, `genangan_ada`, `tinggi_genangan`, `waktu_surut_keterangan`, `drainase_ada`, `drainase_rusak_berat`, `drainase_lapor`, `laporan_bentuk`, `drainase_tersumbat`, `penyebab_sumbatan`, `penyebab_lainnya`, `pembersihan_drainase`, `catatan`, `submitted_at`, `created_at`, `updated_at`) VALUES
(43, 4, 6, 'didit lintang', 'ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Ada', '>10 cm', '1 hari', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', 'jarang terjadinya kerusakan drainase dan tersumbat', '2026-04-07 11:57:47', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(44, 4, 5, 'suryasunarti', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'tidak ada sularan drainase yang rusak dan tersumbat', '2026-04-08 02:20:13', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(45, 4, 1, 'iwan sofyan', 'Ketua RT 1', 'Ada', '-7.9919950', '112.6307900', 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Ada', '>10 cm', '1 menit', 'Ada', 'Tidak Ada', NULL, NULL, 'Ya', 'Penumpukkan tanah atau lumpur di saluran', NULL, 'Tidak pernah dilakukan', 'bangunan drainase sudah rubuh', '2026-04-08 02:42:17', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(46, 4, 3, 'ariesyanto', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', 'tidak ada saluran drainase yang tersumbat', '2026-04-08 02:59:48', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(47, 4, 2, 'rori', 'ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', 'tidak ada saluran drainase yang rusak', '2026-04-08 03:46:17', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(48, 3, 5, 'Suyono', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Tidak diketahui', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'Untuk sampah sama seperti RT lainnya yang diambil petugas di  pagi hari, sedangakan untuk drainase lama sudah tidak berfungsi hanya menggunakan drainase seperti rt lainnya untuk aliran hujan', '2026-04-08 11:54:24', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(49, 3, 4, 'Purwanti', 'Ketua RT', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Genangan air langsung menyerap ke tanah, pembuangan tinja sama dengan rt lainnya yaitu di salurkan menggunakan pipa dan di buang ke mergosono semua rt di buang melalui IPAL', '2026-04-08 12:28:52', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(50, 1, 4, 'Muhsin', 'Ketua RT 4', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', 'Selama tidak ada kendala tidak dilakukan pembersihan', '2026-04-09 03:38:56', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(51, 3, 13, 'Vivi', 'Ketua RT', 'Ada', '-7.9930720', '112.6313500', 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Ya', 'Lainnya', 'Dimensi saluran dan penumpukan tanah dan lumpur di saluran', 'Rutin (>1 kali setiap bulan)', 'Untuk Tempat pembuangan sampah sama dengan RT 14 dan untuk selokan terkadang tersumbat karena tumpukan tanah dan saluran yang sempit namun jika tersumbat terkadang sulit untuk dibersihkan karena beberapa ditutupi untuk menjadi teras rumah', '2026-04-09 12:00:28', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(52, 2, 3, 'Ibu Dina', 'Warga', 'Ada', '-7.9982600', '112.6288180', 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '5-10 cm', 'Setelah Hujan Reda', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', 'Rt 03 tidak mengalami kendala berat, hanya mengalami genangan air atau banjir ringan di area rumah warna namun cepat untuk surut', '2026-04-10 07:49:26', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(53, 3, 1, 'Andy Dwijo Prasetyo', 'Ketua RT', 'Ada', '-7.9930650', '112.6313730', 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Tidak pernah dilakukan', 'Untuk pembuangan sampah karena daerah di pinggir jalan kebanyakan diambil oleh instansi / dibuang sendiri oleh warga ke TPA', '2026-04-10 14:32:43', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(54, 2, 1, 'Siti anika', 'warga', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Ada', '5-10 cm', 'Saat hujan sudah reda', 'Ada', 'Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'secara keseluruhan saluran wilayahnya baik', '2026-04-13 05:22:13', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(55, 2, 2, 'Mariana', 'Warga', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Berkala (beberapa kali dalam setahun)', 'Tidak ada kendala jadi belum ada kegiatan lagi', '2026-04-13 05:33:27', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(56, 2, 6, 'Bu Sulastri', 'warga rt 6', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', 'tidak memiliki tps, dan drainse nya bagus', '2026-04-13 05:46:26', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(57, 2, 5, 'Alfia', 'warga rt 5', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '5-10 cm', 'hujan selesai banjir juga selesai', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', 'buat saluran pembaungan menuju ke kali', '2026-04-13 05:56:40', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(58, 2, 11, 'Dwi Wulan', 'Warga RT 11', 'Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', 'Tidak ada', '2026-04-13 07:31:01', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(59, 2, 10, 'Sriati', 'Warga RT 10', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Ada', '5-10 cm', '1 Jam', 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Rutin (>1 kali setiap bulan)', 'Tidak ada', '2026-04-13 07:36:13', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(60, 2, 12, 'Endah SR', 'Warga RT12', 'Ada', NULL, NULL, 'Tidak Ada', NULL, 'Disalurkan ke septic tank', 'Tidak Ada', NULL, NULL, 'Ada', 'Tidak Ada', NULL, NULL, 'Tidak', NULL, NULL, 'Jarang', 'Tidak ada', '2026-04-13 07:46:33', '2026-07-16 09:56:08', '2026-07-16 09:56:08'),
(61, 2, 13, 'Oktavia', 'Warga', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, 'Banyak yang langsung ke lingkungan/sungai', 'Tidak Ada', NULL, NULL, 'Tidak Ada', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Saluran tidak bermasalah', '2026-04-14 05:36:52', '2026-07-16 09:56:08', '2026-07-16 09:56:08');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `drainase_rusak_titik`
--
ALTER TABLE `drainase_rusak_titik`
  ADD PRIMARY KEY (`id`),
  ADD KEY `survei_rt_id` (`survei_rt_id`);

--
-- Indexes for table `survei_rt`
--
ALTER TABLE `survei_rt`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_rw_rt` (`rw`,`rt`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `drainase_rusak_titik`
--
ALTER TABLE `drainase_rusak_titik`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `survei_rt`
--
ALTER TABLE `survei_rt`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `drainase_rusak_titik`
--
ALTER TABLE `drainase_rusak_titik`
  ADD CONSTRAINT `drainase_rusak_titik_ibfk_1` FOREIGN KEY (`survei_rt_id`) REFERENCES `survei_rt` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
