<?php
class HomeController extends Controller {
    public function index() {
        // Données à passer à la vue
        $data = [
            'title' => 'Bienvenue sur la plateforme de préparation',
        ];

        // Charger la vue home/index
        $this->view('home/index', $data);
    }
}
