<?php

// ============================================================
// ui_helper.php — Composants d'interface Bootstrap 5
// Chargé automatiquement par public/index.php
// ============================================================


// ============================================================
// TABLEAUX DE DONNÉES
// ============================================================

/**
 * Génère un tableau Bootstrap 5 complet à partir d'un jeu de résultats SQL.
 * Détecte automatiquement les images, fichiers, prix, booléens et dates
 * pour les afficher de manière appropriée.
 *
 * @param array  $data     Résultats SQL (tableau de tableaux associatifs)
 * @param array  $columns  Colonnes affichées : ['cle_sql' => 'Label']
 * @param bool   $actions  Afficher les boutons Modifier / Supprimer
 * @param string $entity   Nom de route de l'entité (ex: 'produit')
 */
function renderTable(array $data, array $columns, bool $actions = true, string $entity = ''): void {
    if (empty($data)) {
        echo '<div class="text-center py-5 text-muted border rounded-3 bg-white shadow-sm">
                <i class="bi bi-inbox h2 d-block mb-2"></i>
                <p class="mb-0">Aucun enregistrement trouve.</p>
              </div>';
        return;
    }

    $tableId = 'table_' . uniqid();
    $perPage = 10; // Nombre d'éléments par page

    echo '<div id="' . $tableId . '-container" class="paginated-table-container">';
    echo '<div class="card border-0 shadow-sm overflow-hidden"><div class="table-responsive">
          <table id="' . $tableId . '" class="table table-hover align-middle mb-0">
          <thead class="bg-light text-uppercase small text-muted"><tr>';

    foreach ($columns as $label) {
        echo '<th class="px-4 py-3 border-0">' . htmlspecialchars($label) . '</th>';
    }
    if ($actions) echo '<th class="px-4 py-3 border-0 text-end">Actions</th>';
    echo '</tr></thead><tbody class="table-body">';

    foreach ($data as $row) {
        echo '<tr>';
        foreach ($columns as $key => $label) {
            $val = $row[$key] ?? '-';

            // Affichage image (miniature)
            if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', (string)$val)) {
                $src = BASE_URL . '/uploads/' . $entity . '/' . htmlspecialchars($val);
                echo '<td class="px-4"><img src="' . $src . '" class="rounded-2 shadow-sm" style="width:48px;height:48px;object-fit:cover" alt="image"></td>';

            // Affichage fichier (bouton télécharger)
            } elseif (preg_match('/\.(pdf|doc|docx|xlsx|zip)$/i', (string)$val)) {
                $href = BASE_URL . '/uploads/' . $entity . '/' . htmlspecialchars($val);
                echo '<td class="px-4"><a href="' . $href . '" target="_blank" class="btn btn-sm btn-outline-secondary"><i class="bi bi-file-earmark me-1"></i>Voir</a></td>';

            // Identifiant primaire
            } elseif ($key === 'id') {
                echo '<td class="px-4 fw-bold text-primary">' . (int)$val . '</td>';

            // Champ booléen (actif, statut, etc.)
            } elseif (in_array((string)$val, ['0','1']) && preg_match('/actif|active|status|enable|visible|publie|bool/i', $key)) {
                $badge = $val ? 'bg-success' : 'bg-secondary';
                $text  = $val ? 'Oui' : 'Non';
                echo '<td class="px-4"><span class="badge ' . $badge . '">' . $text . '</span></td>';

            // Champ prix / montant
            } elseif (is_numeric($val) && preg_match('/prix|price|montant|tarif|cout|salaire/i', $key)) {
                echo '<td class="px-4"><span class="badge bg-success-subtle text-success border border-success-subtle px-2 fw-bold">' . formatPrice((float)$val) . '</span></td>';

            // Champ date/datetime SQL
            } elseif (preg_match('/^\d{4}-\d{2}-\d{2}/', (string)$val) && preg_match('/date|time|created|updated|naissance/i', $key)) {
                $format = str_contains((string)$val, ':') ? 'd/m/Y H:i' : 'd/m/Y';
                echo '<td class="px-4 text-muted small">' . formatDate((string)$val, $format) . '</td>';

            // Texte standard (tronqué à 60 caractères)
            } else {
                echo '<td class="px-4">' . htmlspecialchars(truncate((string)$val, 60)) . '</td>';
            }
        }

        if ($actions) {
            $id = $row['id'] ?? 0;
            echo '<td class="px-4 text-end">
                    <div class="btn-group btn-group-sm">
                        <a href="' . BASE_URL . '/' . $entity . '/edit/' . $id . '" class="btn btn-outline-secondary border-0" title="Modifier"><i class="bi bi-pencil-square"></i></a>
                        <a href="' . BASE_URL . '/' . $entity . '/delete/' . $id . '" class="btn btn-outline-danger border-0" title="Supprimer" onclick="return confirm(\'Confirmer la suppression ?\')"><i class="bi bi-trash3"></i></a>
                    </div>
                  </td>';
        }
        echo '</tr>';
    }
    echo '</tbody></table></div></div>';

    // Affichage des contrôles de pagination JS si nécessaire
    if (count($data) > $perPage) {
        echo '<div id="' . $tableId . '-pagination" class="d-flex justify-content-between align-items-center mt-3 px-2">
                <div class="small text-muted">Affiche <span class="fw-bold count-info"></span> sur ' . count($data) . '</div>
                <nav><ul class="pagination pagination-sm mb-0"></ul></nav>
              </div>';

        echo '<script>
        (function() {
            const tableId = "' . $tableId . '";
            const perPage = ' . $perPage . ';
            const container = document.getElementById(tableId + "-container");
            const tbody = container.querySelector(".table-body");
            const rows = Array.from(tbody.querySelectorAll("tr"));
            const paginationUl = container.querySelector(".pagination");
            const countInfo = container.querySelector(".count-info");
            const totalPages = Math.ceil(rows.length / perPage);
            let currentPage = 1;

            function showPage(page) {
                currentPage = page;
                const start = (page - 1) * perPage;
                const end = start + perPage;
                
                rows.forEach((row, i) => {
                    row.style.display = (i >= start && i < end) ? "" : "none";
                });

                countInfo.textContent = (start + 1) + "-" + Math.min(end, rows.length);
                renderControls();
            }

            function renderControls() {
                paginationUl.innerHTML = "";
                for (let i = 1; i <= totalPages; i++) {
                    const li = document.createElement("li");
                    li.className = "page-item " + (i === currentPage ? "active" : "");
                    li.innerHTML = `<button class="page-link border-0 shadow-none bg-transparent ${i===currentPage ? "bg-primary text-white" : "text-dark"}" onclick="">${i}</button>`;
                    li.querySelector("button").onclick = (e) => { e.preventDefault(); showPage(i); };
                    paginationUl.appendChild(li);
                }
            }

            showPage(1);
        })();
        </script>';
    }
    echo '</div>'; // Fermeture container
}


