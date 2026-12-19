<?php
/**
 * config/database.php
 * Koneksi PDO & konfigurasi dasar - Sistem Informasi Rental PS
 *
 * Default Laragon: host localhost, user root, password kosong.
 * Pemakaian di model/controller:
 *
 *   require_once __DIR__ . '/../config/database.php';
 *   $db = Database::getConnection();
 */

// Zona waktu PHP (Makassar = WITA, UTC+8)
date_default_timezone_set('Asia/Makassar');

class Database
{
    // ---- Konfigurasi (sesuaikan jika berbeda) ----
    private const HOST    = 'localhost';
    private const PORT    = '3306';
    private const DB_NAME = 'db_rental_ps';
    private const USER    = 'root';
    private const PASS    = '';
    private const CHARSET = 'utf8mb4';

    // true  = tampilkan detail error (saat pengembangan)
    // false = sembunyikan detail error (saat dipakai sungguhan)
    private const DEBUG = true;

    // Satu koneksi dipakai bersama (singleton)
    private static ?PDO $instance = null;

    // Cegah pembuatan objek langsung
    private function __construct() {}
    private function __clone() {}

    public static function getConnection(): PDO
    {
        if (self::$instance !== null) {
            return self::$instance;
        }

        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            self::HOST,
            self::PORT,
            self::DB_NAME,
            self::CHARSET
        );

        $options = [
            // Lempar exception saat error SQL
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            // Hasil query berupa array asosiatif
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            // Gunakan prepared statement asli (lebih aman dari SQL injection)
            PDO::ATTR_EMULATE_PREPARES   => false,
            // Samakan zona waktu MySQL dengan WITA agar DATETIME konsisten
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET time_zone = '+08:00'",
        ];

        try {
            self::$instance = new PDO($dsn, self::USER, self::PASS, $options);
        } catch (PDOException $e) {
            // Catat error asli di log server, jangan tampilkan kredensial ke pengguna
            error_log('[Database] Koneksi gagal: ' . $e->getMessage());

            $pesan = self::DEBUG
                ? 'Koneksi database gagal: ' . $e->getMessage()
                : 'Koneksi database gagal. Silakan hubungi administrator.';

            throw new RuntimeException($pesan, (int) $e->getCode(), $e);
        }

        return self::$instance;
    }
}