<?php require_once APPROOT . '/views/inc/header.php'; ?>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="fw-bold h3 mb-0">Table : <code><?php echo htmlspecialchars($data['tableName']); ?></code></h1>
        <div class="d-flex gap-2">
            <a href="<?php echo BASE_URL; ?>/forge/structure/<?php echo $data['tableName']; ?>" class="btn btn-outline-info btn-sm">
                <i class="bi bi-gear me-1"></i>Structure
            </a>
            <a href="<?php echo BASE_URL; ?>/forge" class="btn btn-outline-secondary btn-sm">Retour</a>
        </div>
    </div>

    <?php if (empty($data['rows'])): ?>
        <div class="alert alert-info border-0">Aucun enregistrement dans cette table.</div>
    <?php else: ?>
        <div class="card border-0 shadow-sm">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="bg-light text-uppercase text-muted">
                        <tr>
                            <?php foreach ($data['columns'] as $col): ?>
                                <th class="px-3 py-3"><?php echo htmlspecialchars($col); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($data['rows'] as $row): ?>
                        <tr>
                            <?php foreach ($data['columns'] as $col): ?>
                            <td class="px-3">
                                <?php
                                $val = $row[$col] ?? '';
                                if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $val)) {
                                    echo '<img src="' . BASE_URL . '/uploads/' . htmlspecialchars($val) . '" style="width:40px;height:40px;object-fit:cover;border-radius:4px" alt="image">';
                                } else {
                                    echo htmlspecialchars(substr((string)$val, 0, 80));
                                    if (strlen((string)$val) > 80) echo '...';
                                }
                                ?>
                            </td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php require_once APPROOT . '/views/inc/footer.php'; ?>
