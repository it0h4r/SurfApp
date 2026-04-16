<?php

require_once __DIR__ . '/../../config/Database.php';

/**
 * Classe Student - Modèle pour la gestion des élèves
 */
class Student {
    private $conn;
    private $table = 'students';

    private $id;
    private $userId;
    private $firstName;
    private $lastName;
    private $country;
    private $level;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getUserId() {
        return $this->userId;
    }

    public function getFirstName() {
        return $this->firstName;
    }

    public function getLastName() {
        return $this->lastName;
    }

    public function getCountry() {
        return $this->country;
    }

    public function getLevel() {
        return $this->level;
    }

    // Setters
    public function setUserId($userId) {
        $this->userId = $userId;
    }

    public function setFirstName($firstName) {
        $this->firstName = htmlspecialchars(strip_tags($firstName));
    }

    public function setLastName($lastName) {
        $this->lastName = htmlspecialchars(strip_tags($lastName));
    }

    public function setCountry($country) {
        $this->country = htmlspecialchars(strip_tags($country));
    }

    public function setLevel($level) {
        if (in_array($level, ['Débutant', 'Intermédiaire', 'Avancé'])) {
            $this->level = $level;
            return true;
        }
        return false;
    }

    /**
     * Créer un profil étudiant
     * @return bool|int
     */
    public function create() {
        $query = "INSERT INTO {$this->table} (user_id, first_name, last_name, country, level) 
                  VALUES (:user_id, :first_name, :last_name, :country, :level)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':user_id', $this->userId);
        $stmt->bindParam(':first_name', $this->firstName);
        $stmt->bindParam(':last_name', $this->lastName);
        $stmt->bindParam(':country', $this->country);
        $stmt->bindParam(':level', $this->level);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Récupérer tous les élèves
     * @return array
     */
    public function getAll() {
        $query = "SELECT s.*, u.email FROM {$this->table} s 
                  INNER JOIN users u ON s.user_id = u.id 
                  ORDER BY s.created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupérer un élève par user_id
     * @param int $userId
     * @return bool|array
     */
    public function getByUserId($userId) {
        $query = "SELECT * FROM {$this->table} WHERE user_id = :user_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':user_id', $userId);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Récupérer un élève par ID
     * @param int $id
     * @return bool|array
     */
    public function getById($id) {
        $query = "SELECT s.*, u.email FROM {$this->table} s 
                  INNER JOIN users u ON s.user_id = u.id 
                  WHERE s.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Mettre à jour le niveau d'un élève
     * @param int $id
     * @param string $level
     * @return bool
     */
    public function updateLevel($id, $level) {
        if (!in_array($level, ['Débutant', 'Intermédiaire', 'Avancé'])) {
            return false;
        }

        $query = "UPDATE {$this->table} SET level = :level WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':level', $level);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Compter le nombre total d'élèves
     * @return int
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }
}
