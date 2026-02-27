
<section class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 fw-bold mb-3">Bienvenue sur TechShop</h1>
        <p class="lead mb-4">Votre boutique en ligne de matériel informatique.<br>
            Claviers, souris, casques, écrans et accessoires au meilleur prix.</p>
        <a href="index.php?page=products" class="btn btn-light btn-lg">
            <i class="bi bi-grid me-2"></i>Découvrir le catalogue
        </a>
    </div>
</section>

<div class="container my-5">
    <!-- Catégories -->
    <h2 class="mb-4 text-center">Nos catégories</h2>
    <div class="row g-3 mb-5 justify-content-center">
        <?php
        $icons = [
            'Claviers' => 'bi-keyboard',
            'Souris' => 'bi-mouse',
            'Casques' => 'bi-headphones',
            'Écrans' => 'bi-display',
            'Accessoires' => 'bi-usb-drive',
        ];
        foreach ($categories as $cat): ?>
            <div class="col-6 col-md-4 col-lg-2">
                <a href="index.php?page=products&category=<?= $cat['id'] ?>" class="text-decoration-none">
                    <div class="card text-center p-3 product-card h-100">
                        <div class="card-body">
                            <i class="bi <?= $icons[$cat['nom']] ?? 'bi-box' ?> fs-1 text-primary"></i>
                            <h6 class="mt-2 mb-0"><?= e($cat['nom']) ?></h6>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Produits en vedette -->
    <h2 class="mb-4 text-center">Nouveautés</h2>
    <div class="row g-4">
        <?php foreach ($featuredProducts as $product): ?>
            <div class="col-sm-6 col-md-4 col-lg-4">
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
                        <div class="d-flex justify-content-between align-items-center mt-2">
                            <span class="price-tag"><?= number_format($product['prix'], 2, ',', ' ') ?> &euro;</span>
                            <a href="index.php?page=products&action=show&id=<?= $product['id'] ?>" class="btn btn-outline-primary btn-sm">
                                Voir <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="text-center mt-4">
        <a href="index.php?page=products" class="btn btn-primary">
            Voir tout le catalogue <i class="bi bi-arrow-right"></i>
        </a>
    </div>
</div>
