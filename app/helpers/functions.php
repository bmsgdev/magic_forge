<?php

// ============================================================
// functions.php — Fonctions métier et utilitaires
// Chargé automatiquement par public/index.php
// ============================================================


// ============================================================
// SESSION
// ============================================================

/**
 * Démarre une session PHP sécurisée si elle ne l'est pas déjà.
 */
function startSecureSession(): void {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}


// ============================================================
// REDIRECTION
// ============================================================

/**
 * Redirige l'utilisateur vers une URL avec un message flash en session.
 *
 * @param string $url     URL cible
 * @param string $message Message à afficher en haut de page
 * @param string $type    Couleur Bootstrap : success | danger | warning | info
 */
function redirectWith(string $url, string $message, string $type = 'success'): void {
    startSecureSession();
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
    header("Location: $url");
    exit();
}

/**
 * Redirige l'utilisateur vers une URL sans message.
 *
 * @param string $url URL cible
 */
function redirect(string $url): void {
    header("Location: $url");
    exit();
}


// ============================================================
// BASE DE DONNÉES — CRUD UNIVERSEL
// ============================================================

/**
 * Récupère tous les enregistrements d'une table.
 *
 * @param string $table  Nom de la table SQL
 * @param string $orderBy Clause ORDER BY sans le mot-clé (ex: "nom ASC")
 * @return array Tableau de résultats
 */
function findAll(string $table, string $orderBy = 'id DESC'): array {
    global $pdo;
    try {
        return $pdo->query("SELECT * FROM `$table` ORDER BY $orderBy")->fetchAll();
    } catch (Exception $e) {
        return [];
    }
}

/**
 * Récupère un enregistrement par son identifiant primaire.
 *
 * @param string $table Nom de la table SQL
 * @param int    $id    Identifiant de la ligne
 * @return array|false Tableau associatif ou false si non trouvé
 */
function findById(string $table, int $id): array|false {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE id = ?");
    $stmt->execute([$id]);
    return $stmt->fetch();
}

/**
 * Récupère plusieurs enregistrements selon une condition simple sur une colonne.
 *
 * @param string $table   Nom de la table SQL
 * @param string $column  Nom de la colonne filtrée
 * @param mixed  $value   Valeur attendue
 * @param string $orderBy Ordre de tri
 * @return array
 */
function findWhere(string $table, string $column, mixed $value, string $orderBy = 'id DESC'): array {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `$column` = ? ORDER BY $orderBy");
    $stmt->execute([$value]);
    return $stmt->fetchAll();
}

/**
 * Récupère un seul enregistrement selon une condition simple.
 *
 * @param string $table  Nom de la table SQL
 * @param string $column Nom de la colonne filtrée
 * @param mixed  $value  Valeur attendue
 * @return array|false
 */
function findOneWhere(string $table, string $column, mixed $value): array|false {
    global $pdo;
    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `$column` = ? LIMIT 1");
    $stmt->execute([$value]);
    return $stmt->fetch();
}

/**
 * Recherche des enregistrements via LIKE sur une ou plusieurs colonnes.
 *
 * @param string       $table   Nom de la table SQL
 * @param array|string $columns Colonne(s) à interroger
 * @param string       $value   Terme de recherche
 * @return array
 */
