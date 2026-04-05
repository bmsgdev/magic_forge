<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold h3 mb-0">Console SQL</h1>
        <a href="<?php echo BASE_URL; ?>/forge" class="btn btn-outline-secondary btn-sm">Retour</a>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <form method="POST" action="<?php echo BASE_URL; ?>/forge/sql">
                <label class="form-label fw-bold">Requete SQL</label>
                <textarea name="query" class="form-control font-monospace mb-3" rows="5" placeholder="SELECT * FROM users;"><?php echo htmlspecialchars($data['last_query']); ?></textarea>
                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-play-fill me-1"></i>Executer
                </button>
            </form>
        </div>
    </div>

    <?php if ($data['error']): ?>
        <div class="alert alert-danger border-0 shadow-sm">
            <strong>Erreur :</strong> <?php echo htmlspecialchars($data['error']); ?>
        </div>
    <?php endif; ?>

    <?php if ($data['results'] !== null): ?>
        <?php if (empty($data['results'])): ?>
            <div class="alert alert-success border-0">Requete executee avec succes (aucune ligne retournee).</div>
        <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white border-0 py-3">
                <span class="fw-bold"><?php echo count($data['results']); ?> resultat(s)</span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover small mb-0">
                    <thead class="bg-light">
                        <tr>
                            <?php foreach (array_keys($data['results'][0]) as $col): ?>
                                <th class="px-3 py-2"><?php echo htmlspecialchars($col); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['results'] as $row): ?>
                        <tr>
                            <?php foreach ($row as $val): ?>
                            <td class="px-3"><?php echo htmlspecialchars(substr((string)$val, 0, 100)); ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        <?php endif; ?>
    <?php endif; ?>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
