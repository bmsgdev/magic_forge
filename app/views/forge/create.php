<?php require_once APPROOT . '/views/inc/header.php'; ?>

<?php
$s = $data['sticky'] ?? [];
$sEntity = htmlspecialchars($s['entity'] ?? '');
$sTable  = htmlspecialchars($s['table_name'] ?? '');
$sCols   = $s['cols'] ?? [['name'=>'','label'=>'','type'=>'VARCHAR(255)','rel_table'=>'','rel_label'=>'name']];
$tables  = $data['existingTables'] ?? [];

$types = [
    'VARCHAR(255)'  => 'Texte court',
    'TEXT'          => 'Texte long',
    'INT'           => 'Nombre entier',
    'BIGINT'        => 'Entier Long (BigInt)',
    'DECIMAL(10,2)' => 'Prix / Decimal',
    'DATE'          => 'Date (Seule)',
    'DATETIME'      => 'Date et Heure (DateTime)',
    'IMAGE'         => 'Image (upload automatique)',
    'FILE'          => 'Fichier (upload automatique)',
    'BOOL'          => 'Oui / Non',
    'EMAIL'         => 'Email',
    'RELATION'      => 'Relation (cle etrangere)',
    'ENUM'          => 'Liste de choix (Enum)',
];
?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold h3 mb-0">Nouveau Module MVC</h1>
        <a href="<?php echo BASE_URL; ?>/forge" class="btn btn-outline-secondary btn-sm">Retour</a>
    </div>

    <form id="forgeForm" action="<?php echo BASE_URL; ?>/forge/generate" method="POST">
        <div class="row g-4 mb-4">
            <div class="col-md-4">
                <label class="form-label fw-bold">Nom de l'Entite <span class="text-danger">*</span></label>
                <input type="text" name="entity" class="form-control form-control-lg border-primary border-opacity-25" placeholder="Ex: Produit" value="<?php echo $sEntity; ?>" required>
                <div class="form-text small">Utilise pour nommer le controleur (ProduitController) et les vues.</div>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold">Nom de la table MySQL <span class="text-danger">*</span></label>
                <input type="text" name="table_name" class="form-control form-control-lg border-primary border-opacity-25" placeholder="Ex: produits" value="<?php echo $sTable; ?>" required>
                <div class="form-text small">Nom physique en base de donnees (pluriel recommande).</div>
            </div>
            <div class="col-md-4 d-flex align-items-end pb-1">
                <div class="form-check bg-light p-3 rounded-3 border w-100">
                    <input class="form-check-input ms-0 me-2" type="checkbox" name="skip_create" id="skip_create" <?php echo isset($s['skip_create']) ? 'checked' : ''; ?>>
                    <label class="form-check-label fw-bold small" for="skip_create">
                        La table existe deja (ne pas creer)
                    </label>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0 fw-bold">Definition des colonnes</h5>
                <button type="button" onclick="ajouterColonne()" class="btn btn-dark btn-sm">
                    <i class="bi bi-plus-lg me-1"></i>Ajouter une colonne
                </button>
            </div>
            <div class="card-body p-3">
                <div class="row fw-bold small text-muted text-uppercase mb-2 px-2 d-none d-lg-flex">
                    <div class="col-lg-3">Clé SQL</div>
                    <div class="col-lg-3">Label (Affichage)</div>
                    <div class="col-lg-2">Type</div>
                    <div class="col-lg-3">Relation</div>
                    <div class="col-lg-1"></div>
                </div>

                <div id="conteneurColonnes">
                    <?php foreach ($sCols as $i => $col): ?>
                    <div class="column-row row g-2 align-items-center mb-3 border rounded-3 p-3 bg-white shadow-sm border-start border-4 border-primary border-opacity-10">
                        <!-- Poignée de déplacement -->
                        <div class="col-lg-auto d-flex flex-column gap-1 pe-2">
                             <button type="button" class="btn btn-link link-secondary p-0 btn-move-up" title="Monter"><i class="bi bi-chevron-up"></i></button>
                             <button type="button" class="btn btn-link link-secondary p-0 btn-move-down" title="Descendre"><i class="bi bi-chevron-down"></i></button>
                        </div>

                        <div class="col-lg-2">
                            <input type="text" name="cols[<?php echo $i; ?>][name]" class="form-control form-control-sm col-name" placeholder="nom_colonne" value="<?php echo htmlspecialchars($col['name']); ?>" required>
                        </div>
                        <div class="col-lg-3">
                            <input type="text" name="cols[<?php echo $i; ?>][label]" class="form-control form-control-sm col-label" placeholder="Label visible" value="<?php echo htmlspecialchars($col['label'] ?? ''); ?>">
                        </div>
                        <div class="col-lg-2">
                            <select name="cols[<?php echo $i; ?>][type]" class="form-select form-select-sm col-type" onchange="handleTypeChange(this, <?php echo $i; ?>)">
                                <?php foreach ($types as $val => $lbl): ?>
                                    <option value="<?php echo $val; ?>" <?php echo (($col['type'] ?? '') === $val) ? 'selected' : ''; ?>><?php echo $lbl; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-lg-3 rel-block" id="rel-block-<?php echo $i; ?>" style="<?php echo (($col['type'] ?? '') === 'RELATION') ? '' : 'display:none'; ?>">
                            <div class="d-flex flex-column gap-1">
                                <select name="cols[<?php echo $i; ?>][rel_table]" class="form-select form-select-sm col-rel-table" onchange="fetchColumns(this, <?php echo $i; ?>)">
                                    <option value="">-- Table --</option>
                                    <?php foreach ($tables as $t): ?>
                                        <option value="<?php echo $t; ?>" <?php echo (($col['rel_table'] ?? '') === $t) ? 'selected' : ''; ?>><?php echo $t; ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <div id="rel-label-container-<?php echo $i; ?>">
                                    <select name="cols[<?php echo $i; ?>][rel_label][]" id="rel-label-<?php echo $i; ?>" class="form-select form-select-sm col-rel-label" multiple title="Maintenez CTRL pour choisir plusieurs">
                                        <?php 
                                        $lbls = explode(',', $col['rel_label'] ?? 'name');
                                        foreach($lbls as $lb): ?>
                                            <option value="<?php echo htmlspecialchars($lb); ?>" selected><?php echo htmlspecialchars($lb); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                    <div class="text-muted" style="font-size: 0.65rem">Maintenez CTRL pour multi-sélection</div>
                                </div>
                            </div>
                        </div>
                        <!-- Block Enum -->
                        <div class="col-lg-3 enum-block" id="enum-block-<?php echo $i; ?>" style="<?php echo (($col['type'] ?? '') === 'ENUM') ? '' : 'display:none'; ?>">
                            <input type="text" name="cols[<?php echo $i; ?>][enum_options]" class="form-control form-control-sm col-enum-options" placeholder="Options (ex: A,B,C)" value="<?php echo htmlspecialchars($col['enum_options'] ?? ''); ?>">
                            <div class="form-text small" style="font-size: 0.65rem">Séparez par des virgules</div>
                        </div>
                        <div class="col-lg-1 text-end">
                            <button type="button" class="btn btn-outline-danger btn-sm border-0 btn-remove">
                                <i class="bi bi-trash3"></i>
                            </button>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="d-grid mt-4">
            <button type="submit" class="btn btn-primary btn-lg fw-bold shadow">
                Generer le module complet
            </button>
        </div>
    </form>
