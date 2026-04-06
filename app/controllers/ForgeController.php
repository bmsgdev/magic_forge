<?php
/**
 * ForgeController - Administration et Génération MVC depuis l'interface Web
 * Accessible uniquement si ENABLE_WEB_FORGE = true dans config.php
 */
class ForgeController extends Controller {

    public function __construct() {
        if (!defined('ENABLE_WEB_FORGE') || !ENABLE_WEB_FORGE) {
            redirectWith(BASE_URL . '/home', "L'administration web est désactivée.", 'danger');
        }
    }

    /**
     * Dashboard : Liste de toutes les tables avec nombre de lignes
     */
    /**
     * Entrée principale de la Forge : Formulaire de création de projet
     */
    public function index() {
        if (!defined('IS_GENERATOR') || !IS_GENERATOR) {
            return $this->dashboard();
        }
        $this->view('forge/new_project', ['title' => 'Initialiser un nouveau projet']);
    }

    /**
     * Dashboard d'administration : Gérer les tables et l'auth
     */
    public function dashboard() {
        global $pdo;
        $tables = [];
        $dbError = null;
        if (!$pdo) {
            $dbError = "La base de données n'existe pas. Utilisez la Forge pour la créer ou modifiez config.php.";
        } else {
            try {
                $stmt = $pdo->query("SHOW TABLES");
            $rawTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
            foreach ($rawTables as $table) {
                $countStmt = $pdo->query("SELECT COUNT(*) FROM `$table`");
                $tables[] = ['name' => $table, 'count' => $countStmt->fetchColumn()];
            }
            } catch (Exception $e) {
                $dbError = "Erreur SQL : " . $e->getMessage();
            }
        }
        $this->view('forge/index', [
            'title'   => 'Administration Forge', 
            'tables'  => $tables,
            'dbError' => $dbError
        ]);
    }

    /**
     * Formulaire de création de module MVC
     */
    public function create() {
        global $pdo;
        $existingTables = [];
        try {
            $stmt = $pdo->query("SHOW TABLES");
            $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        } catch (Exception $e) {}

        $sticky = $_SESSION['forge_sticky'] ?? null;
        unset($_SESSION['forge_sticky']);

        // Si on vient d'une table existante via ?from=nom_table
        if (isset($_GET['from']) && empty($sticky)) {
            $tableName = $_GET['from'];
            try {
                // Récupérer les infos de clés étrangères
                $stmtFk = $pdo->prepare("SELECT COLUMN_NAME, REFERENCED_TABLE_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME = ? AND TABLE_SCHEMA = ? AND REFERENCED_TABLE_NAME IS NOT NULL");
                $stmtFk->execute([$tableName, DB_NAME]);
                $fks = $stmtFk->fetchAll(PDO::FETCH_KEY_PAIR); // [col_name => ref_table]

                $stmt = $pdo->query("SHOW FULL COLUMNS FROM `$tableName` ");
                $tableCols = $stmt->fetchAll();
                
                $cols = [];
                foreach ($tableCols as $c) {
                    $name    = $c['Field'];
                    $comment = $c['Comment'] ?? '';
                    
                    if ($name === 'id' || $name === 'created_at' || $name === 'updated_at') continue;
                    
                    $fullType = strtolower($c['Type']);
                    $type = 'VARCHAR(255)';
                    $relTable = '';
                    $relLabel = 'name';
                    $label    = !empty($comment) ? $comment : ucwords(str_replace(['_', 'id'], [' ', ''], $name));

                    // Parsing du commentaire formaté (ex: Label|RELATION:tables:nom)
                    if (str_contains($label, '|RELATION:')) {
                        $parts = explode('|RELATION:', $label);
                        $label = $parts[0];
                        $relParts = explode(':', $parts[1]);
                        $type = 'RELATION';
                        $relTable = $relParts[0];
                        $relLabel = $relParts[1] ?? 'name';
                    } else {
                        // Détection automatique via IK (Fallback si pas de métadonnées)
                        if (isset($fks[$name])) {
                            $type = 'RELATION';
                            $relTable = $fks[$name];
                        } else {
                            if (str_contains($fullType, 'text')) $type = 'TEXT';
                            elseif (str_contains($fullType, 'bigint')) $type = 'BIGINT';
                            elseif (str_contains($fullType, 'int')) $type = 'INT';
                            elseif (str_contains($fullType, 'decimal')) $type = 'DECIMAL(10,2)';
                            elseif (str_contains($fullType, 'date'))    $type = 'DATE';
                            elseif (str_contains($fullType, 'tinyint(1)')) $type = 'BOOL';
                        }
                    }

                    $cols[] = [
                        'name'      => $name,
                        'label'     => $label,
                        'type'      => $type,
                        'rel_table' => $relTable,
                        'rel_label' => $relLabel
                    ];
                }

                $sticky = [
                    'entity'      => ucfirst(rtrim($tableName, 's')),
                    'table_name'  => $tableName,
                    'skip_create' => 'on',
                    'cols'        => $cols
                ];
            } catch (Exception $e) {}
        }

        $this->view('forge/create', [
            'title'          => 'Nouveau Module',
            'sticky'         => $sticky,
            'existingTables' => $existingTables,
            'dbConnected'    => ($pdo !== null)
        ]);
    }

