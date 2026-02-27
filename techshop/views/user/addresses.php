
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Mes adresses</h1>
        <a href="index.php?page=user&action=address_form" class="btn btn-success">
            <i class="bi bi-plus-lg me-2"></i>Ajouter
        </a>
    </div>

    <?php if (empty($addresses)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Aucune adresse enregistrée.
        </div>
        <a href="index.php?page=user&action=address_form" class="btn btn-primary">Ajouter ma première adresse</a>
    <?php else: ?>
        <div class="row g-3">
            <?php foreach ($addresses as $a): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title mb-2"><?= e($a['nom']) ?></h5>
                            <p class="mb-1"><?= e($a['rue']) ?></p>
                            <?php if (!empty($a['complement'])): ?>
                                <p class="mb-1 text-muted"><?= e($a['complement']) ?></p>
                            <?php endif; ?>
                            <p class="mb-0"><?= e($a['code_postal'] . ' ' . $a['ville']) ?></p>
                            <p class="mb-0"><?= e($a['pays']) ?></p>
                        </div>
                        <div class="card-footer bg-white d-flex gap-2">
                            <a href="index.php?page=user&action=address_form&id=<?= (int) $a['id'] ?>" class="btn btn-outline-primary btn-sm">
                                <i class="bi bi-pencil"></i> Modifier
                            </a>
                            <a href="index.php?page=user&action=address_delete&id=<?= (int) $a['id'] ?>"
                               class="btn btn-outline-danger btn-sm"
                               onclick="return confirm('Supprimer cette adresse ?');">
                                <i class="bi bi-trash"></i> Supprimer
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="index.php?page=user&action=profile" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour à mon compte
        </a>
    </div>
</div>

