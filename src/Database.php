<?php

class Database {
    private static ?PDO $instance = null;

    public static function connect(): PDO {
        if (self::$instance === null) {
            $host = getenv('DDEV_HOSTNAME') ? 'db' : 'localhost';
            $dsn  = "mysql:host=$host;dbname=db;charset=utf8mb4";
            self::$instance = new PDO($dsn, 'db', 'db', [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]);
        }
        return self::$instance;
    }
}
