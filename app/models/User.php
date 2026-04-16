<?php

require_once __DIR__ . '/../../config/Database.php';

/**
 * Classe User - Modèle pour la gestion des utilisateurs
 * Encapsulation stricte avec propriétés privées
 */
class User {
    private $conn;
    private $table = 'users';

    // Propriétés privées
    private $id;
    private $email;
    private $password;
    private $role;

    /**
     * Constructeur
     */
    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    public function getEmail() {
        return $this->email;
    }

    public function getRole() {
        return $this->role;
    }

    // Setters avec validation
    public function setEmail($email) {
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->email = $email;
            return true;
        }
        return false;
    }

    public function setPassword($password) {
        if (strlen($password) >= 6) {
            $this->password = password_hash($password, PASSWORD_BCRYPT);
            return true;
        }
        return false;
    }

    public function setRole($role) {
        if (in_array($role, ['admin', 'student'])) {
            $this->role = $role;
            return true;
        }
        return false;
    }

    /**
     * Créer un nouvel utilisateur
     * @return bool|int ID de l'utilisateur créé ou false
     */
    public function create() {
        $query = "INSERT INTO {$this->table} (email, password, role) VALUES (:email, :password, :role)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':email', $this->email);
        $stmt->bindParam(':password', $this->password);
        $stmt->bindParam(':role', $this->role);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Authentifier un utilisateur
     * @param string $email
     * @param string $password
     * @return bool|array Données utilisateur ou false
     */
    public function login($email, $password) {
        $query = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $row = $stmt->fetch();
            if (password_verify($password, $row['password'])) {
                $this->id = $row['id'];
                $this->email = $row['email'];
                $this->role = $row['role'];
                return $row;
            }
        }
        return false;
    }

    /**
     * Vérifier si un email existe déjà
     * @param string $email
     * @return bool
     */
    public function emailExists($email) {
        $query = "SELECT id FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Récupérer un utilisateur par ID
     * @param int $id
     * @return bool|array
     */
    public function getById($id) {
        $query = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return false;
    }
}
