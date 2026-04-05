<?php
// Point d'entrée MVC — ne pas modifier
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../app/helpers/functions.php';   // CRUD, Auth, Upload, Utilitaires
require_once __DIR__ . '/../app/helpers/ui_helper.php';   // Composants HTML (renderTable, renderInput, etc.)
require_once __DIR__ . '/../app/core/Controller.php';
require_once __DIR__ . '/../app/core/Router.php';

startSecureSession();

// Chargement automatique des contrôleurs et modèles
spl_autoload_register(function ($class) {
    $paths = [
        __DIR__ . '/../app/controllers/' . $class . '.php',
        __DIR__ . '/../app/models/'      . $class . '.php',
    ];
    foreach ($paths as $path) {
        if (file_exists($path)) { require_once $path; break; }
    }
});

$router = new Router();
$router->run();
