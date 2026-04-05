<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'prepa_exam_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Paramètres de l'application
define('APP_NAME', 'Prepa Exam PHP MVC');
define('BASE_URL', 'http://localhost:8000'); // Port 8000 pour php -S
define('APPROOT', dirname(dirname(__FILE__)) . '/app');

// Contrôle de l'authentification
define('AUTH_REQUIRED', false);
define('AUTH_TABLE', 'users'); // Table utilisée pour l'auth
define('AUTH_EMAIL_COL', 'email'); // Champ login/email
define('AUTH_PASS_COL', 'password'); // Champ mot de passe

define('ALLOW_REGISTRATION', true); // Autoriser l'inscription publique
define('SHOW_FOOTER', true); // Afficher ou masquer le pied de page
define('ENABLE_WEB_FORGE', true); // Activer l'administration web (Forge)
define('SHOW_DOCS', true); // Afficher ou masquer la documentation dans le menu
define('MENU_LAYOUT', 'side'); // 'top' pour menu horizontal, 'side' pour menu latéral

// Connexion PDO
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}
