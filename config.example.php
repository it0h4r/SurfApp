<?php
/**
 * Fichier de configuration - Exemple
 * Copiez ce fichier et renommez-le en config.php
 * Modifiez les valeurs selon votre environnement
 */

// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'taghazout_surf');
define('DB_USER', 'root');
define('DB_PASS', '');

// Configuration de l'application
define('APP_NAME', 'Taghazout Surf Expo');
define('APP_URL', 'http://localhost/taghazout-surf-expo/');

// Configuration de sécurité
define('SESSION_LIFETIME', 7200); // 2 heures en secondes

// Mode debug (à désactiver en production)
define('DEBUG_MODE', true);

if (DEBUG_MODE) {
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', 0);
    error_reporting(0);
}

// Timezone
date_default_timezone_set('Africa/Casablanca');
