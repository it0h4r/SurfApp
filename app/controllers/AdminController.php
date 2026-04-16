<?php

require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Lesson.php';
require_once __DIR__ . '/../models/Enrollment.php';

/**
 * Contrôleur Admin - Gestion du backend administrateur
 */
class AdminController {

    /**
     * Vérifier les droits administrateur
     */
    private function checkAdmin() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
            header('Location: index.php?action=login');
            exit();
        }
    }

    /**
     * Afficher le tableau de bord admin
     */
    public function dashboard() {
        $this->checkAdmin();

        $studentModel = new Student();
        $lessonModel = new Lesson();
        
        $students = $studentModel->getAll();
        $lessons = $lessonModel->getAll();
        $totalStudents = $studentModel->count();
        $totalLessons = $lessonModel->count();
        $avgFillRate = $lessonModel->getAverageFillRate();

        require_once __DIR__ . '/../views/admin/dashboard.php';
    }

    /**
     * Afficher la page de gestion des cours
     */
    public function manageLessons() {
        $this->checkAdmin();

        $lessonModel = new Lesson();
        $lessons = $lessonModel->getAll();

        require_once __DIR__ . '/../views/admin/lessons.php';
    }

    /**
     * Créer un nouveau cours
     */
    public function createLesson() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=manage_lessons');
            exit();
        }

        $title = htmlspecialchars($_POST['title'] ?? '');
        $coach = htmlspecialchars($_POST['coach'] ?? '');
        $lessonDate = $_POST['lesson_date'] ?? '';
        $lessonTime = $_POST['lesson_time'] ?? '';
        $maxStudents = intval($_POST['max_students'] ?? 10);

        if (empty($title) || empty($coach) || empty($lessonDate) || empty($lessonTime)) {
            $_SESSION['error'] = "Tous les champs sont requis.";
            header('Location: index.php?action=manage_lessons');
            exit();
        }

        $lesson = new Lesson();
        $lesson->setTitle($title);
        $lesson->setCoach($coach);
        $lesson->setLessonDate($lessonDate);
        $lesson->setLessonTime($lessonTime);
        $lesson->setMaxStudents($maxStudents);

        if ($lesson->create()) {
            $_SESSION['success'] = "Cours créé avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la création du cours.";
        }

        header('Location: index.php?action=manage_lessons');
        exit();
    }

    /**
     * Afficher les détails d'un cours avec ses inscrits
     */
    public function lessonDetails() {
        $this->checkAdmin();

        $lessonId = intval($_GET['id'] ?? 0);

        $lessonModel = new Lesson();
        $lesson = $lessonModel->getById($lessonId);

        if (!$lesson) {
            $_SESSION['error'] = "Cours introuvable.";
            header('Location: index.php?action=manage_lessons');
            exit();
        }

        $enrolledStudents = $lessonModel->getEnrolledStudents($lessonId);
        $studentModel = new Student();
        $allStudents = $studentModel->getAll();

        require_once __DIR__ . '/../views/admin/lesson_details.php';
    }

    /**
     * Inscrire un élève à un cours
     */
    public function enrollStudent() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=manage_lessons');
            exit();
        }

        $studentId = intval($_POST['student_id'] ?? 0);
        $lessonId = intval($_POST['lesson_id'] ?? 0);

        $enrollment = new Enrollment();
        $enrollment->setStudentId($studentId);
        $enrollment->setLessonId($lessonId);
        $enrollment->setPaymentStatus('En attente');

        if ($enrollment->create()) {
            $_SESSION['success'] = "Élève inscrit avec succès !";
        } else {
            $_SESSION['error'] = "L'élève est déjà inscrit à ce cours.";
        }

        header('Location: index.php?action=lesson_details&id=' . $lessonId);
        exit();
    }

    /**
     * Mettre à jour le niveau d'un élève
     */
    public function updateStudentLevel() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin_dashboard');
            exit();
        }

        $studentId = intval($_POST['student_id'] ?? 0);
        $level = $_POST['level'] ?? '';

        $student = new Student();
        if ($student->updateLevel($studentId, $level)) {
            $_SESSION['success'] = "Niveau mis à jour avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour.";
        }

        header('Location: index.php?action=admin_dashboard');
        exit();
    }

    /**
     * Mettre à jour le statut de paiement
     */
    public function updatePaymentStatus() {
        $this->checkAdmin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=admin_dashboard');
            exit();
        }

        $enrollmentId = intval($_POST['enrollment_id'] ?? 0);
        $status = $_POST['status'] ?? '';
        $lessonId = intval($_POST['lesson_id'] ?? 0);

        $enrollment = new Enrollment();
        if ($enrollment->updatePaymentStatus($enrollmentId, $status)) {
            $_SESSION['success'] = "Statut de paiement mis à jour !";
        } else {
            $_SESSION['error'] = "Erreur lors de la mise à jour.";
        }

        header('Location: index.php?action=lesson_details&id=' . $lessonId);
        exit();
    }

    /**
     * Supprimer un cours
     */
    public function deleteLesson() {
        $this->checkAdmin();

        $lessonId = intval($_GET['id'] ?? 0);

        $lesson = new Lesson();
        if ($lesson->delete($lessonId)) {
            $_SESSION['success'] = "Cours supprimé avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la suppression.";
        }

        header('Location: index.php?action=manage_lessons');
        exit();
    }

    /**
     * Désinscrire un élève d'un cours
     */
    public function unenrollStudent() {
        $this->checkAdmin();

        $enrollmentId = intval($_GET['id'] ?? 0);
        $lessonId = intval($_GET['lesson_id'] ?? 0);

        $enrollment = new Enrollment();
        if ($enrollment->delete($enrollmentId)) {
            $_SESSION['success'] = "Élève désinscrit avec succès !";
        } else {
            $_SESSION['error'] = "Erreur lors de la désinscription.";
        }

        header('Location: index.php?action=lesson_details&id=' . $lessonId);
        exit();
    }
}
