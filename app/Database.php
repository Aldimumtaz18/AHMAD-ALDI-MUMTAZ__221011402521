<?php
// app/Database.php
class Database {
  private static $pdo = null;

  public static function get(): PDO {
    if (self::$pdo === null) {
      $host = getenv('DB_HOST') ?: '127.0.0.1';
      $db   = getenv('DB_NAME') ?: 'koperasi_pengadaan';
      $user = getenv('DB_USER') ?: 'root';
      $pass = getenv('DB_PASS') ?: '';
      $dsn = "mysql:host=$host;dbname=$db;charset=utf8mb4";
      $opt = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
      ];
      self::$pdo = new PDO($dsn, $user, $pass, $opt);
    }
    return self::$pdo;
  }
}