<?php
/**
 * db/config.php
 * Konfigurasi koneksi database. GANTI nilai di bawah sesuai kredensial
 * database kamu di hosting (InfinityFree) atau lokal (XAMPP).
 *
 * Di XAMPP biasanya:
 *   DB_HOST = localhost, DB_USER = root, DB_PASS = '' (kosong)
 *
 * Di InfinityFree, kredensial ini didapat dari menu "MySQL Databases"
 * di control panel mereka (nama database & user biasanya diawali
 * dengan prefix akun kamu, misal if0_12345678_sanitasi_ciptomulyo).
 */

define('DB_HOST', 'localhost');
define('DB_NAME', 'sanitasi_ciptomulyo');
define('DB_USER', 'root');
define('DB_PASS', '');

function get_db() {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO(
                'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
        } catch (PDOException $e) {
            die('Koneksi database gagal. Cek kredensial di db/config.php. Detail: ' . htmlspecialchars($e->getMessage()));
        }
    }
    return $pdo;
}
