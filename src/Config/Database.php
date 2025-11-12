<?php
namespace Src\Config;

use PDO;
use PDOException;

class Database {
    private static ?PDO $pdo = null;

    public static function conn(array $cfg = []): PDO {
        // Konfigurasi default
        $defaultCfg = [
            'dsn'  => 'mysql:host=localhost;dbname=nama_database;charset=utf8mb4',
            'user' => 'root',
            'pass' => ''
        ];

        // Gabungkan default dan config tambahan (jika ada)
        $cfg = array_merge($defaultCfg, $cfg);

        // Buat koneksi hanya sekali
        if (!self::$pdo) {
            try {
                self::$pdo = new PDO(
                    $cfg['dsn'],
                    $cfg['user'],
                    $cfg['pass'],
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    ]
                );
            } catch (PDOException $e) {
                die("Database connection error: " . $e->getMessage());
            }
        }

        return self::$pdo;
    }
}
