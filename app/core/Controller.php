<?php
class Controller {
    public function __construct() {
        // Si l'auth est requise au niveau config
        if (defined('AUTH_REQUIRED') && AUTH_REQUIRED) {
            $currentClass = get_class($this);
            // On exclut les contrôleurs publics par défaut
            $excluded = ['AuthController', 'ForgeController', 'HomeController'];
            if (!in_array($currentClass, $excluded)) {
                $this->checkAuth();
            }
        }
    }
    /**
     * Charger un fichier de modèle
     * @param string $model Le nom du modèle
     */
    public function model($model) {
        if (file_exists(APPROOT . '/models/' . $model . '.php')) {
            require_once(APPROOT . '/models/' . $model . '.php');
            return new $model();
        }
        die("Le modèle $model n'existe pas.");
    }

    public function view($view, $data = []) {
        if (file_exists(APPROOT . '/views/' . $view . '.php')) {
            require_once(APPROOT . '/views/' . $view . '.php');
        } else {
            die("La vue $view n'existe pas.");
        }
    }

    /**
     * Vérifier si l'utilisateur est connecté (basé sur la configuration)
     */
    public function checkAuth() {
        if (AUTH_REQUIRED && !isset($_SESSION['user_id'])) {
            redirectWith(BASE_URL . '/auth/login', "Veuillez vous connecter pour accéder à cette page.", 'warning');
        }
    }
}
