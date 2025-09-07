<?php
require_once 'config.php';

class Database {
    private $conn;

    public function __construct(){
        $this->connect();
    }

    private function connect(){
        try {
            $this->conn = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME,
                DB_USER,
                DB_PASS
            );
        } catch (PDOException $e) {
            die("DB Connection Failed: " . $e->getMessage());
        }
    }

    public function getConnection(){
        return $this->conn;
    }
}
?>