    /**
     * Génération : Crée la table SQL + écrit les fichiers PHP
     */
    public function generate() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            redirect(BASE_URL . '/forge');
        }

        $_SESSION['forge_sticky'] = $_POST;
        global $pdo;

        $rawEntity = trim($_POST['entity'] ?? '');
        $tableName = preg_replace('/[^a-z0-9_]/i', '_', trim($_POST['table_name'] ?? ''));
        $entity    = ucfirst(preg_replace('/[^a-z0-9]/i', '', ucwords($rawEntity))); // CamelCase for Class
        $entityLower = strtolower(preg_replace('/[^a-z0-9]/i', '_', $rawEntity)); // snake_case for route/folder
        $cols      = $_POST['cols'] ?? [];

        if (empty($entity) || empty($tableName)) {
            redirectWith(BASE_URL . '/forge/create', "Le nom de l'entité et de la table sont obligatoires.", 'danger');
        }

        // =====================================================
        // PHASE 1 : Création de la table MySQL
        // =====================================================
        $skipCreate = isset($_POST['skip_create']);
        if (!$skipCreate) {
            try {
                $sql  = "CREATE TABLE IF NOT EXISTS `$tableName` (\n";
                $sql .= "  `id` INT AUTO_INCREMENT PRIMARY KEY,\n";
                $fkSql = [];

                foreach ($cols as $col) {
                    $cKey   = preg_replace('/[^a-z0-9_]/i', '', $col['name']);
                    $cType  = $col['type'];
                    $cLabel = $col['label'] ?? $cKey;
                    $comment = " COMMENT " . $pdo->quote($cLabel);

                    switch ($cType) {
                        case 'IMAGE': case 'FILE':
                            $sql .= "  `$cKey` VARCHAR(255) NULL $comment,\n"; break;
                        case 'PRICE':
                            $sql .= "  `$cKey` DECIMAL(10,2) NOT NULL DEFAULT 0 $comment,\n"; break;
                        case 'BOOL':
                            $sql .= "  `$cKey` TINYINT(1) NOT NULL DEFAULT 0 $comment,\n"; break;
                        case 'INT':
                            $sql .= "  `$cKey` INT NOT NULL DEFAULT 0 $comment,\n"; break;
                        case 'BIGINT':
                            $sql .= "  `$cKey` BIGINT NOT NULL DEFAULT 0 $comment,\n"; break;
                        case 'TEXT':
                            $sql .= "  `$cKey` TEXT NULL $comment,\n"; break;
                        case 'DATE':
                            $sql .= "  `$cKey` DATE NULL $comment,\n"; break;
                        case 'DATETIME':
                            $sql .= "  `$cKey` DATETIME NULL $comment,\n"; break;
                        case 'EMAIL':
                            $sql .= "  `$cKey` VARCHAR(255) NOT NULL $comment,\n";
                            break;
                        case 'RELATION':
                            $sql .= "  `$cKey` INT NULL $comment,\n";
                            $relTable = $col['rel_table'] ?? '';
                            if (!empty($relTable)) {
                                $fkSql[] = "  CONSTRAINT `fk_{$tableName}_{$cKey}` FOREIGN KEY (`$cKey`) REFERENCES `$relTable`(`id`) ON DELETE SET NULL";
                            }
                            break;
                        case 'ENUM':
                            $optsStr = $col['enum_options'] ?? '';
                            $enumValues = array_map('trim', explode(',', $optsStr));
                            $sqlValues = "'" . implode("','", array_map('addslashes', $enumValues)) . "'";
                            $sql .= "  `$cKey` ENUM($sqlValues) NOT NULL $comment,\n";
                            break;
                        default: // VARCHAR(255)
                            $sql .= "  `$cKey` VARCHAR(255) NOT NULL DEFAULT '' $comment,\n"; break;
                    }
                }

                $sql .= "  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP";
                if (!empty($fkSql)) {
                    $sql .= ",\n" . implode(",\n", $fkSql);
                }
                $sql .= "\n) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";

                $pdo->exec($sql);
            } catch (Exception $e) {
                redirectWith(BASE_URL . '/forge/create', "Erreur SQL : " . $e->getMessage(), 'danger');
            }
        }

        // =====================================================
        // PHASE 2 : Génération des fichiers PHP
        // =====================================================
        $controllerName = ucfirst(strtolower($entity)) . 'Controller';
        $entityLower    = strtolower($entity);

        // --- Analyse des colonnes pour le contrôleur ---
        $colsMappingCode    = "";
        $storeDataCode      = "";
        $fetchRelationsCode = "";
        $joinCode           = "";
        $selectFields       = "$tableName.*";
        $hasUpload          = false;
        $uploadCode         = "";

        foreach ($cols as $col) {
            $cKey   = preg_replace('/[^a-z0-9_]/i', '', $col['name']);
            $cLabel = htmlspecialchars($col['label'] ?? $cKey);
            $cType  = $col['type'];

            if ($cType === 'RELATION') {
                $relTable = $col['rel_table'] ?? 'table';
                $relLabel = $col['rel_label'] ?? 'name';
                
                // Gestion de la concaténation (ex: nom,prenom)
                $keys = explode(',', $relLabel);
                $concatSql = [];
                foreach ($keys as $k) {
                    $k = trim($k);
                    $concatSql[] = "COALESCE(`{$relTable}`.`$k`, '')";
                }
                $concatField = (count($concatSql) > 1) 
                    ? "CONCAT_WS(' ', " . implode(', ', $concatSql) . ")" 
                    : "`{$relTable}`.`" . trim($keys[0]) . "`";

                $relAlias = $cKey . '_label'; 
                $selectFields .= ", $concatField AS {$relAlias}";
                $joinCode .= "                 LEFT JOIN `{$relTable}` ON `{$tableName}`.`{$cKey}` = `{$relTable}`.`id`\n";
                $colsMappingCode .= "                '$relAlias' => '$cLabel',\n";
                $fetchRelationsCode .= "        \$data['{$relTable}'] = findAll('{$relTable}');\n";
                $storeDataCode .= "                '$cKey' => (int)(\$_POST['$cKey'] ?? 0),\n";
            } elseif ($cType === 'IMAGE' || $cType === 'FILE') {
                $hasUpload = true;
                $colsMappingCode .= "                '$cKey' => '$cLabel',\n";
                $uploadCode .= "            if (isset(\$_FILES['$cKey']) && \$_FILES['$cKey']['error'] === 0) {\n";
                $uploadCode .= "                \$uploadedFile = uploadFile(\$_FILES['$cKey'], '$entityLower');\n";
                $uploadCode .= "                if (\$uploadedFile) \$formData['$cKey'] = \$uploadedFile;\n";
                $uploadCode .= "            }\n";
                $storeDataCode .= "                '$cKey' => '',\n"; // sera remplacé par upload
            } elseif ($cType === 'BOOL') {
                $colsMappingCode .= "                '$cKey' => '$cLabel',\n";
                $storeDataCode   .= "                '$cKey' => isset(\$_POST['$cKey']) ? 1 : 0,\n";
            } elseif ($cType === 'PRICE' || $cType === 'INT') {
                $colsMappingCode .= "                '$cKey' => '$cLabel',\n";
                $storeDataCode   .= "                '$cKey' => (float)(\$_POST['$cKey'] ?? 0),\n";
            } elseif ($cType === 'ENUM') {
                $colsMappingCode .= "                '$cKey' => '$cLabel',\n";
                $storeDataCode   .= "                '$cKey' => trim(\$_POST['$cKey'] ?? ''),\n";
            } else {
                $colsMappingCode .= "                '$cKey' => '$cLabel',\n";
                $storeDataCode   .= "                '$cKey' => trim(\$_POST['$cKey'] ?? ''),\n";
            }
        }

        $formEnctype = $hasUpload ? 'enctype="multipart/form-data"' : '';

        // --- Template Contrôleur ---
        $controllerTpl = "<?php