// ============================================================
// CHAMPS DE FORMULAIRE
// ============================================================

/**
 * Génère un champ de saisie HTML (input) avec son label.
 * Prend en charge tous les types HTML : text, email, password, number, date, tel, url, etc.
 *
 * @param string $name        Attribut name du champ
 * @param string $label       Libellé affiché au-dessus du champ
 * @param string $type        Type HTML du champ (text par défaut)
 * @param mixed  $value       Valeur pré-remplie (vide par défaut)
 * @param bool   $required    Rend le champ obligatoire
 * @param string $placeholder Texte indicatif dans le champ vide
 * @param string $help        Texte d'aide affiché sous le champ
 */
function renderInput(string $name, string $label, string $type = 'text', mixed $value = '', bool $required = false, string $placeholder = '', string $help = ''): void {
    $req = $required ? ' required' : '';
    $ph  = $placeholder ? ' placeholder="' . htmlspecialchars($placeholder) . '"' : '';
    echo '<div class="mb-3">
            <label for="' . $name . '" class="form-label fw-bold small">'
                . htmlspecialchars($label)
                . ($required ? ' <span class="text-danger">*</span>' : '')
            . '</label>
            <input type="' . $type . '" name="' . $name . '" id="' . $name . '" class="form-control" value="' . htmlspecialchars((string)$value) . '"' . $req . $ph . '>';
    if ($help) echo '<div class="form-text">' . htmlspecialchars($help) . '</div>';
    echo '</div>';
}

