<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="row justify-content-center align-items-center" style="min-height: 70vh;">
    <div class="col-md-5 col-lg-4">
        <div class="card p-4">
            <div class="text-center mb-4">
                <i class="bi bi-shield-lock text-primary" style="font-size: 3rem;"></i>
                <h2 class="fw-bold h4">Connexion</h2>
                <p class="text-muted small">Veuillez entrer vos identifiants pour continuer.</p>
            </div>
            
            <form action="<?php echo BASE_URL; ?>/auth/login" method="post">
                <div class="mb-3">
                    <label for="email" class="form-label small fw-bold">Email</label>
                    <input type="email" name="email" id="email" class="form-control" placeholder="votre@email.com" required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label small fw-bold">Mot de passe</label>
                    <input type="password" name="password" id="password" class="form-control" placeholder="••••••••" required>
                </div>
                <div class="d-grid">
                    <button type="submit" class="btn btn-primary">Se Connecter</button>
                </div>
            </form>
            
            <div class="text-center mt-3">
                <?php if(ALLOW_REGISTRATION): ?>
                    <p class="text-muted small mb-0">Besoin d'un compte ? <a href="<?php echo BASE_URL; ?>/auth/register" class="text-primary fw-bold">S'inscrire</a></p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