</div>

<script>
let compteurColonnes = <?php echo count($sCols); ?>;
const BASE_URL = '<?php echo BASE_URL; ?>';
const tablesList = <?php echo json_encode($tables); ?>;
const typeOptions = <?php echo json_encode($types); ?>;

function ajouterColonne() {
    const i    = compteurColonnes++;
    const opts = Object.entries(typeOptions).map(([v, l]) => `<option value="${v}">${l}</option>`).join('');
    const tableOpts = tablesList.map(t => `<option value="${t}">${t}</option>`).join('');
    
    const div  = document.createElement('div');
    div.className = 'column-row row g-2 align-items-center mb-3 border rounded-3 p-3 bg-white shadow-sm border-start border-4 border-primary border-opacity-10';
    div.innerHTML = `
        <div class="col-lg-auto d-flex flex-column gap-1 pe-2">
             <button type="button" class="btn btn-link link-secondary p-0 btn-move-up" title="Monter"><i class="bi bi-chevron-up"></i></button>
             <button type="button" class="btn btn-link link-secondary p-0 btn-move-down" title="Descendre"><i class="bi bi-chevron-down"></i></button>
        </div>
        <div class="col-lg-2">
            <input type="text" name="cols[${i}][name]" class="form-control form-control-sm col-name" placeholder="nom_colonne" required>
        </div>
        <div class="col-lg-3">
            <input type="text" name="cols[${i}][label]" class="form-control form-control-sm col-label" placeholder="Label visible">
        </div>
        <div class="col-lg-2">
            <select name="cols[${i}][type]" class="form-select form-select-sm col-type" onchange="handleTypeChange(this, ${i})">
                ${opts}
            </select>
        </div>
        <div class="col-lg-3 rel-block" id="rel-block-${i}" style="display:none">
            <div class="d-flex flex-column gap-1">
                <select name="cols[${i}][rel_table]" class="form-select form-select-sm col-rel-table" onchange="fetchColumns(this, ${i})">
                    <option value="">-- Table --</option>
                    ${tableOpts}
                </select>
                <div id="rel-label-container-${i}">
                    <select name="cols[${i}][rel_label][]" id="rel-label-${i}" class="form-select form-select-sm col-rel-label" multiple title="Maintenez CTRL pour choisir plusieurs">
                        <option value="name">name</option>
                    </select>
                    <div class="text-muted" style="font-size: 0.65rem">Maintenez CTRL pour multi-sélection</div>
                </div>
            </div>
        </div>
        <div class="col-lg-3 enum-block" id="enum-block-${i}" style="display:none">
            <input type="text" name="cols[${i}][enum_options]" class="form-control form-control-sm col-enum-options" placeholder="Options (ex: A,B,C)">
            <div class="form-text small" style="font-size: 0.65rem">Séparez par des virgules</div>
        </div>
        <div class="col-lg-1 text-end">
            <button type="button" class="btn btn-outline-danger btn-sm border-0 btn-remove">
                <i class="bi bi-trash3"></i>
            </button>
        </div>`;
    document.getElementById('conteneurColonnes').appendChild(div);
    reindexColumns();
}

