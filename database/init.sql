-- Base de données pour Taghazout Surf Expo
-- Architecture relationnelle normalisée

CREATE DATABASE IF NOT EXISTS taghazout_surf CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE taghazout_surf;

-- Table des utilisateurs (Gérants et Surfeurs)
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_role (role)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des élèves (profils détaillés)
CREATE TABLE IF NOT EXISTS students (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    first_name VARCHAR(100) NOT NULL,
    last_name VARCHAR(100) NOT NULL,
    country VARCHAR(100) NOT NULL,
    level ENUM('Débutant', 'Intermédiaire', 'Avancé') NOT NULL DEFAULT 'Débutant',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_level (level),
    INDEX idx_user_id (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table des cours de surf
CREATE TABLE IF NOT EXISTS lessons (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    coach VARCHAR(100) NOT NULL,
    lesson_date DATE NOT NULL,
    lesson_time TIME NOT NULL,
    max_students INT DEFAULT 10,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_date (lesson_date),
    INDEX idx_coach (coach)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Table de liaison : Inscriptions aux cours
CREATE TABLE IF NOT EXISTS enrollments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    student_id INT NOT NULL,
    lesson_id INT NOT NULL,
    payment_status ENUM('Payé', 'En attente') NOT NULL DEFAULT 'En attente',
    enrolled_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (lesson_id) REFERENCES lessons(id) ON DELETE CASCADE,
    UNIQUE KEY unique_enrollment (student_id, lesson_id),
    INDEX idx_payment (payment_status),
    INDEX idx_student (student_id),
    INDEX idx_lesson (lesson_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion d'un compte administrateur par défaut
-- Email: admin@taghazout.com | Mot de passe: admin123
INSERT INTO users (email, password, role) VALUES 
('admin@taghazout.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');

-- Quelques données de test
INSERT INTO users (email, password, role) VALUES 
('john@surf.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student'),
('maria@surf.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'student');

INSERT INTO students (user_id, first_name, last_name, country, level) VALUES 
(2, 'John', 'Doe', 'USA', 'Débutant'),
(3, 'Maria', 'Garcia', 'Spain', 'Intermédiaire');

INSERT INTO lessons (title, coach, lesson_date, lesson_time, max_students) VALUES 
('Morning Wave Session', 'Ahmed Bennani', '2026-04-20', '09:00:00', 10),
('Afternoon Surf Class', 'Fatima El Amrani', '2026-04-20', '15:00:00', 8),
('Advanced Techniques', 'Youssef Alami', '2026-04-21', '10:00:00', 6);

INSERT INTO enrollments (student_id, lesson_id, payment_status) VALUES 
(1, 1, 'Payé'),
(2, 1, 'En attente'),
(1, 2, 'Payé');
