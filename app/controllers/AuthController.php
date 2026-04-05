<?php
class AuthController extends Controller {
    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $email = trim($_POST['email']);
            $password = trim($_POST['password']);
            
            $user = authenticate($email, $password);
            
            if ($user) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['display_name'];
                redirectWith(BASE_URL . '/home', "Bienvenue, " . $user['display_name'] . "!", 'success');
            } else {
                $_SESSION['flash'] = ['message' => 'Identifiants incorrects.', 'type' => 'danger'];
            }
        }
        
        $this->view('auth/login');
    }

    public function register() {
        if (!ALLOW_REGISTRATION) {
            redirectWith(BASE_URL . '/home', "L'inscription est désactivée.", 'warning');
        }

        if ($_SERVER['REQUEST_METHOD'] == 'POST' && verifyCsrf($_POST['csrf_token'] ?? '')) {
            $table    = AUTH_TABLE;
            $passCol  = AUTH_PASS_COL;
            $emailCol = AUTH_EMAIL_COL;

            // Détecter les colonnes permises
            $allCols = getTableColumns($table); // Vous devez ajouter cette helper ou wrapper PDO
            
            $dataToSave = [];
            foreach ($_POST as $key => $val) {
                // On n'enregistre que si la colonne existe en base et n'est pas CSRF
                if (in_array($key, $allCols) && $key !== 'csrf_token') {
                    if ($key === $passCol) {
                        $dataToSave[$key] = password_hash($val, PASSWORD_DEFAULT);
                    } else {
                        $dataToSave[$key] = trim($val);
                    }
                }
            }

            if (empty($dataToSave[$emailCol])) {
                redirectWith(BASE_URL . '/auth/register', "Erreur : Champ login/email manquant.", 'danger');
            }

            if (create($table, $dataToSave)) {
                redirectWith(BASE_URL . '/auth/login', "Inscription réussie sur la table '$table' !", 'success');
            } else {
                $_SESSION['flash'] = ['message' => 'Une erreur est survenue lors de l\'enregistrement.', 'type' => 'danger'];
            }
        }
        
        $this->view('auth/register');
    }

    public function logout() {
        session_destroy();
        header("Location: " . BASE_URL . "/auth/login");
        exit();
    }
}
