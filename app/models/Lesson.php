<?php

require_once __DIR__ . '/../../config/Database.php';

/**
 * Classe Lesson - Modèle pour la gestion des cours
 */
class Lesson {
    private $conn;
    private $table = 'lessons';

    private $id;
    private $title;
    private $coach;
    private $lessonDate;
    private $lessonTime;
    private $maxStudents;

    public function __construct() {
        $database = new Database();
        $this->conn = $database->connect();
    }

    // Getters
    public function getId() {
        return $this->id;
    }

    // Setters avec validation
    public function setTitle($title) {
        $this->title = htmlspecialchars(strip_tags($title));
    }

    public function setCoach($coach) {
        $this->coach = htmlspecialchars(strip_tags($coach));
    }

    public function setLessonDate($date) {
        $this->lessonDate = $date;
    }

    public function setLessonTime($time) {
        $this->lessonTime = $time;
    }

    public function setMaxStudents($max) {
        $this->maxStudents = intval($max);
    }

    /**
     * Créer un cours
     * @return bool|int
     */
    public function create() {
        $query = "INSERT INTO {$this->table} (title, coach, lesson_date, lesson_time, max_students) 
                  VALUES (:title, :coach, :lesson_date, :lesson_time, :max_students)";
        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':title', $this->title);
        $stmt->bindParam(':coach', $this->coach);
        $stmt->bindParam(':lesson_date', $this->lessonDate);
        $stmt->bindParam(':lesson_time', $this->lessonTime);
        $stmt->bindParam(':max_students', $this->maxStudents);

        if ($stmt->execute()) {
            return $this->conn->lastInsertId();
        }
        return false;
    }

    /**
     * Récupérer tous les cours
     * @return array
     */
    public function getAll() {
        $query = "SELECT l.*, 
                  (SELECT COUNT(*) FROM enrollments WHERE lesson_id = l.id) as enrolled_count 
                  FROM {$this->table} l 
                  ORDER BY l.lesson_date ASC, l.lesson_time ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupérer les cours à venir
     * @return array
     */
    public function getUpcoming() {
        $query = "SELECT l.*, 
                  (SELECT COUNT(*) FROM enrollments WHERE lesson_id = l.id) as enrolled_count 
                  FROM {$this->table} l 
                  WHERE l.lesson_date >= CURDATE() 
                  ORDER BY l.lesson_date ASC, l.lesson_time ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Récupérer un cours par ID avec ses inscrits
     * @param int $id
     * @return bool|array
     */
    public function getById($id) {
        $query = "SELECT l.*, 
                  (SELECT COUNT(*) FROM enrollments WHERE lesson_id = l.id) as enrolled_count 
                  FROM {$this->table} l 
                  WHERE l.id = :id LIMIT 1";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return $stmt->fetch();
        }
        return false;
    }

    /**
     * Récupérer les élèves inscrits à un cours
     * @param int $lessonId
     * @return array
     */
    public function getEnrolledStudents($lessonId) {
        $query = "SELECT s.*, e.payment_status, e.id as enrollment_id 
                  FROM students s 
                  INNER JOIN enrollments e ON s.id = e.student_id 
                  WHERE e.lesson_id = :lesson_id 
                  ORDER BY s.last_name ASC";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':lesson_id', $lessonId);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    /**
     * Calculer le taux de remplissage moyen
     * @return float
     */
    public function getAverageFillRate() {
        $query = "SELECT AVG(enrolled_count) as avg_fill 
                  FROM (
                      SELECT l.id, COUNT(e.id) as enrolled_count 
                      FROM lessons l 
                      LEFT JOIN enrollments e ON l.id = e.lesson_id 
                      GROUP BY l.id
                  ) as subquery";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return round($row['avg_fill'], 1);
    }

    /**
     * Compter le nombre total de cours
     * @return int
     */
    public function count() {
        $query = "SELECT COUNT(*) as total FROM {$this->table}";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        $row = $stmt->fetch();
        return $row['total'];
    }

    /**
     * Supprimer un cours
     * @param int $id
     * @return bool
     */
    public function delete($id) {
        $query = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id);
        return $stmt->execute();
    }
}