function search(string $table, array|string $columns, string $value): array {
    global $pdo;
    if (is_string($columns)) $columns = [$columns];
    $conditions = implode(' OR ', array_map(fn($c) => "`$c` LIKE ?", $columns));
    $params     = array_fill(0, count($columns), "%$value%");
    $stmt       = $pdo->prepare("SELECT * FROM `$table` WHERE $conditions");
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Compte le nombre de lignes d'une table, avec condition optionnelle.
 *
 * @param string $table     Nom de la table SQL
 * @param string $condition Clause WHERE brute optionnelle (ex: "actif = 1")
 * @return int
 */
function count_rows(string $table, string $condition = ''): int {
    global $pdo;
    $sql = "SELECT COUNT(*) FROM `$table`" . ($condition ? " WHERE $condition" : '');
    return (int)$pdo->query($sql)->fetchColumn();
}

/**
 * Vérifie si une valeur existe dans une colonne de la table.
 *
 * @param string $table  Nom de la table SQL
 * @param string $column Colonne à vérifier
 * @param mixed  $value  Valeur recherchée
 * @return bool
 */
function exists(string $table, string $column, mixed $value): bool {
    global $pdo;
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM `$table` WHERE `$column` = ?");
    $stmt->execute([$value]);
    return (int)$stmt->fetchColumn() > 0;
}

/**
 * Récupère la liste brute des noms de colonnes d'une table SQL.
 */
function getTableColumns(string $table): array {
    global $pdo;
    try {
        $stmt = $pdo->query("DESCRIBE `$table` ");
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    } catch (Exception $e) { return []; }
}

/**
 * Insère un nouvel enregistrement dans la table.
 *
 * @param string $table Nom de la table SQL
 * @param array  $data  Tableau associatif [colonne => valeur]
 * @return bool Vrai si l'insertion a réussi
 */
function create(string $table, array $data): bool {
    global $pdo;
    $data    = array_filter($data, fn($v) => $v !== null);
    if (empty($data)) return false;
    $fields  = implode(',', array_map(fn($k) => "`$k`", array_keys($data)));
    $holders = implode(',', array_map(fn($k) => ":$k", array_keys($data)));
    return $pdo->prepare("INSERT INTO `$table` ($fields) VALUES ($holders)")->execute($data);
}

/**
 * Met à jour un enregistrement existant identifié par son id.
 *
 * @param string $table Nom de la table SQL
 * @param int    $id    Identifiant de la ligne
 * @param array  $data  Tableau associatif [colonne => valeur]
 * @return bool Vrai si la modification a réussi
 */
function update(string $table, int $id, array $data): bool {
    global $pdo;
    $data = array_filter($data, fn($v) => $v !== null);
    if (empty($data)) return false;
    $set  = implode(',', array_map(fn($k) => "`$k`=:$k", array_keys($data)));
    $data['__id'] = $id;
    return $pdo->prepare("UPDATE `$table` SET $set WHERE id=:__id")->execute($data);
}

/**
 * Supprime un enregistrement par son identifiant.
 *
 * @param string $table Nom de la table SQL
 * @param int    $id    Identifiant de la ligne
 * @return bool
 */
function delete(string $table, int $id): bool {
    global $pdo;
    return $pdo->prepare("DELETE FROM `$table` WHERE id=?")->execute([$id]);
}

/**
 * Exécute une requête SQL libre paramétrée et retourne les résultats.
 * Utile pour les jointures complexes ou les sous-requêtes.
 *
 * @param string $sql    Requête SQL complète
 * @param array  $params Paramètres liés (protection SQLI)
 * @return array
 */
function query(string $sql, array $params = []): array {
    global $pdo;
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

/**
 * Exécute une requête SQL libre sans retour de résultat
 * (utile pour les INSERT / UPDATE / DELETE non pré-formatés).
 *
 * @param string $sql    Requête SQL
 * @param array  $params Paramètres liés
 * @return bool
 */
function execute(string $sql, array $params = []): bool {
    global $pdo;
    return $pdo->prepare($sql)->execute($params);
}

/**
 * Retourne le dernier identifiant auto-incrémenté inséré en base.
 *
 * @return int
 */
function lastId(): int {
    global $pdo;
    return (int)$pdo->lastInsertId();
}

/**
 * Retourne la structure (colonnes) d'une table SQL (DESCRIBE).
 *
 * @param string $table Nom de la table
 * @return array Tableau de colonnes avec leurs propriétés
 */
function describeTable(string $table): array {
    global $pdo;
    return $pdo->query("DESCRIBE `$table`")->fetchAll();
}


// ============================================================
// AUTHENTIFICATION
// ============================================================

/**
 * Authentifie un utilisateur en comparant email et mot de passe hashé.
 *
 * @param string $email    Adresse email soumise
 * @param string $password Mot de passe en clair soumis
 * @return array|false Tableau utilisateur si succès, false sinon
 */
function authenticate(string $login, string $password): array|false {
    global $pdo;
    $table = AUTH_TABLE;
    $emailCol = AUTH_EMAIL_COL;
    $passCol = AUTH_PASS_COL;

    $stmt = $pdo->prepare("SELECT * FROM `$table` WHERE `$emailCol` = ? LIMIT 1");
    $stmt->execute([$login]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user[$passCol])) {
        // Recherche d'un nom d'affichage (nom, name, username, etc)
        $name = $user['name'] ?? $user['nom'] ?? $user['username'] ?? $user['prenom'] ?? $user[$emailCol];
        $user['display_name'] = $name;
        return $user;
    }
    return false;
}

/**
 * Vérifie si un utilisateur est actuellement connecté en session.
 *
 * @return bool
 */
function isLoggedIn(): bool {
    startSecureSession();
    return isset($_SESSION['user_id']);
}

/**
 * Déconnecte l'utilisateur en détruisant la session.
 */
function logout(): void {
    startSecureSession();
    session_destroy();
}


// ============================================================
// UPLOAD DE FICHIERS
// ============================================================

/**
 * Déplace un fichier uploadé vers le dossier public/uploads/{folder}/.
 * Génère automatiquement un nom de fichier unique pour éviter les collisions.
 *
 * @param array  $file       Tableau $_FILES['nom_du_champ']
 * @param string $folder     Sous-dossier de destination dans public/uploads/
 * @param array  $allowedExt Extensions autorisées
 * @return string|false Nom du fichier enregistré, ou false en cas d'échec
 */
function uploadFile(array $file, string $folder = 'uploads', array $allowedExt = ['jpg','jpeg','png','gif','webp','pdf','doc','docx','xlsx']): string|false {
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return false;
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt)) return false;
    $filename = uniqid('file_') . '.' . $ext;
    $dir      = dirname(APPROOT) . '/public/uploads/' . $folder . '/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    return move_uploaded_file($file['tmp_name'], $dir . $filename) ? $filename : false;
}

/**
 * Supprime un fichier uploadé du serveur.
 *
 * @param string $filename Nom du fichier (tel que stocké en base)
 * @param string $folder   Sous-dossier dans public/uploads/
 * @return bool Vrai si supprimé, faux sinon
 */
