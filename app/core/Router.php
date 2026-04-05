<?php
class Router {
    protected $currentController = 'HomeController';
    protected $currentMethod = 'index';
    protected $params = [];

    public function __construct() {
        $url = $this->getUrl();

        // Vérifier si le contrôleur existe pour la première partie de l'URL
        if(isset($url[0])) {
            $controllerName = ucwords($url[0]) . 'Controller';
            if(file_exists(__DIR__ . '/../controllers/' . $controllerName . '.php')) {
                $this->currentController = $controllerName;
                unset($url[0]);
            }
        }

        // Charger le contrôleur actuel
        require_once __DIR__ . '/../controllers/' . $this->currentController . '.php';

        // Instancier la classe du contrôleur
        $this->currentController = new $this->currentController;

        // Vérifier la deuxième partie de l'URL (nom de la méthode)
        if(isset($url[1])) {
            if(method_exists($this->currentController, $url[1])) {
                $this->currentMethod = $url[1];
                unset($url[1]);
            }
        }

        // Les parties restantes de l'URL sont les paramètres
        $this->params = $url ? array_values($url) : [];
    }

    public function run() {
        // Exécuter la méthode du contrôleur avec les paramètres
        call_user_func_array([$this->currentController, $this->currentMethod], $this->params);
    }

    public function getUrl() {
        // Si 'url' est passé en GET (via .htaccess ou server.php)
        if(isset($_GET['url']) && !empty($_GET['url'])) {
            $url = rtrim($_GET['url'], '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        
        // Autodétection de l'URL depuis REQUEST_URI si nécessaire
        $uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
        // Nettoyer l'URI (enlever le slash initial)
        $uri = ltrim($uri, '/');
        if (!empty($uri)) {
            $url = rtrim($uri, '/');
            $url = filter_var($url, FILTER_SANITIZE_URL);
            return explode('/', $url);
        }
        
        return [];
    }
}
