// Routeur pour le serveur PHP intégré (built-in server)
// Utilisation : php -S localhost:8000 server.php
// NOTE : Pour XAMPP / Apache, utilisez directement le dossier racine. 
// Le fichier .htaccess à la racine gère déjà la redirection automatique vers public/.

$uri  = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$file = __DIR__ . '/public' . $uri;

// Servir les fichiers statiques avec le bon MIME
if ($uri !== '/' && file_exists($file) && !is_dir($file)) {
    $mimes = [
        'css' => 'text/css', 'js' => 'application/javascript',
        'png' => 'image/png', 'jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg',
        'gif' => 'image/gif', 'webp' => 'image/webp', 'svg' => 'image/svg+xml',
        'ico' => 'image/x-icon', 'woff' => 'font/woff', 'woff2' => 'font/woff2',
        'ttf' => 'font/ttf', 'pdf' => 'application/pdf',
    ];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (isset($mimes[$ext])) header('Content-Type: ' . $mimes[$ext]);
    readfile($file);
    return true;
}

// Toutes les autres URLs → routeur MVC
$_GET['url'] = ltrim($uri, '/');
require_once __DIR__ . '/public/index.php';
