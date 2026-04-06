<?php
// Configuration de la base de données
define('DB_HOST', 'localhost');
define('DB_NAME', 'prepa_exam_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Paramètres de l'application
define('APP_NAME', 'Magic Forge MVC');

// Détection dynamique de l'URL de base (XAMPP-ready)
if (isset($_SERVER['HTTP_HOST'])) {
    $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'];
    $dir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $base = $protocol . '://' . $host . $dir;
    // Si on est déjà dans le dossier public, on nettoie pour obtenir la racine
    $base = str_replace(['/public', '\\public'], '', $base);
    define('BASE_URL', $base);
} else {
    define('BASE_URL', 'http://localhost:8000'); // Fallback pour CLI
}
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
define('IS_GENERATOR', true); // Définit si ce projet est le générateur maître

// Connexion PDO (Non bloquant pour permettre la création de base via Forge)
$pdo = null;
try {
    $dsn = "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4";
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ]);
} catch (PDOException $e) {
    // On ne bloque pas l'exécution pour permettre l'accès à la Forge Web
    // qui pourra créer la base de données automatiquement.
}
