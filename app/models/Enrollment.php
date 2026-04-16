<?php

require_once __DIR__ . '/../../config/Database.php';

/**
 * Classe Enrollment - Modèle pour la gestion des inscriptions
 */
class Enrollment {
    private $conn;
    private $table = 'enrollments';

    private $id;
    private $studentId;
    private $lessonId;
    private $paymentStatus;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Setters
    public function setStudentId($studentId) {
        $this->studentId = intval($studentId);
    }

    public function setLessonId($lessonId) {
        $this->lessonId = intval($lessonId);
    }

    public function setPaymentStatus($status) {
        if (in_array($status, ['Payé', 'En attente'])) {
            $this->paymentStatus = $status;
            return true;
        }
        return false;
    }

    /**
     * Créer une inscription
     * @return bool|int
     */
    public function create() {
        // Vérifier si l'inscription existe déjà
        if ($this->exists($this->studentId, $this->lessonId)) {
            return false;
        }

        $query = "INSERT INTO {$this->table} (student_id, lesson_id, payment_status) 
                  VALUES (:student_id, :lesson_id, :payment_status)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':student_id', $this->studentId);
        $stmt->bindParam(':lesson_id', $this->lessonId);
        $stmt->bindParam(':payment_status', $this->paymentStatus);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Vérifier si une inscription existe
     * @param int $studentId
     * @param int $lessonId
     * @return bool
     */
    public function exists($studentId, $lessonId) {
        $query = "SELECT id FROM {$this->table} 
                  WHERE student_id = :student_id AND lesson_id = :lesson_id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->bindParam(':lesson_id', $lessonId);
        $stmt->execute();
        return $stmt->rowCount() > 0;
    }

    /**
     * Récupérer les cours d'un élève
     * @param int $studentId
     * @return array
     */
    public function getStudentLessons($studentId) {
        $query = "SELECT l.*, e.payment_status, e.id as enrollment_id 
                  FROM lessons l 
                  INNER JOIN {$this->table} e ON l.id = e.lesson_id 
                  WHERE e.student_id = :student_id 
                  AND l.lesson_date >= CURDATE() 
                  ORDER BY l.lesson_date ASC, l.lesson_time ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':student_id', $studentId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Mettre à jour le statut de paiement
     * @param int $id
     * @param string $status
     * @return bool
     */
    public function updatePaymentStatus($id, $status) {
        if (!in_array($status, ['Payé', 'En attente'])) {
            return false;
        }

        $query = "UPDATE {$this->table} SET payment_status = :status WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':status', $status);
        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    /**
     * Supprimer une inscription
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }

    /**
     * Récupérer toutes les inscriptions
     * @return array
     */
    public function getAll() {
        $query = "SELECT e.*, s.first_name, s.last_name, l.title as lesson_title, 
                  l.lesson_date, l.lesson_time 
                  FROM {$this->table} e 
                  INNER JOIN students s ON e.student_id = s.id 
                  INNER JOIN lessons l ON e.lesson_id = l.id 
                  ORDER BY l.lesson_date DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
