CARA PAKAI — Website Sanitasi Kelurahan Ciptomulyo (PHP + MySQL)
===================================================================

STRUKTUR FOLDER
----------------
/
├── index.php                -> Halaman Beranda
├── peta-tematik.php          -> Peta tematik sanitasi (choropleth + marker cluster)
├── statistik.php             -> Tabel & grafik rekap per RW
├── laporan.php                -> Laporan naratif otomatis dari data
├── includes/
│   ├── header.php             -> Navbar, dipakai semua halaman publik
│   └── footer.php             -> Penutup halaman
├── assets/css/style.css       -> Semua styling
├── data/
│   └── rw_boundaries.geojson  -> Batas poligon RW (statis, jarang berubah)
├── db/
│   ├── config.php             -> Kredensial koneksi database (WAJIB diisi sebelum dipakai)
│   └── queries.php            -> Semua fungsi query (rekap, titik TPS/TPA, titik drainase rusak)
├── database/
│   ├── schema.sql              -> Struktur tabel (import lewat phpMyAdmin)
│   ├── seed_survei.sql         -> Data awal 61 RT hasil migrasi dari Excel
│   └── seed_rusak_titik.sql    -> Data awal 22 titik drainase rusak
└── admin/                      -> Panel admin (login + CRUD data sanitasi)
    ├── setup.php               -> Buat akun admin pertama (jalan SEKALI SAJA)
    ├── login.php / logout.php
    ├── dashboard.php           -> Daftar semua data RT (bisa filter per RW)
    ├── edit.php                -> Form tambah/edit data RT + titik drainase rusak
    ├── delete.php
    └── auth.php                -> Helper cek login


KENAPA SEKARANG PAKAI DATABASE (BUKAN FILE JSON LAGI)?
----------------------------------------------------------
Semua angka di peta, statistik, dan laporan sekarang dihitung LANGSUNG dari
database setiap halaman dibuka (lewat fungsi-fungsi di db/queries.php).
Artinya: begitu kamu tambah/edit/hapus data lewat panel admin, SEMUA halaman
publik otomatis ikut update — tidak perlu lagi minta saya olah Excel dan
timpa file JSON manual seperti sebelumnya.


LANGKAH SETUP DI HOSTING (InfinityFree / shared hosting PHP+MySQL)
----------------------------------------------------------------------
1. BUAT DATABASE
   Di control panel hosting (menu "MySQL Databases" di InfinityFree), buat
   database baru. Catat 4 hal ini:
     - Host database (biasanya "sqlXXX.infinityfree.com", BUKAN "localhost")
     - Nama database (biasanya diawali prefix akun, mis. if0_12345678_sanitasi)
     - Username database
     - Password database

2. IMPORT SKEMA & DATA AWAL
   Buka phpMyAdmin dari control panel hosting, pilih database yang baru dibuat,
   masuk tab "Import", lalu import file-file di folder /database/ SATU PER SATU
   dengan urutan ini (urutan penting karena ada relasi antar tabel):
     a. schema.sql
     b. seed_survei.sql
     c. seed_rusak_titik.sql

3. ISI KREDENSIAL DATABASE
   Buka file db/config.php, ganti 4 baris ini sesuai catatan langkah 1:
     define('DB_HOST', 'localhost');        // ganti ke host dari hosting
     define('DB_NAME', 'sanitasi_ciptomulyo'); // ganti ke nama database asli
     define('DB_USER', 'root');             // ganti ke username database asli
     define('DB_PASS', '');                 // ganti ke password database asli

4. UPLOAD SEMUA FILE
   Upload SEMUA isi folder ini (bukan foldernya, tapi ISINYA) ke public_html/
   di hosting, jadi index.php langsung ada di public_html/index.php.

5. BUAT AKUN ADMIN PERTAMA
   Buka https://domainkamu.com/admin/setup.php di browser SEKALI SAJA,
   isi username & password admin. Setelah akun pertama dibuat, halaman ini
   otomatis terkunci (tidak bisa dipakai buat bikin akun kedua lewat sini —
   itu untuk keamanan, supaya orang lain nggak bisa iseng bikin akun admin).

6. SELESAI
   - Website publik: https://domainkamu.com/
   - Panel admin: https://domainkamu.com/admin/login.php


SETUP DI LOKAL (XAMPP)
-------------------------
1. Taruh semua file ini di C:\xampp\htdocs\nama-folder\
2. Start Apache & MySQL di XAMPP Control Panel
3. Buka http://localhost/phpmyadmin, buat database baru namanya terserah
   (samakan dengan DB_NAME di db/config.php, default: sanitasi_ciptomulyo)
4. Import database/schema.sql, lalu seed_survei.sql, lalu seed_rusak_titik.sql
5. db/config.php default (DB_HOST=localhost, DB_USER=root, DB_PASS='') biasanya
   sudah cocok untuk XAMPP tanpa perlu diubah
6. Buka http://localhost/nama-folder/admin/setup.php untuk buat akun admin
7. Buka http://localhost/nama-folder/ untuk lihat website publik


CARA UPDATE / TAMBAH DATA SANITASI
--------------------------------------
TIDAK PERLU lagi kirim Excel ke saya atau timpa file manual. Caranya:
1. Login ke /admin/login.php
2. Klik "+ Tambah Data RT" untuk data baru, atau "Edit" di baris yang mau diubah
3. Isi form (RW, RT, kondisi TPS/TPA, jamban, limbah tinja, genangan, drainase,
   sampai 5 titik GPS drainase rusak kalau ada)
4. Simpan -> otomatis muncul di peta, statistik, dan laporan


KEAMANAN
----------
- Password admin di-hash (bcrypt via password_hash PHP), TIDAK disimpan plain text.
- Folder /admin/ sebaiknya juga dilindungi lewat .htaccess + password hosting
  (fitur "Password Protect Directories" di cPanel/InfinityFree) sebagai lapisan
  keamanan tambahan, meski sudah ada login sendiri.
- Ganti password default kamu secara berkala, apalagi kalau dipakai bareng-bareng
  dengan pengurus kelurahan lain.


CATATAN DATA
--------------
- 3 titik drainase rusak berat dari data awal (RW 002/RT 004) punya koordinat GPS
  di luar batas kelurahan (kemungkinan galat GPS saat survei). Datanya tetap
  disimpan apa adanya di database (tidak dihapus), tapi otomatis disaring dan
  TIDAK ditampilkan di peta. Bisa dikoreksi kapan saja lewat panel admin
  (edit.php) begitu koordinat yang benar sudah dikonfirmasi ulang ke surveyor.
- Field waktu_surut_keterangan sengaja disimpan sebagai teks bebas (bukan angka),
  karena data mentahnya berupa rentang/keterangan (mis. "5-10 menit", "2 hari"),
  bukan angka bersih.
