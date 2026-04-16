<?php

/**
 * Classe Database - Gestion de la connexion à la base de données
 * Pattern Singleton pour une seule instance de connexion
 */
class Database {
    private $host = 'localhost';
    private $dbName = 'taghazout_surf';
    private $username = 'root';
    private $password = '';
    private $conn = null;

    /**
     * Établit et retourne la connexion PDO
     * @return PDO
     */
    public function connect() {
        if ($this->conn === null) {
            try {
                $dsn = "mysql:host={$this->host};dbname={$this->dbName};charset=utf8mb4";
                $this->conn = new PDO($dsn, $this->username, $this->password);
                $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                die("Erreur de connexion : " . $e->getMessage());
            }
        }
        return $this->conn;
    }
}