/**
 * Génère une zone de texte multiligne (textarea) avec son label.
 *
 * @param string $name     Attribut name
 * @param string $label    Libellé
 * @param mixed  $value    Contenu pré-rempli
 * @param int    $rows     Nombre de lignes visibles
 * @param bool   $required Champ obligatoire
 */
function renderTextarea(string $name, string $label, mixed $value = '', int $rows = 4, bool $required = false): void {
    $req = $required ? ' required' : '';
    echo '<div class="mb-3">
            <label for="' . $name . '" class="form-label fw-bold small">'
                . htmlspecialchars($label)
                . ($required ? ' <span class="text-danger">*</span>' : '')
            . '</label>
            <textarea name="' . $name . '" id="' . $name . '" class="form-control" rows="' . $rows . '"' . $req . '>'
                . htmlspecialchars((string)$value)
            . '</textarea>
          </div>';
}

/**
 * Génère une liste déroulante (select) pour les relations ou listes statiques.
 *
 * @param string $name      Attribut name
 * @param string $label     Libellé
 * @param array  $options   Tableau d'options (tableau de tableaux associatifs)
 * @param string $valueKey  Clé du champ valeur dans chaque option (ex: 'id')
 * @param string $labelKey  Clé du champ texte dans chaque option (ex: 'nom')
 * @param mixed  $selected  Valeur actuellement sélectionnée
 * @param bool   $required  Champ obligatoire
 */
function renderSelect(string $name, string $label, array $options = [], string $valueKey = 'id', string $labelKey = 'nom', mixed $selected = '', bool $required = false): void {
    $req = $required ? ' required' : '';
    echo '<div class="mb-3">
            <label for="' . $name . '" class="form-label fw-bold small">'
                . htmlspecialchars($label)
                . ($required ? ' <span class="text-danger">*</span>' : '')
            . '</label>
            <select name="' . $name . '" id="' . $name . '" class="form-select"' . $req . '>
            <option value="">-- Selectionner --</option>';
    
    // Support de la concaténation multiple (ex: "nom,prenom")
    $keys = explode(',', $labelKey);

    foreach ($options as $option) {
        $val = $option[$valueKey] ?? '';
        
        $lblParts = [];
        foreach ($keys as $k) {
            $k = trim($k);
            if (isset($option[$k])) $lblParts[] = $option[$k];
        }
        $lbl = implode(' ', $lblParts);

        if (empty($lbl)) $lbl = $val;

        $sel = ((string)$val === (string)$selected) ? ' selected' : '';
        echo '<option value="' . htmlspecialchars((string)$val) . '"' . $sel . '>' . htmlspecialchars((string)$lbl) . '</option>';
    }
    echo '</select></div>';
}

/**
 * Génère une liste déroulante (select) spécifique pour les types ENUM.
 *
 * @param string $name      Attribut name
 * @param string $label     Libellé
 * @param array  $options   Tableau simple de valeurs (ex: ['Draft', 'Published'])
 * @param mixed  $selected  Valeur actuellement sélectionnée
 * @param bool   $required  Champ obligatoire
 */
function renderEnumSelect(string $name, string $label, array $options = [], mixed $selected = '', bool $required = false): void {
    $formattedOptions = [];
    foreach ($options as $opt) {
        $formattedOptions[] = ['id' => $opt, 'label' => $opt];
    }
    renderSelect($name, $label, $formattedOptions, 'id', 'label', $selected, $required);
}

/**
 * Génère un interrupteur on/off (switch Bootstrap).
 *
 * @param string $name    Attribut name
 * @param string $label   Libellé
 * @param bool   $checked Etat initial coché ou non
 */
function renderSwitch(string $name, string $label, bool $checked = false): void {
    echo '<div class="mb-3 form-check form-switch">
            <input class="form-check-input" type="checkbox" name="' . $name . '" id="' . $name . '" value="1"' . ($checked ? ' checked' : '') . '>
            <label class="form-check-label fw-bold small" for="' . $name . '">' . htmlspecialchars($label) . '</label>
          </div>';
}