class $controllerName extends Controller {

    public function index() {
        global \$pdo;
        \$items = \$pdo->query(\"SELECT $selectFields FROM `$tableName`
$joinCode                 ORDER BY `$tableName`.`id` DESC\")->fetchAll();

        \$data = [
            'title'   => 'Gestion $entity',
            'items'   => \$items,
            'columns' => [
$colsMappingCode            ]
        ];
$fetchRelationsCode
        \$this->view('$entityLower/index', \$data);
    }

    public function add() {
        if (\$_SERVER['REQUEST_METHOD'] === 'POST') {
            \$formData = [
$storeDataCode            ];
$uploadCode
            if (create('$tableName', \$formData)) {
                redirectWith(BASE_URL . '/$entityLower', '$entity ajouté avec succès.', 'success');
            }
            redirectWith(BASE_URL . '/$entityLower', 'Erreur lors de l\\'ajout.', 'danger');
        }
    }

    public function edit(\$id) {
        if (\$_SERVER['REQUEST_METHOD'] === 'POST') {
            \$formData = [
$storeDataCode            ];
$uploadCode
            if (update('$tableName', \$id, \$formData)) {
                redirectWith(BASE_URL . '/$entityLower', '$entity modifié avec succès.', 'success');
            }
        }
        \$item = findById('$tableName', \$id);
        if (!\$item) redirectWith(BASE_URL . '/$entityLower', 'Enregistrement introuvable.', 'danger');

        \$data = ['title' => 'Modifier $entity', 'item' => \$item];
$fetchRelationsCode
        \$this->view('$entityLower/edit', \$data);
    }

    public function delete(\$id) {
        delete('$tableName', \$id);
        redirectWith(BASE_URL . '/$entityLower', '$entity supprimé.', 'success');
    }
}
";

        // --- Templates des vues ---
        $inputsHtml    = $this->buildFormInputs($cols, 'add');
        $editInputsHtml = $this->buildFormInputs($cols, 'edit');

        $indexTpl = "<?php require_once APPROOT . '/views/inc/header.php'; ?>
<div class=\"container py-4\">
    <div class=\"d-flex justify-content-between align-items-center mb-4\">
        <h1 class=\"fw-bold h3 mb-0\"><?php echo \$data['title']; ?></h1>
        <button class=\"btn btn-primary\" data-bs-toggle=\"modal\" data-bs-target=\"#addModal\">
            <i class=\"bi bi-plus-lg me-1\"></i>Ajouter
        </button>
    </div>
    <?php renderTable(\$data['items'], \$data['columns'], true, '$entityLower'); ?>
</div>

<!-- Modal Ajout -->
<div class=\"modal fade\" id=\"addModal\" tabindex=\"-1\">
    <div class=\"modal-dialog modal-dialog-centered\">
        <div class=\"modal-content border-0 shadow\">
            <div class=\"modal-header\">
                <h5 class=\"modal-title fw-bold\">Nouveau $entity</h5>
                <button type=\"button\" class=\"btn-close\" data-bs-dismiss=\"modal\"></button>
            </div>
            <form action=\"<?php echo BASE_URL; ?>/$entityLower/add\" method=\"POST\" $formEnctype>
                <div class=\"modal-body p-4\">
$inputsHtml                </div>
                <div class=\"modal-footer\">
                    <button type=\"button\" class=\"btn btn-light\" data-bs-dismiss=\"modal\">Annuler</button>
                    <button type=\"submit\" class=\"btn btn-primary\">Enregistrer</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php require_once APPROOT . '/views/inc/footer.php'; ?>";

        $editTpl = "<?php require_once APPROOT . '/views/inc/header.php'; ?>
<div class=\"container py-4\">
    <div class=\"row justify-content-center\">
        <div class=\"col-lg-7\">
            <div class=\"card border-0 shadow-sm p-4\">
                <div class=\"d-flex justify-content-between align-items-center mb-4\">
                    <h1 class=\"h4 fw-bold mb-0\"><?php echo \$data['title']; ?></h1>
                    <a href=\"<?php echo BASE_URL; ?>/$entityLower\" class=\"btn btn-sm btn-outline-secondary\">Retour</a>
                </div>
                <form action=\"<?php echo BASE_URL; ?>/$entityLower/edit/<?php echo \$data['item']['id']; ?>\" method=\"POST\" $formEnctype>
$editInputsHtml                    <div class=\"d-grid mt-3\">
                        <button type=\"submit\" class=\"btn btn-primary\">Enregistrer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php require_once APPROOT . '/views/inc/footer.php'; ?>";

        // --- Écriture des fichiers ---
        $controllerPath = APPROOT . '/controllers/' . $controllerName . '.php';
        $viewDir        = APPROOT . '/views/' . $entityLower;

        if (!is_dir($viewDir)) mkdir($viewDir, 0777, true);

        file_put_contents($controllerPath, $controllerTpl);
        file_put_contents($viewDir . '/index.php', $indexTpl);
        file_put_contents($viewDir . '/edit.php', $editTpl);

        // --- Mise à jour du menu dynamique ---
        $menuFile = dirname(APPROOT) . '/config/menu.php';
        if (file_exists($menuFile)) {
            $currentMenu = include($menuFile);
            $foundIndex = -1;
            foreach ($currentMenu as $idx => $m) {
                if ($m['route'] === $entityLower) { $foundIndex = $idx; break; }
            }
            
            $newEntry = [
                'label' => $rawEntity,
                'route' => $entityLower,
                'icon'  => 'grid'
            ];

            if ($foundIndex !== -1) {
                $currentMenu[$foundIndex] = $newEntry; // Mise à jour du label
            } else {
                $currentMenu[] = $newEntry;
            }
            
            $menuContent = "<?php\nreturn " . var_export($currentMenu, true) . ";\n";
            file_put_contents($menuFile, $menuContent);
        }

        unset($_SESSION['forge_sticky']);
        redirectWith(BASE_URL . '/forge/dashboard', "Module '$entity' généré ! Accédez à /$entityLower", 'success');
    }

