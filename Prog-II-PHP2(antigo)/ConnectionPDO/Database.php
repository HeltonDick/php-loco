<?php

class Database {
    private static ?PDO $connection = null;

    public static function getConnection(): PDO {
        if (!self::$connection instanceof PDO) {
            try {
                self::$connection = new PDO(
                    "mysql:host=127.0.0.1;dbname=volunteer;charset=utf8mb4",
                    "root",
                    "",
                    [
                        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        PDO::ATTR_EMULATE_PREPARES => false
                    ]
                );
            } catch (PDOException $e) {
                die("Erro ao conectar ao banco de dados: " . $e->getMessage());
            }
        }

        return self::$connection;
    }
}