/**
 * Génère un champ d'upload de fichier.
 * Affiche une miniature si le fichier actuel est une image, sinon son nom.
 *
 * @param string $name    Attribut name
 * @param string $label   Libellé
 * @param string $current Nom du fichier actuel (pour l'édition)
 * @param string $entity  Entité pour construire l'URL de visualisation
 */
function renderFileInput(string $name, string $label, string $current = '', string $entity = ''): void {
    echo '<div class="mb-3">
            <label for="' . $name . '" class="form-label fw-bold small">' . htmlspecialchars($label) . '</label>
            <input type="file" name="' . $name . '" id="' . $name . '" class="form-control">';
    if ($current) {
        if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $current)) {
            echo '<div class="mt-2"><img src="' . BASE_URL . '/uploads/' . $entity . '/' . htmlspecialchars($current) . '" class="img-thumbnail" style="max-height:80px" alt="aperçu"></div>';
        } else {
            echo '<div class="form-text">Fichier actuel : <strong>' . htmlspecialchars($current) . '</strong></div>';
        }
    }
    echo '</div>';
}

/**
 * Génère un groupe de cases à cocher (checkboxes multiples).
 *
 * @param string $name      Nom du tableau transmis (ex: "categories" => categories[])
 * @param string $label     Libellé du groupe
 * @param array  $options   Options disponibles
 * @param array  $selected  Valeurs déjà cochées
 * @param string $valueKey  Clé valeur dans chaque option
 * @param string $labelKey  Clé label dans chaque option
 */
function renderCheckboxes(string $name, string $label, array $options, array $selected = [], string $valueKey = 'id', string $labelKey = 'nom'): void {
    echo '<div class="mb-3">
            <label class="form-label fw-bold small">' . htmlspecialchars($label) . '</label>
            <div class="border rounded-2 p-3">';
    foreach ($options as $option) {
        $val     = $option[$valueKey] ?? '';
        $lbl     = $option[$labelKey] ?? '';
        $checked = in_array($val, $selected) ? ' checked' : '';
        echo '<div class="form-check">
                <input class="form-check-input" type="checkbox" name="' . $name . '[]" value="' . htmlspecialchars($val) . '" id="' . $name . '_' . $val . '"' . $checked . '>
                <label class="form-check-label" for="' . $name . '_' . $val . '">' . htmlspecialchars($lbl) . '</label>
              </div>';
    }
    echo '</div></div>';
}

/**
 * Génère un groupe de boutons radio.
 *
 * @param string $name      Attribut name partagé
 * @param string $label     Libellé du groupe
 * @param array  $options   Tableau associatif ['valeur' => 'Label']
 * @param mixed  $selected  Valeur actuellement sélectionnée
 */
function renderRadios(string $name, string $label, array $options, mixed $selected = ''): void {
    echo '<div class="mb-3">
            <label class="form-label fw-bold small">' . htmlspecialchars($label) . '</label>
            <div>';
    foreach ($options as $val => $lbl) {
        $checked = ((string)$val === (string)$selected) ? ' checked' : '';
        echo '<div class="form-check form-check-inline">
                <input class="form-check-input" type="radio" name="' . $name . '" id="' . $name . '_' . $val . '" value="' . htmlspecialchars($val) . '"' . $checked . '>
                <label class="form-check-label" for="' . $name . '_' . $val . '">' . htmlspecialchars($lbl) . '</label>
              </div>';
    }
    echo '</div></div>';
}


// ============================================================
// COMPOSANTS D'AFFICHAGE
// ============================================================

/**
 * Affiche une alerte Bootstrap avec un message.
 *
 * @param string $message   Texte du message
 * @param string $type      Couleur Bootstrap : success | danger | warning | info
 * @param bool   $closeable Afficher le bouton de fermeture
 */
function renderAlert(string $message, string $type = 'info', bool $closeable = true): void {
    $btn = $closeable ? '<button type="button" class="btn-close" data-bs-dismiss="alert"></button>' : '';
    echo '<div class="alert alert-' . $type . ' alert-dismissible border-0 shadow-sm fade show" role="alert">'
        . htmlspecialchars($message) . $btn
        . '</div>';
}

