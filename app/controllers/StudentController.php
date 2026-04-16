<?php

require_once __DIR__ . '/../models/Student.php';
require_once __DIR__ . '/../models/Enrollment.php';

/**
 * Contrôleur Student - Espace surfeur
 */
class StudentController {

    /**
     * Vérifier l'authentification étudiant
     */
    private function checkStudent() {
        if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'student') {
            header('Location: index.php?action=login');
            exit();
        }
    }

    /**
     * Afficher le tableau de bord étudiant
     */
    public function dashboard() {
        $this->checkStudent();

        $studentModel = new Student();
        $studentData = $studentModel->getByUserId($_SESSION['user_id']);

        if (!$studentData) {
            $_SESSION['error'] = "Profil étudiant introuvable.";
            header('Location: index.php?action=logout');
            exit();
        }

        $enrollmentModel = new Enrollment();
        $myLessons = $enrollmentModel->getStudentLessons($studentData['id']);

        require_once __DIR__ . '/../views/student/dashboard.php';
    }
}
