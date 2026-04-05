<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold h3 mb-1">Structure : <code><?php echo htmlspecialchars($data['tableName']); ?></code></h1>
            <p class="text-muted small mb-0">Modifier ou ajouter des colonnes a la table.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo BASE_URL; ?>/forge/browse/<?php echo $data['tableName']; ?>" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-eye me-1"></i>Voir Donnees
            </a>
            <a href="<?php echo BASE_URL; ?>/forge" class="btn btn-outline-secondary btn-sm">Retour</a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Liste des colonnes -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm overflow-hidden">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light text-uppercase small text-muted">
                            <tr>
                                <th class="px-4 py-3">Champ</th>
                                <th class="px-3 py-3">Label (UI)</th>
                                <th class="px-3 py-3">Type</th>
                                <th class="px-3 py-3">Clé</th>
                                <th class="px-4 py-3 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($data['columns'] as $col): ?>
                            <tr>
                                <td class="px-4 fw-bold"><?php echo htmlspecialchars($col['Field']); ?></td>
                                <td class="px-3">
                                    <span class="badge bg-light text-primary border border-primary border-opacity-10 px-2">
                                        <?php echo htmlspecialchars($col['Comment'] ?? '-'); ?>
                                    </span>
                                </td>
                                <td class="px-3 small text-muted"><?php echo htmlspecialchars($col['Type']); ?></td>
                                <td class="px-3">
                                    <?php if($col['Key'] === 'PRI'): ?>
                                        <span class="badge bg-warning-subtle text-warning border border-warning-subtle px-2">PRIMARY</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-4 text-end">
                                    <?php if($col['Field'] !== 'id'): ?>
                                        <form action="<?php echo BASE_URL; ?>/forge/alter/<?php echo $data['tableName']; ?>" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette colonne ? Tout son contenu sera perdu !');">
                                            <input type="hidden" name="action" value="drop">
                                            <input type="hidden" name="name" value="<?php echo $col['Field']; ?>">
                                            <button type="submit" class="btn btn-link link-danger p-0 border-0" title="Supprimer la colonne">
                                                <i class="bi bi-trash3"></i>
                                            </button>
                                        </form>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Ajouter une colonne -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm border-start border-4 border-success p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-plus-circle me-2"></i>Ajouter une colonne</h5>
                <form action="<?php echo BASE_URL; ?>/forge/alter/<?php echo $data['tableName']; ?>" method="POST" id="alterForm">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Nom technique (SQL)</label>
                        <input type="text" name="name" class="form-control form-control-sm" placeholder="ex: telephone" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Label d'affichage (UI)</label>
                        <input type="text" name="label" class="form-control form-control-sm" placeholder="ex: Numéro de téléphone">
                    </div>

                    <div class="mb-3">
                        <label class="form-label small fw-bold">Type de donnees</label>
                        <select name="type" id="typeSelect" class="form-select form-select-sm" onchange="toggleRel(this.value)">
                            <option value="VARCHAR(255)">Texte court (255)</option>
                            <option value="TEXT">Texte long (Text)</option>
                            <option value="INT">Nombre (Int)</option>
                            <option value="BIGINT">Nombre Long (BigInt)</option>
                            <option value="DECIMAL(10,2)">Prix / Decimal</option>
                            <option value="DATE">Date (Seule)</option>
                            <option value="DATETIME">Date et Heure (DateTime)</option>
                            <option value="BOOL">Oui / Non (Bool)</option>
                            <option value="RELATION">Relation (Clé étrangère)</option>
                        </select>
                    </div>

                    <div class="mb-3" id="relTableBlock" style="display:none;">
                        <label class="form-label small fw-bold">Table liée</label>
                        <select name="rel_table" class="form-select form-select-sm" onchange="fetchTargetCols(this.value)">
                            <option value="">-- Choisir --</option>
                            <?php foreach ($data['tables'] as $t): ?>
                                <option value="<?php echo $t; ?>"><?php echo $t; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3" id="relLabelBlock" style="display:none;">
                        <label class="form-label small fw-bold">Afficher le(s) champ(s) (Concaténation)</label>
                        <select name="rel_label_multi[]" id="relLabelSelect" class="form-select form-select-sm" multiple title="Maintenez CTRL pour choisir plusieurs">
                            <option value="name">name</option>
                        </select>
                        <small class="text-muted small" style="font-size: 0.7rem">Maintenez CTRL pour nom + prénom par exemple.</small>
                    </div>

                    <script>
                    function toggleRel(val) {
                        const isRel = (val === 'RELATION');
                        document.getElementById('relTableBlock').style.display = isRel ? 'block' : 'none';
                        document.getElementById('relLabelBlock').style.display = isRel ? 'block' : 'none';
                    }

                    async function fetchTargetCols(tableName) {
                        const select = document.getElementById('relLabelSelect');
                        if (!tableName) return;
                        select.innerHTML = '<option>Chargement...</option>';
                        try {
                            const resp = await fetch('<?php echo BASE_URL; ?>/forge/getTableColumns/' + tableName);
                            const cols = await resp.json();
                            select.innerHTML = '';
                            cols.forEach(c => {
                                const opt = document.createElement('option');
                                opt.value = c;
                                opt.textContent = c;
                                if (['nom','name','libelle','label','prenom'].includes(c.toLowerCase())) opt.selected = true;
                                select.appendChild(opt);
                            });
                        } catch(e) {
                            select.innerHTML = '<option value="name">name</option>';
                        }
                    }

                    // Intercepter soumission pour transformer multi-select en string
                    document.getElementById('alterForm').addEventListener('submit', function(e) {
                        const sel = document.getElementById('relLabelSelect');
                        if (sel.closest('#relLabelBlock').style.display !== 'none') {
                            const values = Array.from(sel.selectedOptions).map(o => o.value);
                            const hidden = document.createElement('input');
                            hidden.type = 'hidden';
                            hidden.name = 'rel_label';
                            hidden.value = values.join(',');
                            this.appendChild(hidden);
                        }
                    });
                    </script>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="bi bi-plus-lg me-1"></i>Ajouter maintenant
                        </button>
                    </div>
                </form>
                <div class="alert alert-info py-2 px-3 small mt-3 border-0">
                    <i class="bi bi-info-circle me-1"></i>Apres l'ajout, regènerez votre MVC pour inclure ce nouveau champ.
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