/**
 * Affiche un badge Bootstrap coloré.
 *
 * @param string $text  Contenu du badge
 * @param string $color Couleur Bootstrap (primary, success, danger, warning, info, secondary)
 */
function renderBadge(string $text, string $color = 'primary'): void {
    echo '<span class="badge bg-' . $color . '">' . htmlspecialchars($text) . '</span> ';
}

/**
 * Affiche une carte de statistique (utilisée dans les tableaux de bord).
 *
 * @param string $title  Libellé de la statistique
 * @param mixed  $value  Valeur affichée en grand
 * @param string $icon   Nom de l'icône Bootstrap Icons (sans le préfixe "bi-")
 * @param string $color  Couleur Bootstrap (primary, success, danger, warning, info)
 */
function renderStatCard(string $title, mixed $value, string $icon = 'bar-chart', string $color = 'primary'): void {
    echo '<div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-3 p-3 bg-' . $color . ' bg-opacity-10">
                        <i class="bi bi-' . $icon . ' h4 mb-0 text-' . $color . '"></i>
                    </div>
                    <div>
                        <div class="text-muted small">' . htmlspecialchars($title) . '</div>
                        <div class="fw-bold h4 mb-0">' . htmlspecialchars((string)$value) . '</div>
                    </div>
                </div>
            </div>
          </div>';
}

/**
 * Affiche une pagination Bootstrap sur plusieurs pages.
 *
 * @param int    $currentPage  Numéro de la page courante (commence à 1)
 * @param int    $totalPages   Nombre total de pages
 * @param string $baseUrl      URL de base à laquelle est concaténé le numéro de page
 */
function renderPagination(int $currentPage, int $totalPages, string $baseUrl): void {
    if ($totalPages <= 1) return;
    echo '<nav aria-label="Pagination"><ul class="pagination justify-content-center mt-4">';
    echo '<li class="page-item' . ($currentPage <= 1 ? ' disabled' : '') . '">
            <a class="page-link" href="' . $baseUrl . ($currentPage - 1) . '">Precedent</a>
          </li>';
    for ($i = 1; $i <= $totalPages; $i++) {
        echo '<li class="page-item' . ($i === $currentPage ? ' active' : '') . '">
                <a class="page-link" href="' . $baseUrl . $i . '">' . $i . '</a>
              </li>';
    }
    echo '<li class="page-item' . ($currentPage >= $totalPages ? ' disabled' : '') . '">
            <a class="page-link" href="' . $baseUrl . ($currentPage + 1) . '">Suivant</a>
          </li>';
    echo '</ul></nav>';
}

/**
 * Affiche un champ de recherche rapide avec bouton de réinitialisation.
 *
 * @param string $actionUrl  URL de soumission du formulaire
 * @param string $value      Valeur actuelle du champ (pour pré-remplissage)
 * @param string $placeholder Texte indicatif dans le champ vide
 */
function renderSearch(string $actionUrl, string $value = '', string $placeholder = 'Rechercher...'): void {
    echo '<form method="GET" action="' . htmlspecialchars($actionUrl) . '" class="d-flex gap-2 mb-4">
            <input type="text" name="q" value="' . htmlspecialchars($value) . '" class="form-control" placeholder="' . htmlspecialchars($placeholder) . '">
            <button type="submit" class="btn btn-secondary px-4">Rechercher</button>';
    if ($value) {
        echo '<a href="' . htmlspecialchars($actionUrl) . '" class="btn btn-light">Reinitialiser</a>';
    }
    echo '</form>';
}

/**
 * Affiche une carte Bootstrap simple avec titre, contenu et pied optionnel.
 *
 * @param string $title   Titre de la carte
 * @param string $content Corps de la carte (HTML autorisé)
 * @param string $footer  Pied de carte optionnel (HTML autorisé)
 */
function renderCard(string $title, string $content, string $footer = ''): void {
    echo '<div class="card border-0 shadow-sm h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-3">' . htmlspecialchars($title) . '</h5>
                <div>' . $content . '</div>';
    if ($footer) {
        echo '<div class="mt-3 pt-3 border-top">' . $footer . '</div>';
    }
    echo '    </div>
          </div>';
}
