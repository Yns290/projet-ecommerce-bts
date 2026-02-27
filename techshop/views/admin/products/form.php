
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
                    <a href="index.php?page=admin&action=products" class="list-group-item list-group-item-action active">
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
            <h1 class="mb-4"><?= $product ? 'Modifier le produit' : 'Ajouter un produit' ?></h1>

            <div class="card">
                <div class="card-body">
                    <form method="post" action="index.php?page=admin&action=product_save" enctype="multipart/form-data">
                        <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                        <input type="hidden" name="id" value="<?= $product['id'] ?? 0 ?>">
                        <input type="hidden" name="image" value="<?= e($product['image'] ?? 'default.jpg') ?>">

                        <div class="row g-3">
                            <div class="col-md-8">
                                <label for="nom" class="form-label">Nom du produit <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nom" name="nom"
                                       value="<?= e($product['nom'] ?? '') ?>" required>
                            </div>
                            <div class="col-md-4">
                                <label for="prix" class="form-label">Prix (EUR) <span class="text-danger">*</span></label>
                                <input type="number" class="form-control" id="prix" name="prix"
                                       value="<?= $product['prix'] ?? '' ?>" step="0.01" min="0.01" required>
                            </div>
                        </div>

                        <div class="mb-3 mt-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="4"><?= e($product['description'] ?? '') ?></textarea>
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="id_categorie" class="form-label">Catégorie <span class="text-danger">*</span></label>
                                <select class="form-select" id="id_categorie" name="id_categorie" required>
                                    <option value="">-- Choisir --</option>
                                    <?php foreach ($categories as $cat): ?>
                                        <option value="<?= $cat['id'] ?>" <?= (($product['id_categorie'] ?? '') == $cat['id']) ? 'selected' : '' ?>>
                                            <?= e($cat['nom']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="image_file" class="form-label">Image du produit</label>
                                <input type="file" class="form-control" id="image_file" name="image_file" accept="image/*">
                                <?php if (!empty($product['image']) && $product['image'] !== 'default.jpg'): ?>
                                    <div class="form-text">Image actuelle : <?= e($product['image']) ?></div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-lg me-2"></i><?= $product ? 'Modifier' : 'Ajouter' ?>
                            </button>
                            <a href="index.php?page=admin&action=products" class="btn btn-outline-secondary">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
