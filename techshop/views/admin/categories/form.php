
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
                    <a href="index.php?page=admin&action=categories" class="list-group-item list-group-item-action active">
                        <i class="bi bi-tags me-2"></i>Catégories
                    </a>
                    <a href="index.php?page=admin&action=users" class="list-group-item list-group-item-action">
                        <i class="bi bi-people me-2"></i>Utilisateurs
                    </a>
                    <a href="index.php?page=admin&action=orders" class="list-group-item list-group-item-action">
                        <i class="bi bi-receipt me-2"></i>Commandes
                    </a>
                    <a href="index.php?page=admin&action=livreurs" class="list-group-item list-group-item-action">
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
            <h1 class="mb-4"><?= $category ? 'Modifier la catégorie' : 'Ajouter une catégorie' ?></h1>

            <div class="card">
                <div class="card-body">
                    <form method="post" action="index.php?page=admin&action=category_save">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        <input type="hidden" name="id" value="<?= $category['id'] ?? 0 ?>">

                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom de la catégorie <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nom" name="nom"
                                   value="<?= e($category['nom'] ?? '') ?>" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3"><?= e($category['description'] ?? '') ?></textarea>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i><?= $category ? 'Modifier' : 'Ajouter' ?>
                            </button>
                            <a href="index.php?page=admin&action=categories" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