function deleteFile(string $filename, string $folder = 'uploads'): bool {
    $path = dirname(APPROOT) . '/public/uploads/' . $folder . '/' . $filename;
    return file_exists($path) && unlink($path);
}


// ============================================================
// UTILITAIRES GÉNÉRAUX
// ============================================================

/**
 * Formate un montant numérique en prix lisible (ex: 1 234,50 €).
 *
 * @param float  $amount   Montant à formater
 * @param string $currency Symbole de devise
 * @return string
 */
function formatPrice(float $amount, string $currency = '€'): string {
    return number_format($amount, 2, ',', ' ') . ' ' . $currency;
}

/**
 * Formate une date SQL en date française lisible.
 *
 * @param string $date   Date brute (format YYYY-MM-DD ou DATETIME)
 * @param string $format Format PHP date() souhaité
 * @return string
 */
function formatDate(string $date, string $format = 'd/m/Y'): string {
    if (empty($date) || $date === '0000-00-00') return '-';
    return date($format, strtotime($date));
}

/**
 * Convertit un texte en slug URL (supprime accents, espaces et caractères spéciaux).
 *
 * @param string $text Texte source
 * @return string Slug URL
 */
function slugify(string $text): string {
    $text = mb_strtolower($text, 'UTF-8');
    $text = str_replace(
        ['à','â','ä','é','è','ê','ë','î','ï','ô','ö','ù','û','ü','ç'],
        ['a','a','a','e','e','e','e','i','i','o','o','u','u','u','c'],
        $text
    );
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    return trim($text, '-');
}

/**
 * Tronque un texte à une longueur maximale avec suffixe.
 *
 * @param string $text    Texte source
 * @param int    $length  Nombre de caractères maximum
 * @param string $suffix  Suffixe ajouté si le texte est tronqué
 * @return string
 */
function truncate(string $text, int $length = 80, string $suffix = '...'): string {
    if (mb_strlen($text) <= $length) return $text;
    return mb_substr($text, 0, $length) . $suffix;
}

/**
 * Formate une taille en octets en unité lisible (Ko, Mo, Go).
 *
 * @param int $bytes Taille en octets
 * @return string
 */
function formatSize(int $bytes): string {
    if ($bytes >= 1073741824) return round($bytes / 1073741824, 2) . ' Go';
    if ($bytes >= 1048576)    return round($bytes / 1048576, 2) . ' Mo';
    if ($bytes >= 1024)       return round($bytes / 1024, 2) . ' Ko';
    return $bytes . ' octets';
}

/**
 * Nettoie et sécurise une valeur texte provenant de l'utilisateur.
 * Supprime les balises HTML, les espaces superflus et encode les entités.
 *
 * @param string $value Valeur brute
 * @return string Valeur nettoyée
 */
function clean(string $value): string {
    return htmlspecialchars(trim(strip_tags($value)), ENT_QUOTES, 'UTF-8');
}

/**
 * Récupère et nettoie une valeur depuis $_POST ou $_GET.
 *
 * @param string $key     Clé du paramètre
 * @param mixed  $default Valeur par défaut si absent
 * @return mixed
 */
function input(string $key, mixed $default = ''): mixed {
    if (isset($_POST[$key])) return clean((string)$_POST[$key]);
    if (isset($_GET[$key]))  return clean((string)$_GET[$key]);
    return $default;
}

/**
 * Indique si la requête HTTP courante est de type POST.
 *
 * @return bool
 */
function isPost(): bool {
    return $_SERVER['REQUEST_METHOD'] === 'POST';
}

/**
 * Génère (ou récupère depuis la session) un token CSRF de protection de formulaire.
 *
 * @return string Token hexadécimal de 64 caractères
 */
function csrfToken(): string {
    startSecureSession();
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Vérifie la validité d'un token CSRF soumis par un formulaire.
 *
 * @param string $token Token soumis via $_POST
 * @return bool Vrai si le token est valide
 */
function verifyCsrf(string $token): bool {
    startSecureSession();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Génère un champ HTML caché contenant le token CSRF.
 * A placer dans chaque formulaire sensible.
 *
 * @return string Balise <input type="hidden">
 */
function csrfField(): string {
    return '<input type="hidden" name="csrf_token" value="' . csrfToken() . '">';
}

/**
 * Pagine un tableau de résultats et retourne la tranche courante.
 *
 * @param array $items    Ensemble complet des enregistrements
 * @param int   $perPage  Nombre d'éléments par page
 * @param int   $page     Numéro de page courant (commence à 1)
 * @return array ['items' => [], 'total_pages' => int, 'current_page' => int]
 */
function paginate(array $items, int $perPage = 10, int $page = 1): array {
    $total      = count($items);
    $totalPages = (int)ceil($total / $perPage);
    $page       = max(1, min($page, $totalPages ?: 1));
    $slice      = array_slice($items, ($page - 1) * $perPage, $perPage);
    return [
        'items'        => $slice,
        'total_pages'  => $totalPages,
        'current_page' => $page,
        'total'        => $total,
    ];
}