// Délégation d'événements pour le conteneur
document.getElementById('conteneurColonnes').addEventListener('click', function(e) {
    const btn = e.target.closest('button');
    if (!btn) return;

    const row = btn.closest('.column-row');
    if (btn.classList.contains('btn-remove')) {
        row.remove();
        reindexColumns();
    } else if (btn.classList.contains('btn-move-up')) {
        const prev = row.previousElementSibling;
        if (prev) {
            row.parentNode.insertBefore(row, prev);
            reindexColumns();
        }
    } else if (btn.classList.contains('btn-move-down')) {
        const next = row.nextElementSibling;
        if (next) {
            row.parentNode.insertBefore(next, row);
            reindexColumns();
        }
    }
});

function reindexColumns() {
    const rows = document.querySelectorAll('.column-row');
    rows.forEach((row, index) => {
        row.querySelectorAll('input, select').forEach(el => {
            el.name = el.name.replace(/cols\[\d+\]/, `cols[${index}]`);
        });
        const relBlock = row.querySelector('.rel-block');
        if (relBlock) {
            relBlock.id = `rel-block-${index}`;
            const relLabel = row.querySelector('[id^="rel-label-"]');
            if(relLabel) relLabel.id = `rel-label-${index}`;

            const enumBlock = row.querySelector('.enum-block');
            if (enumBlock) enumBlock.id = `enum-block-${index}`;
            
            const selectType = row.querySelector('.col-type');
            if(selectType) selectType.setAttribute('onchange', `handleTypeChange(this, ${index})`);
        }
    });
}

function handleTypeChange(selectEl, idx) {
    const relBloc = document.getElementById('rel-block-' + idx);
    const enumBloc = document.getElementById('enum-block-' + idx);
    if (relBloc) relBloc.style.display = (selectEl.value === 'RELATION') ? '' : 'none';
    if (enumBloc) enumBloc.style.display = (selectEl.value === 'ENUM') ? '' : 'none';
}

function toggleRelation(selectEl, idx) {
    handleTypeChange(selectEl, idx);
}

async function fetchColumns(selectEl, idx) {
    const tableName = selectEl.value;
    const labelSelect = document.getElementById('rel-label-' + idx);
    if (!tableName || !labelSelect) return;
    
    labelSelect.innerHTML = '<option value="">Chargement...</option>';
    try {
        const response = await fetch(`${BASE_URL}/forge/getTableColumns/${tableName}`);
        const columns  = await response.json();
        labelSelect.innerHTML = '';
        columns.forEach(col => {
            const opt = document.createElement('option');
            opt.value = col;
            opt.textContent = col;
            if (['nom', 'name', 'libelle', 'title', 'prenom', 'label'].includes(col.toLowerCase())) opt.selected = true;
            labelSelect.appendChild(opt);
        });
        labelSelect.multiple = true;
    } catch (e) {
        labelSelect.innerHTML = '<option value="name">name</option>';
    }
}

// Intercepter la soumission pour transformer les tableaux rel_label[] en chaînes à virgules
document.getElementById('forgeForm').addEventListener('submit', function(e) {
    const selects = document.querySelectorAll('select.col-rel-label');
    selects.forEach(sel => {
        const values = Array.from(sel.selectedOptions).map(o => o.value);
        if (values.length > 0) {
            const hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = sel.name.replace('[]', '');
            hidden.value = values.join(',');
            sel.name = 'temp_multiselect_' + Math.random(); // Évite le conflit
            this.appendChild(hidden);
        }
    });
});
</script>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
