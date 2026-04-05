<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="row justify-content-center py-5">
    <div class="col-md-7 col-lg-6">
        <div class="card border-0 shadow-lg overflow-hidden">
            <div class="bg-success py-4 px-5 text-white">
                <h2 class="h4 fw-bold mb-1">
                    <i class="bi bi-rocket-takeoff me-2"></i> Initialiser un Nouveau Projet
                </h2>
                <p class="mb-0 opacity-75 small">Cette action va créer une copie isolée de tout le framework dans un nouveau dossier.</p>
            </div>
            
            <div class="card-body p-5">
                <form action="<?php echo BASE_URL; ?>/forge/processNewProject" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nom du dossier technique <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0">/</span>
                            <input type="text" name="project_name" class="form-control border-start-0 ps-0" placeholder="ex: mon-app-gestion" required>
                        </div>
                        <div class="form-text small">Ce sera le nom du dossier dans votre répertoire XAMPP (ex: htdocs/mon-app-gestion).</div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nom de l'application <span class="text-danger">*</span></label>
                        <input type="text" name="app_name" class="form-control" placeholder="Ex: CENA Gestion" required>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold text-dark">Nom de la base de données <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-database"></i></span>
                            <input type="text" name="db_name" class="form-control border-start-0 ps-0" placeholder="ex: cena_db" required>
                        </div>
                    </div>

                    <div class="mb-4 p-3 bg-light rounded-3 border border-opacity-10">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="auth_required" id="auth_check" checked>
                            <label class="form-check-label fw-bold text-dark" for="auth_check">Activer l'authentification par défaut</label>
                        </div>
                        <p class="text-muted small mb-0 mt-1">Verrouille l'accès aux modules dès le départ.</p>
                    </div>

                    <div class="d-grid gap-2 mt-5">
                        <button type="submit" class="btn btn-success btn-lg fw-bold shadow-sm py-3">
                            Lancer la génération du projet
                        </button>
                        <a href="<?php echo BASE_URL; ?>/forge" class="btn btn-link text-muted text-decoration-none small">Annuler et revenir</a>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="mt-4 text-center">
            <p class="text-muted small">
                <i class="bi bi-info-circle me-1"></i> 
                Une fois terminé, vous pourrez accéder à votre projet via <code>localhost/nom-du-dossier</code>.
            </p>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
