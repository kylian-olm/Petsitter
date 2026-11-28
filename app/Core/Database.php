<?php
namespace App\Core;
use PDO;
class Database {
    private static ?PDO $pdo = null;
    public static function get(): PDO {
        if (self::$pdo === null) {
            $c = require __DIR__ . '/../../config/database.php';
            self::$pdo = new PDO('mysql:host='.$c['host'].';dbname='.$c['dbname'].';charset=utf8mb4', $c['user'], $c['password'], [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        }
        return self::$pdo;
    }
}
