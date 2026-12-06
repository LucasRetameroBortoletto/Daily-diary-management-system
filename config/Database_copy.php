<?php 
session_start();

class Database {
    private static $conn;

    public static function getConn() {
        if(!isset(self::$conn)) {
            try {
            self::$conn = new PDO(
                "pgsql:host=SEUIPAQUI;port=5432;dbname=NOMEDODBAQUI",
                'USER',
                'PASS',
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
                ]
            );
            } catch(PDOException $e) {
                $_SESSION['error_db'] = "O banco de dados não executar a requisição"
                . htmlspecialchars($e->getMessage());
                header("Location: /error_db.php");
                exit();
            }
        }
        return self::$conn;
    }

}