    /**
     * Parcourir les données d'une table
     */
    public function browse($tableName = null) {
        global $pdo;
        if (!$tableName) redirect(BASE_URL . '/forge/dashboard');

        $rows    = [];
        $columns = [];
        try {
            $stmt  = $pdo->query("SELECT * FROM `$tableName` ORDER BY id DESC LIMIT 100");
            $rows  = $stmt->fetchAll();
            if (!empty($rows)) $columns = array_keys($rows[0]);
        } catch (Exception $e) {}

        $this->view('forge/browse', [
            'title'     => "Table : $tableName",
            'rows'      => $rows,
            'columns'   => $columns,
            'tableName' => $tableName
        ]);
    }

    /**
     * Console SQL directe
     */
    public function sql() {
        global $pdo;
        $results    = null;
        $error      = null;
        $lastQuery  = $_POST['query'] ?? '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($lastQuery)) {
            try {
                $stmt = $pdo->query($lastQuery);
                $results = $stmt ? $stmt->fetchAll() : [];
            } catch (Exception $e) {
                $error = $e->getMessage();
            }
        }

        $this->view('forge/sql', [
            'title'      => 'Console SQL',
            'results'    => $results,
            'error'      => $error,
            'last_query' => $lastQuery
        ]);
    }

    /**
     * Vider une table (TRUNCATE)
     */
    public function truncate($name) {
        global $pdo;
        $pdo->exec("TRUNCATE TABLE `$name`");
        redirectWith(BASE_URL . '/forge/dashboard', "Table '$name' vidée.", 'warning');
    }

    /**
     * Retourne les colonnes d'une table en JSON (AJAX)
     */
    public function getTableColumns($tableName = null) {
        if (!$tableName) { echo json_encode([]); exit; }
        global $pdo;
        try {
            $stmt = $pdo->query("DESCRIBE `$tableName` ");
            $cols = $stmt->fetchAll(PDO::FETCH_COLUMN);
            header('Content-Type: application/json');
            echo json_encode($cols);
        } catch (Exception $e) {
            echo json_encode([]);
        }
        exit();
    }

    /**
     * Voir la structure d'une table
     */
    public function structure($tableName) {
        global $pdo;
        if (!$tableName) redirectWith(BASE_URL . '/forge/dashboard', 'Nom de table invalide.', 'danger');

        $existingTables = [];
        try {
            $stmt = $pdo->query("SHOW TABLES");
            $existingTables = $stmt->fetchAll(PDO::FETCH_COLUMN);

            $stmt = $pdo->query("SHOW FULL COLUMNS FROM `$tableName` ");
            $cols = $stmt->fetchAll();
        } catch (Exception $e) {
            redirectWith(BASE_URL . '/forge/dashboard', 'Erreur SQL : ' . $e->getMessage(), 'danger');
        }

        $this->view('forge/structure', [
            'title'     => 'Structure : ' . $tableName,
            'tableName' => $tableName,
            'columns'   => $cols,
            'tables'    => $existingTables
        ]);
    }

    /**
     * Appliquer un ALTER TABLE (Ajouter ou Supprimer)
     */
    public function alter($tableName) {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . '/forge/dashboard');
        global $pdo;

        $action = $_POST['action'] ?? '';
        $sql    = "";

        try {
            if ($action === 'add') {
                $cKey   = preg_replace('/[^a-z0-9_]/i', '', $_POST['name'] ?? '');
                $cType  = $_POST['type'] ?? 'VARCHAR(255)';
                $cLabel = $_POST['label'] ?? $cKey;
                $comment = " COMMENT " . $pdo->quote($cLabel);

                if (empty($cKey)) throw new Exception("Nom de colonne invalide.");

                $sql = "ALTER TABLE `$tableName` ADD `$cKey` ";
                switch ($cType) {
                    case 'BIGINT':   $sql .= "BIGINT NOT NULL DEFAULT 0"; break;
                    case 'INT':      $sql .= "INT NOT NULL DEFAULT 0"; break;
                    case 'TEXT':     $sql .= "TEXT NULL"; break;
                    case 'DATE':     $sql .= "DATE NULL"; break;
                    case 'DATETIME': $sql .= "DATETIME NULL"; break;
                    case 'BOOL':     $sql .= "TINYINT(1) NOT NULL DEFAULT 0"; break;
                    case 'PRICE':    $sql .= "DECIMAL(10,2) NOT NULL DEFAULT 0"; break;
                    case 'RELATION':
                        $relTable = $_POST['rel_table'] ?? '';
                        $relLabel = $_POST['rel_label'] ?? 'name';
                        $sql .= "INT NULL";
                        if (!empty($relTable)) {
                            // On enrichit le commentaire avec les métadonnées de la relation
                            $comment = "COMMENT " . $pdo->quote($cLabel . "|RELATION:" . $relTable . ":" . $relLabel);
                            $fkName = "fk_" . rtrim($tableName, 's') . "_" . $cKey . "_" . time();
                            $pdo->exec($sql . " " . $comment);
                            $pdo->exec("ALTER TABLE `$tableName` ADD CONSTRAINT `$fkName` FOREIGN KEY (`$cKey`) REFERENCES `$relTable`(`id`) ON DELETE SET NULL");
                            redirectWith(BASE_URL . "/forge/structure/$tableName", "Relation '$cLabel' vers '$relTable' ($relLabel) ajoutée.", 'success');
                        }
                        break;
                    default:         $sql .= "VARCHAR(255) NOT NULL DEFAULT ''"; break;
                }
                $sql .= " " . $comment;
                $pdo->exec($sql);
                redirectWith(BASE_URL . "/forge/structure/$tableName", "Colonne '$cKey' ajoutée avec le label '$cLabel'.", 'success');

            } elseif ($action === 'drop') {
                $cKey = $_POST['name'] ?? '';
                if (empty($cKey) || $cKey === 'id') throw new Exception("Action impossible.");
                
                // 1. Rechercher si la colonne est utilisée dans une clé étrangère
                $stmt = $pdo->prepare("SELECT CONSTRAINT_NAME FROM INFORMATION_SCHEMA.KEY_COLUMN_USAGE WHERE TABLE_NAME = ? AND COLUMN_NAME = ? AND TABLE_SCHEMA = ? AND REFERENCED_TABLE_NAME IS NOT NULL");
                $stmt->execute([$tableName, $cKey, DB_NAME]);
                $fk = $stmt->fetch();
                if ($fk) {
                    $fkName = $fk['CONSTRAINT_NAME'];
                    $pdo->exec("ALTER TABLE `$tableName` DROP FOREIGN KEY `$fkName` ");
                }

                $sql = "ALTER TABLE `$tableName` DROP COLUMN `$cKey` ";
                $pdo->exec($sql);
                redirectWith(BASE_URL . "/forge/structure/$tableName", "❌ Colonne '$cKey' supprimée (et sa contrainte si elle existait).", 'warning');
            }
        } catch (Exception $e) {
            redirectWith(BASE_URL . "/forge/structure/$tableName", "Erreur SQL : " . $e->getMessage(), 'danger');
        }
    }

    /**
     * Supprimer une table (DROP)
     */
    public function drop($name) {
        global $pdo;
        $pdo->exec("DROP TABLE IF EXISTS `$name`");
        redirectWith(BASE_URL . '/forge/dashboard', "Table '$name' supprimée.", 'danger');
    }

    /**
     * Construire les champs HTML d'un formulaire
     */
    private function buildFormInputs($cols, $mode = 'add') {
        $html = '';
        foreach ($cols as $col) {
            $cKey   = preg_replace('/[^a-z0-9_]/i', '', $col['name']);
            $cLabel = htmlspecialchars($col['label'] ?? $cKey);
            $cType  = $col['type'];
            $val    = ($mode === 'edit') ? "<?php echo htmlspecialchars(\$data['item']['$cKey'] ?? ''); ?>" : '';

            switch ($cType) {
                case 'TEXT':
                    $html .= "                    <div class=\"mb-3\">\n";
                    $html .= "                        <label class=\"form-label fw-bold small\">$cLabel</label>\n";
                    $html .= "                        <textarea name=\"$cKey\" class=\"form-control\" rows=\"3\">$val</textarea>\n";
                    $html .= "                    </div>\n";
                    break;
                case 'BOOL':
                    $checked = ($mode === 'edit') ? "<?php echo (\$data['item']['$cKey'] ? 'checked' : ''); ?>" : '';
                    $html .= "                    <div class=\"mb-3 form-check form-switch\">\n";
                    $html .= "                        <input type=\"checkbox\" name=\"$cKey\" id=\"$cKey\" class=\"form-check-input\" $checked>\n";
                    $html .= "                        <label class=\"form-check-label fw-bold small\" for=\"$cKey\">$cLabel</label>\n";
                    $html .= "                    </div>\n";
                    break;
                case 'RELATION':
                    $relTable = $col['rel_table'] ?? 'table';
                    $relLabel = $col['rel_label'] ?? 'name';
                    $selVal   = ($mode === 'edit') ? "\$data['item']['$cKey']" : "''";
                    $html .= "                    <?php renderSelect('$cKey', '$cLabel', \$data['$relTable'], 'id', '$relLabel', $selVal); ?>\n";
                    break;
                case 'ENUM':
                    $optsStr = $col['enum_options'] ?? '';
                    $optsArray = array_map('trim', explode(',', $optsStr));
                    $enumArrayExport = "['" . implode("', '", array_map('addslashes', $optsArray)) . "']";
                    $selVal   = ($mode === 'edit') ? "\$data['item']['$cKey']" : "''";
                    $html .= "                    <?php renderEnumSelect('$cKey', '$cLabel', $enumArrayExport, $selVal); ?>\n";
                    break;
                case 'IMAGE': case 'FILE':
                    $html .= "                    <div class=\"mb-3\">\n";
                    $html .= "                        <label class=\"form-label fw-bold small\">$cLabel</label>\n";
                    $html .= "                        <input type=\"file\" name=\"$cKey\" class=\"form-control\">\n";
                    if ($mode === 'edit') {
                        $html .= "                        <small class=\"text-muted\">Actuel : <?php echo \$data['item']['$cKey'] ?? 'Aucun'; ?></small>\n";
                    }
                    $html .= "                    </div>\n";
                    break;
                case 'DATE':
                    $html .= "                    <div class=\"mb-3\">\n";
                    $html .= "                        <label class=\"form-label fw-bold small\">$cLabel</label>\n";
                    $html .= "                        <input type=\"date\" name=\"$cKey\" class=\"form-control\" value=\"$val\">\n";
                    $html .= "                    </div>\n";
                    break;
                case 'PRICE': case 'INT':
                    $html .= "                    <div class=\"mb-3\">\n";
                    $html .= "                        <label class=\"form-label fw-bold small\">$cLabel</label>\n";
                    $html .= "                        <input type=\"number\" step=\"any\" name=\"$cKey\" class=\"form-control\" value=\"$val\">\n";
                    $html .= "                    </div>\n";
                    break;
                default:
                    $html .= "                    <div class=\"mb-3\">\n";
                    $html .= "                        <label class=\"form-label fw-bold small\">$cLabel</label>\n";
                    $html .= "                        <input type=\"text\" name=\"$cKey\" class=\"form-control\" value=\"$val\">\n";
                    $html .= "                    </div>\n";
                    break;
            }
        }
        return $html;
    }

    /**
     * Enregistrer les paramètres d'authentification
     */
    public function saveAuthSettings() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') return;
        
        $authActive = isset($_POST['auth_required']) ? 'true' : 'false';
        $authTable  = trim($_POST['auth_table'] ?? 'users');
        $authEmail  = trim($_POST['auth_email'] ?? 'email');
        $authPass   = trim($_POST['auth_pass'] ?? 'password');

        $configFile = dirname(APPROOT) . '/config/config.php';
        $content    = file_get_contents($configFile);

        // Remplacement dynamique des define
        $content = preg_replace("/define\('AUTH_REQUIRED', (true|false)\);/", "define('AUTH_REQUIRED', $authActive);", $content);
        $content = preg_replace("/define\('AUTH_TABLE', '.*'\);/", "define('AUTH_TABLE', '$authTable');", $content);
        $content = preg_replace("/define\('AUTH_EMAIL_COL', '.*'\);/", "define('AUTH_EMAIL_COL', '$authEmail');", $content);
        $content = preg_replace("/define\('AUTH_PASS_COL', '.*'\);/", "define('AUTH_PASS_COL', '$authPass');", $content);

        file_put_contents($configFile, $content);
        redirectWith(BASE_URL . '/forge/dashboard', "Paramètres d'authentification mis à jour.", 'success');
    }

    /**
     * Formulaire Web pour créer un nouveau projet
     */
    public function newProject() {
        $this->view('forge/new_project', ['title' => 'Initialiser un nouveau projet']);
    }

    /**
     * Traitement de la création de projet (clonage) via Web
     */
    public function processNewProject() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') redirect(BASE_URL . '/forge/dashboard');

        $projectName = preg_replace('/[^a-z0-9_-]/i', '-', trim($_POST['project_name'] ?? 'nouveau-projet'));
        $appName     = trim($_POST['app_name'] ?? 'Mon Application');
        $dbName      = preg_replace('/[^a-z0-9_]/i', '_', trim($_POST['db_name'] ?? 'ma_base'));
        $authReq     = isset($_POST['auth_required']) ? 'true' : 'false';

        // Chemin cible : un niveau au dessus du dossier actuel
        $sourceDir = dirname(APPROOT);
        $targetDir = dirname($sourceDir) . DIRECTORY_SEPARATOR . $projectName;

        if (is_dir($targetDir)) {
            redirectWith(BASE_URL . '/forge/newProject', "Le dossier '$projectName' existe déjà.", 'danger');
        }

        @mkdir($targetDir, 0777, true);
        if (!is_dir($targetDir)) {
            redirectWith(BASE_URL . '/forge/newProject', "Impossible de créer le dossier cible. Vérifiez les permissions.", 'danger');
        }

        // Copie récursive (exclu git, gemini, etc)
        $exclude = ['.git', '.gemini', 'tmp', 'DocsController.php', 'docs', 'cena', '.vscode'];
        $this->recursiveCopy($sourceDir, $targetDir, $exclude);

        // Mise à jour du config.php dans la cible
        $targetConfig = $targetDir . '/config/config.php';
        if (file_exists($targetConfig)) {
            $content = file_get_contents($targetConfig);
            $content = preg_replace("/define\('APP_NAME', '.*'\);/", "define('APP_NAME', '$appName');", $content);
            $content = preg_replace("/define\('DB_NAME', '.*'\);/", "define('DB_NAME', '$dbName');", $content);
            $content = preg_replace("/define\('AUTH_REQUIRED', (true|false)\);/", "define('AUTH_REQUIRED', $authReq);", $content);
            $content = preg_replace("/define\('IS_GENERATOR', (true|false)\);/", "define('IS_GENERATOR', false);", $content);
            file_put_contents($targetConfig, $content);
        }

        // Tentative de création de la base (Connexion directe sans base au départ)
        try {
            $tempPdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
            $tempPdo->exec("CREATE DATABASE IF NOT EXISTS `$dbName` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        } catch (Exception $e) {}

        redirectWith(BASE_URL . '/forge/dashboard', "Le projet '$appName' a été créé avec succès dans le dossier : $targetDir", 'success');
    }

    private function recursiveCopy($src, $dst, $exclude = []) {
        if (in_array(basename($src), $exclude)) return;
        if (!is_dir($dst)) @mkdir($dst, 0777, true);
        $files = scandir($src);
        foreach ($files as $file) {
            if ($file === '.' || $file === '..') continue;
            if (is_dir($src . '/' . $file)) {
                $this->recursiveCopy($src . '/' . $file, $dst . '/' . $file, $exclude);
            } else {
                copy($src . '/' . $file, $dst . '/' . $file);
            }
        }
    }
}
