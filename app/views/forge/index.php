<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="fw-bold h3 mb-1">Administration</h1>
            <p class="text-muted small mb-0">Base de données : <strong><?php echo DB_NAME; ?></strong></p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo BASE_URL; ?>/forge/create" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>Nouveau module
            </a>
            <a href="<?php echo BASE_URL; ?>/forge/sql" class="btn btn-dark">
                <i class="bi bi-terminal me-1"></i>Console SQL
            </a>
        </div>
    </div>
    
    <?php if (isset($data['dbError']) && $data['dbError']): ?>
        <div class="alert alert-danger shadow-sm border-0 mb-4 py-3">
            <h5 class="alert-heading fw-bold small mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Erreur SQL / Connexion</h5>
            <p class="mb-0 small"><?php echo $data['dbError']; ?></p>
            <hr class="opacity-10">
            <div class="d-flex gap-2">
                <a href="<?php echo BASE_URL; ?>/forge/newProject" class="btn btn-sm btn-danger shadow-sm px-3">Créer un nouveau projet & base</a>
                <button onclick="location.reload()" class="btn btn-sm btn-outline-danger px-3">Réessayer</button>
            </div>
        </div>
    <?php endif; ?>

    <!-- Liste des tables existantes -->
    <div class="card border-0 shadow-sm mb-5">
        <div class="card-header bg-white border-0 py-3 d-flex justify-content-between align-items-center">
            <h5 class="mb-0 fw-bold">Tables en base</h5>
            <span class="badge bg-primary rounded-pill"><?php echo count($data['tables']); ?> table(s)</span>
        </div>
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="bg-light text-uppercase small text-muted">
                    <tr>
                        <th class="ps-4 py-3">Table</th>
                        <th class="py-3">Enregistrements</th>
                        <th class="text-end pe-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($data['tables'])): ?>
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                Aucune table trouvee. <a href="<?php echo BASE_URL; ?>/forge/create">Creer un module</a>
                            </td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($data['tables'] as $table): ?>
                        <tr>
                            <td class="ps-4 fw-bold font-monospace"><?php echo htmlspecialchars($table['name']); ?></td>
                            <td>
                                <span class="badge bg-light text-dark border"><?php echo $table['count']; ?> ligne(s)</span>
                            </td>
                            <td class="text-end pe-4">
                                <div class="btn-group btn-group-sm">
                                    <a href="<?php echo BASE_URL; ?>/forge/browse/<?php echo $table['name']; ?>" class="btn btn-outline-secondary" title="Parcourir les donnees">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/forge/structure/<?php echo $table['name']; ?>" class="btn btn-outline-info" title="Structure (Modifier Table)">
                                        <i class="bi bi-gear"></i>
                                    </a>
                                    <a href="<?php echo BASE_URL; ?>/forge/create?from=<?php echo $table['name']; ?>" class="btn btn-outline-primary" title="Generer le code MVC">
                                        <i class="bi bi-code-slash"></i>
                                    </a>
                                    <button onclick="if(confirm('Vider la table <?php echo htmlspecialchars($table['name']); ?> ? Les donnees seront perdues.')) window.location='<?php echo BASE_URL; ?>/forge/truncate/<?php echo $table['name']; ?>'" class="btn btn-outline-warning" title="Vider (TRUNCATE)">
                                        <i class="bi bi-eraser"></i>
                                    </button>
                                    <button onclick="if(confirm('Supprimer definitivement la table <?php echo htmlspecialchars($table['name']); ?> ?')) window.location='<?php echo BASE_URL; ?>/forge/drop/<?php echo $table['name']; ?>'" class="btn btn-outline-danger" title="Supprimer (DROP)">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Configuration de l'authentification -->
    <div class="row">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm border-start border-4 border-primary">
                <div class="card-header bg-white border-0 py-3">
                    <h5 class="mb-0 fw-bold"><i class="bi bi-shield-lock me-2 text-primary"></i>Configuration de l'authentification</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo BASE_URL; ?>/forge/saveAuthSettings" method="POST">
                        <div class="mb-4 form-check form-switch border rounded p-3 bg-light bg-opacity-50">
                            <input class="form-check-input ms-0 me-3" type="checkbox" name="auth_required" id="auth_required" <?php echo AUTH_REQUIRED ? 'checked' : ''; ?>>
                            <label class="form-check-label fw-bold" for="auth_required">Activer l'authentification forcée</label>
                            <div class="small text-muted mt-1">Si activé, l'accès à vos modules MVC nécessitera une connexion.</div>
                        </div>

                        <div class="row g-3 <?php echo AUTH_REQUIRED ? '' : 'text-muted'; ?>">
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Table des utilisateurs</label>
                                <input type="text" name="auth_table" class="form-control form-control-sm" value="<?php echo AUTH_TABLE; ?>" placeholder="ex: users">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Colonne Login / Email</label>
                                <input type="text" name="auth_email" class="form-control form-control-sm" value="<?php echo AUTH_EMAIL_COL; ?>" placeholder="ex: email">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label small fw-bold">Colonne Mot de passe</label>
                                <input type="text" name="auth_pass" class="form-control form-control-sm" value="<?php echo AUTH_PASS_COL; ?>" placeholder="ex: password">
                            </div>
                        </div>

                        <div class="d-grid mt-4">
                            <button type="submit" class="btn btn-primary shadow-sm">
                                Enregistrer la configuration Auth
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm border-start border-4 border-success h-100 p-4">
                <div class="d-flex align-items-center mb-3">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                        <i class="bi bi-folder-plus h2 text-success mb-0"></i>
                    </div>
                    <h4 class="fw-bold mb-0">Nouveau Projet</h4>
                </div>
                <p class="text-muted small">Clonez ce framework vers un nouveau dossier (ex: dans le dossier <code>www</code> ou <code>htdocs</code>) pour démarrer un projet frais tout en gardant cette base intacte.</p>
                <div class="mt-auto d-grid">
                    <a href="<?php echo BASE_URL; ?>/forge/newProject" class="btn btn-success fw-bold shadow-sm py-2">
                        Initialiser une nouvelle copie
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
