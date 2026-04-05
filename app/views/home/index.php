<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="container">
    <div class="row justify-content-center py-5">
        <div class="col-md-10 text-center">
            <div class="p-5 mb-4 bg-light rounded-5 shadow-sm border-0">
                <div class="container-fluid py-5 text-center">
                    <i class="bi bi-code-square display-1 text-primary mb-4"></i>
                    <h1 class="display-3 fw-bold"><?php echo APP_NAME; ?></h1>
                    <p class="col-md-8 fs-4 mx-auto text-muted">Votre environnement PHP MVC est prêt. Pas de fioritures, juste l'essentiel pour performer.</p>
                    
                    <div class="mt-5 d-flex justify-content-center gap-3">
                        <?php if(!isLoggedIn() && AUTH_REQUIRED): ?>
                            <a href="<?php echo BASE_URL; ?>/auth/login" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow">
                                <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter
                            </a>
                            <?php if(ALLOW_REGISTRATION): ?>
                                <a href="<?php echo BASE_URL; ?>/auth/register" class="btn btn-outline-primary btn-lg px-5 py-3 rounded-pill">
                                    <i class="bi bi-person-plus me-2"></i>Créer un compte
                                </a>
                            <?php endif; ?>
                        <?php else: ?>
                            <a href="<?php echo BASE_URL; ?>/docs" class="btn btn-primary btn-lg px-5 py-3 rounded-pill shadow-sm"><i class="bi bi-book-half me-2"></i>Guide & Snippets</a>
                            <code class="d-inline-flex align-items-center bg-white p-3 rounded-4 border shadow-sm fs-5">php forge make:crud</code>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
