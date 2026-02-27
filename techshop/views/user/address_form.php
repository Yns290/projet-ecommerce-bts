
<div class="container my-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">
            <i class="bi bi-geo-alt me-2"></i><?= $address ? 'Modifier une adresse' : 'Ajouter une adresse' ?>
        </h1>
        <a href="index.php?page=user&action=addresses" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Retour
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form method="post" action="index.php?page=user&action=address_save">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <input type="hidden" name="id" value="<?= (int) ($address['id'] ?? 0) ?>">

                <div class="mb-3">
                    <label class="form-label">Libellé (ex: Maison, Bureau)</label>
                    <input type="text" name="nom" class="form-control" value="<?= e($address['nom'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Rue</label>
                    <input type="text" name="rue" class="form-control" value="<?= e($address['rue'] ?? '') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Complément (optionnel)</label>
                    <input type="text" name="complement" class="form-control" value="<?= e($address['complement'] ?? '') ?>">
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Code postal</label>
                        <input type="text" name="code_postal" class="form-control" value="<?= e($address['code_postal'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Ville</label>
                        <input type="text" name="ville" class="form-control" value="<?= e($address['ville'] ?? '') ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Pays</label>
                        <input type="text" name="pays" class="form-control" value="<?= e($address['pays'] ?? 'France') ?>" required>
                    </div>
                </div>

                <div class="d-flex gap-2 mt-4">
                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-lg me-2"></i>Enregistrer
                    </button>
                    <a href="index.php?page=user&action=addresses" class="btn btn-outline-secondary">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>

