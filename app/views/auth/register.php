<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-6 col-lg-5">
        <div class="card p-4 border-0 shadow-sm">
            <div class="text-center mb-4">
                <i class="bi bi-person-plus text-primary" style="font-size: 3rem;"></i>
                <h2 class="fw-bold h4">Créer un compte</h2>
                <p class="text-muted small">Inscrivez-vous pour accéder à la plateforme.</p>
            </div>
            
            <form action="<?php echo BASE_URL; ?>/auth/register" method="post">
                <div class="mb-3">
                    <label for="name" class="form-label small fw-bold">Nom complet</label>
                    <input type="text" name="name" id="name" class="form-control" placeholder="Ex: Jean Dupont" required>
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold">Adresse Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="votre@email.com" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label small fw-bold">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary">S'inscrire</button>
                    <a href="<?php echo BASE_URL; ?>/auth/login" class="btn btn-light">Déjà un compte ? Se connecter</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
