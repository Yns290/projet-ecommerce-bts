
<div class="container my-5">
    <h1 class="mb-4">Catalogue</h1>

    <div class="row">
        <!-- Filtres (sidebar) -->
        <div class="col-lg-3 mb-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <i class="bi bi-funnel me-2"></i>Filtres
                </div>
                <div class="card-body">
                    <form method="get">
                        <input type="hidden" name="page" value="products">

                        <div class="mb-3">
                            <label for="search" class="form-label fw-bold">Recherche</label>
                            <input type="text" class="form-control" id="search" name="search"
                                   value="<?= e($filters['search']) ?>" placeholder="Nom du produit...">
                        </div>

                        <div class="mb-3">
                            <label for="category" class="form-label fw-bold">Catégorie</label>
                            <select class="form-select" id="category" name="category">
                                <option value="">Toutes</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= $cat['id'] ?>" <?= ($filters['category'] == $cat['id']) ? 'selected' : '' ?>>
                                        <?= e($cat['nom']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-bold">Prix</label>
                            <div class="row g-2">
                                <div class="col-6">
                                    <input type="number" class="form-control" name="price_min"
                                           placeholder="Min" value="<?= e($filters['price_min']) ?>" min="0" step="0.01">
                                </div>
                                <div class="col-6">
                                    <input type="number" class="form-control" name="price_max"
                                           placeholder="Max" value="<?= e($filters['price_max']) ?>" min="0" step="0.01">
                                </div>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>Filtrer
                        </button>
                        <a href="index.php?page=products" class="btn btn-outline-secondary w-100 mt-2">Réinitialiser</a>
                    </form>
                </div>
            </div>
        </div>

        <!-- Liste produits -->
        <div class="col-lg-9">
            <p class="text-muted mb-3"><?= count($products) ?> produit(s) trouvé(s)</p>

            <?php if (empty($products)): ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>Aucun produit ne correspond à vos critères.
                </div>
            <?php else: ?>
                <div class="row g-4">
                    <?php foreach ($products as $product): ?>
                        <div class="col-sm-6 col-md-6 col-xl-4">
                            <div class="card product-card h-100">
                                <?php if (file_exists('public/images/products/' . $product['image'])): ?>
                                    <img src="public/images/products/<?= e($product['image']) ?>" class="card-img-top" alt="<?= e($product['nom']) ?>">
                                <?php else: ?>
                                    <div class="card-img-top img-placeholder" style="height:200px;">
                                        <i class="bi bi-image"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column">
                                    <span class="badge bg-secondary mb-2 align-self-start"><?= e($product['categorie_nom']) ?></span>
                                    <h5 class="card-title"><?= e($product['nom']) ?></h5>
                                    <p class="card-text text-muted small flex-grow-1">
                                        <?= e(mb_strimwidth($product['description'], 0, 80, '...')) ?>
                                    </p>
                                    <div class="d-flex justify-content-between align-items-center mt-auto">
                                        <span class="price-tag"><?= number_format($product['prix'], 2, ',', ' ') ?> &euro;</span>
                                        <div>
                                            <a href="index.php?page=cart&action=add&id=<?= $product['id'] ?>" class="btn btn-success btn-sm me-1" title="Ajouter au panier">
                                                <i class="bi bi-cart-plus"></i>
                                            </a>
                                            <a href="index.php?page=products&action=show&id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                                Voir
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
