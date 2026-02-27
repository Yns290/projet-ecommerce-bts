
<div class="container-fluid my-4">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-lg-2 mb-4">
            <div class="admin-sidebar">
                <h5 class="mb-3"><i class="bi bi-gear me-2"></i>Administration</h5>
                <div class="list-group">
                    <a href="index.php?page=admin&action=dashboard" class="list-group-item list-group-item-action">
                        <i class="bi bi-speedometer2 me-2"></i>Tableau de bord
                    </a>
                    <a href="index.php?page=admin&action=products" class="list-group-item list-group-item-action">
                        <i class="bi bi-box-seam me-2"></i>Produits
                    </a>
                    <a href="index.php?page=admin&action=categories" class="list-group-item list-group-item-action">
                        <i class="bi bi-tags me-2"></i>Catégories
                    </a>
                    <a href="index.php?page=admin&action=users" class="list-group-item list-group-item-action">
                        <i class="bi bi-people me-2"></i>Utilisateurs
                    </a>
                    <a href="index.php?page=admin&action=orders" class="list-group-item list-group-item-action">
                        <i class="bi bi-receipt me-2"></i>Commandes
                    </a>
                    <a href="index.php?page=admin&action=livreurs" class="list-group-item list-group-item-action active">
                        <i class="bi bi-truck me-2"></i>Livreurs
                    </a>
                    <a href="index.php" class="list-group-item list-group-item-action">
                        <i class="bi bi-arrow-left me-2"></i>Retour au site
                    </a>
                </div>
            </div>
        </div>

        <!-- Content -->
        <div class="col-lg-10">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="mb-0"><?= $livreur ? 'Modifier un livreur' : 'Ajouter un livreur' ?></h1>
                <a href="index.php?page=admin&action=livreurs" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Retour
                </a>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="post" action="index.php?page=admin&action=livreur_save" class="row g-3">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        <input type="hidden" name="id" value="<?= (int) ($livreur['id'] ?? 0) ?>">

                        <div class="col-md-6">
                            <label class="form-label">Nom</label>
                            <input type="text" name="nom" class="form-control" value="<?= e($livreur['nom'] ?? '') ?>" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Téléphone (optionnel)</label>
                            <input type="text" name="telephone" class="form-control" value="<?= e($livreur['telephone'] ?? '') ?>">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label">Coût de livraison (EUR)</label>
                            <input type="number" name="cout" class="form-control"
                                   value="<?= e((string) ($livreur['cout'] ?? '0.00')) ?>" step="0.01" min="0" required>
                        </div>

                        <div class="col-12">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="actif" id="actif" <?= !isset($livreur) || (int)($livreur['actif'] ?? 1) === 1 ? 'checked' : '' ?>>
                                <label class="form-check-label" for="actif">Actif</label>
                            </div>
                        </div>

                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-success">
                                <i class="bi bi-check-lg me-2"></i>Enregistrer
                            </button>
                            <a href="index.php?page=admin&action=livreurs" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

