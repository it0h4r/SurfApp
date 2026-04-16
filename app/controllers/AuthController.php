<?php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Student.php';

/**
 * Contrôleur d'authentification
 */
class AuthController {
    
    /**
     * Afficher la page de connexion
     */
    public function showLogin() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect();
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    /**
     * Afficher la page d'inscription
     */
    public function showRegister() {
        if (isset($_SESSION['user_id'])) {
            $this->redirect();
        }
        require_once __DIR__ . '/../views/auth/register.php';
    }

    /**
     * Traiter la connexion
     */
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=login');
            exit();
        }

        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';

        if (empty($email) || empty($password)) {
            $_SESSION['error'] = "Tous les champs sont requis.";
            header('Location: index.php?action=login');
            exit();
        }

        $user = new User();
        $userData = $user->login($email, $password);

        if ($userData) {
            $_SESSION['user_id'] = $userData['id'];
            $_SESSION['user_email'] = $userData['email'];
            $_SESSION['user_role'] = $userData['role'];
            $_SESSION['success'] = "Connexion réussie !";

            $this->redirect();
        } else {
            $_SESSION['error'] = "Email ou mot de passe incorrect.";
            header('Location: index.php?action=login');
            exit();
        }
    }

    /**
     * Traiter l'inscription
     */
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: index.php?action=register');
            exit();
        }

        // Récupération et validation des données
        $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $firstName = htmlspecialchars($_POST['first_name'] ?? '');
        $lastName = htmlspecialchars($_POST['last_name'] ?? '');
        $country = htmlspecialchars($_POST['country'] ?? '');
        $level = $_POST['level'] ?? 'Débutant';

        // Validation
        if (empty($email) || empty($password) || empty($firstName) || empty($lastName) || empty($country)) {
            $_SESSION['error'] = "Tous les champs sont requis.";
            header('Location: index.php?action=register');
            exit();
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $_SESSION['error'] = "Email invalide.";
            header('Location: index.php?action=register');
            exit();
        }

        if (strlen($password) < 6) {
            $_SESSION['error'] = "Le mot de passe doit contenir au moins 6 caractères.";
            header('Location: index.php?action=register');
            exit();
        }

        // Créer l'utilisateur
        $user = new User();
        
        if ($user->emailExists($email)) {
            $_SESSION['error'] = "Cet email est déjà utilisé.";
            header('Location: index.php?action=register');
            exit();
        }

        $user->setEmail($email);
        $user->setPassword($password);
        $user->setRole('student');

        $userId = $user->create();

        if ($userId) {
            // Créer le profil étudiant
            $student = new Student();
            $student->setUserId($userId);
            $student->setFirstName($firstName);
            $student->setLastName($lastName);
            $student->setCountry($country);
            $student->setLevel($level);

            if ($student->create()) {
                $_SESSION['success'] = "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                header('Location: index.php?action=login');
                exit();
            }
        }

        $_SESSION['error'] = "Une erreur est survenue lors de l'inscription.";
        header('Location: index.php?action=register');
        exit();
    }

    /**
     * Déconnexion
     */
    public function logout() {
        session_destroy();
        header('Location: index.php?action=login');
        exit();
    }

    /**
     * Rediriger selon le rôle
     */
    private function redirect() {
        if ($_SESSION['user_role'] === 'admin') {
            header('Location: index.php?action=admin_dashboard');
        } else {
            header('Location: index.php?action=student_dashboard');
        }
        exit();
    }
}
