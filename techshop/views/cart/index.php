
<div class="container my-5">
    <h1 class="mb-4"><i class="bi bi-cart3 me-2"></i>Mon panier</h1>

    <?php if (empty($cartItems)): ?>
        <div class="alert alert-info">
            <i class="bi bi-info-circle me-2"></i>Votre panier est vide.
        </div>
        <a href="index.php?page=products" class="btn btn-primary">Découvrir le catalogue</a>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-striped align-middle cart-table">
                <thead>
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Sous-total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cartItems as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if (file_exists('public/images/products/' . $item['product']['image'])): ?>
                                        <img src="public/images/products/<?= e($item['product']['image']) ?>" alt="<?= e($item['product']['nom']) ?>">
                                    <?php else: ?>
                                        <div class="img-placeholder" style="width:60px;height:60px;border-radius:4px;">
                                            <i class="bi bi-image" style="font-size:1.5rem;"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="ms-3">
                                        <a href="index.php?page=products&action=show&id=<?= $item['product']['id'] ?>" class="text-decoration-none fw-bold">
                                            <?= e($item['product']['nom']) ?>
                                        </a>
                                    </div>
                                </div>
                            </td>
                            <td><?= number_format($item['product']['prix'], 2, ',', ' ') ?> &euro;</td>
                            <td>
                                <form method="post" action="index.php?page=cart&action=update" class="d-flex align-items-center gap-2">
                                    <input type="hidden" name="id" value="<?= $item['product']['id'] ?>">
                                    <input type="number" name="quantity" class="form-control quantity-input" value="<?= $item['quantity'] ?>" min="1" max="99">
                                    <button type="submit" class="btn btn-outline-primary btn-sm" title="Mettre à jour">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>
                            </td>
                            <td class="fw-bold"><?= number_format($item['subtotal'], 2, ',', ' ') ?> &euro;</td>
                            <td>
                                <a href="index.php?page=cart&action=remove&id=<?= $item['product']['id'] ?>" class="btn btn-outline-danger btn-sm" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" class="text-end fw-bold fs-5">Total :</td>
                        <td class="price-tag fs-5"><?= number_format($total, 2, ',', ' ') ?> &euro;</td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="d-flex justify-content-between mt-3">
            <a href="index.php?page=products" class="btn btn-outline-primary">
                <i class="bi bi-arrow-left me-2"></i>Continuer mes achats
            </a>
            <?php if (isLoggedIn()): ?>
                <a href="index.php?page=order&action=confirm" class="btn btn-success btn-lg">
                    <i class="bi bi-check-circle me-2"></i>Valider la commande
                </a>
            <?php else: ?>
                <a href="index.php?page=user&action=login" class="btn btn-primary btn-lg">
                    <i class="bi bi-box-arrow-in-right me-2"></i>Se connecter pour commander
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>
