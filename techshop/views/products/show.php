
<div class="container my-5">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="index.php">Accueil</a></li>
            <li class="breadcrumb-item"><a href="index.php?page=products">Catalogue</a></li>
            <li class="breadcrumb-item active"><?= e($product['nom']) ?></li>
        </ol>
    </nav>

    <div class="row g-5">
        <div class="col-md-5">
            <?php if (file_exists('public/images/products/' . $product['image'])): ?>
                <img src="public/images/products/<?= e($product['image']) ?>" class="img-fluid product-detail-img w-100" alt="<?= e($product['nom']) ?>">
            <?php else: ?>
                <div class="img-placeholder product-detail-img w-100" style="height:400px;">
                    <i class="bi bi-image" style="font-size:5rem;"></i>
                </div>
            <?php endif; ?>
        </div>

        <div class="col-md-7">
            <span class="badge bg-secondary mb-2"><?= e($product['categorie_nom']) ?></span>
            <h1 class="mb-3"><?= e($product['nom']) ?></h1>
            <p class="lead text-muted"><?= nl2br(e($product['description'])) ?></p>

            <div class="my-4">
                <span class="price-tag" style="font-size:2rem;"><?= number_format($product['prix'], 2, ',', ' ') ?> &euro;</span>
            </div>

            <form action="index.php?page=cart&action=add&id=<?= $product['id'] ?>" method="post" class="d-flex align-items-center gap-3">
                <input type="hidden" name="csrf_token" value="<?= generateCsrfToken() ?>">
                <div class="input-group" style="width:140px;">
                    <span class="input-group-text">Qté</span>
                    <input type="number" name="quantity" class="form-control quantity-input" value="1" min="1" max="99">
                </div>
                <button type="submit" class="btn btn-success btn-lg">
                    <i class="bi bi-cart-plus me-2"></i>Ajouter au panier
                </button>
            </form>

            <div class="mt-4 text-muted small">
                <i class="bi bi-calendar me-1"></i>Ajouté le <?= date('d/m/Y', strtotime($product['date_ajout'])) ?>
            </div>
        </div>
    </div>
</div>
