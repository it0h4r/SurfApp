<?php
/**
 * Point d'entrée principal - Router MVC
 * Taghazout Surf Expo
 */

// Démarrage de la session
session_start();

// Chargement des contrôleurs
require_once __DIR__ . '/app/controllers/AuthController.php';
require_once __DIR__ . '/app/controllers/AdminController.php';
require_once __DIR__ . '/app/controllers/StudentController.php';

// Récupération de l'action depuis l'URL
$action = $_GET['action'] ?? 'login';

// Initialisation des contrôleurs
$authController = new AuthController();
$adminController = new AdminController();
$studentController = new StudentController();

// Routage des actions
switch ($action) {
    // === Routes d'authentification ===
    case 'login':
        $authController->showLogin();
        break;

    case 'register':
        $authController->showRegister();
        break;

    case 'logout':
        $authController->logout();
        break;

    // === Routes Admin ===
    case 'admin_dashboard':
        $adminController->dashboard();
        break;

    case 'manage_lessons':
        $adminController->manageLessons();
        break;

    case 'create_lesson':
        $adminController->createLesson();
        break;

    case 'lesson_details':
        $adminController->lessonDetails();
        break;

    case 'enroll_student':
        $adminController->enrollStudent();
        break;

    case 'update_student_level':
        $adminController->updateStudentLevel();
        break;

    case 'update_payment_status':
        $adminController->updatePaymentStatus();
        break;

    case 'delete_lesson':
        $adminController->deleteLesson();
        break;

    case 'unenroll_student':
        $adminController->unenrollStudent();
        break;

    // === Routes Student ===
    case 'student_dashboard':
        $studentController->dashboard();
        break;

    // === Route par défaut ===
    default:
        header('Location: index.php?action=login');
        exit();
}
